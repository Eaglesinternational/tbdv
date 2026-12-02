<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TeacherMatched;
use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\Conversation;
use App\Models\FamilyPackage;
use App\Models\TutorRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class TutorRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = TutorRequest::with(['parent', 'student', 'assignment.teacher'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()->paginate(20);

        return view('admin.tutor-requests.index', compact('requests'));
    }

    public function show(TutorRequest $tutorRequest)
    {
        $tutorRequest->load(['parent', 'student', 'assignment.teacher', 'negotiationConversation']);
        $teachers = User::where('role', 'teacher')->where('status', 'active')
            ->with('teacherProfile')->get();

        // Count existing students this parent has under each teacher
        $studentCountsByTeacher = Assignment::whereHas('request', fn($q) => $q->where('parent_id', $tutorRequest->parent_id))
            ->where('status', 'active')
            ->selectRaw('teacher_id, count(*) as student_count')
            ->groupBy('teacher_id')
            ->pluck('student_count', 'teacher_id');

        $familyPackages = FamilyPackage::active()->orderBy('min_students')->get();

        return view('admin.tutor-requests.show', compact('tutorRequest', 'teachers', 'studentCountsByTeacher', 'familyPackages'));
    }

    public function decidePrice(Request $request, TutorRequest $tutorRequest)
    {
        abort_if($tutorRequest->status !== 'pending', 403, 'Price decisions are only available for pending requests.');

        $data = $request->validate([
            'decision' => 'required|in:accepted,rejected',
            'message' => 'nullable|string|max:2000',
        ]);

        if ($data['decision'] === 'rejected' && blank($data['message'])) {
            return back()->withErrors(['message' => 'Please explain the rejection or provide a counter-offer.'])->withInput();
        }

        DB::transaction(function () use ($tutorRequest, $data) {
            $tutorRequest->update([
                'price_status' => $data['decision'],
                'agreed_budget' => $data['decision'] === 'accepted' ? $tutorRequest->budget : null,
                'price_decided_at' => now(),
            ]);

            $conversation = Conversation::firstOrCreate(
                ['tutor_request_id' => $tutorRequest->id],
                ['title' => 'Budget discussion: ' . $tutorRequest->subject . ' for ' . $tutorRequest->student->name]
            );
            $conversation->participants()->syncWithoutDetaching([$tutorRequest->parent_id, auth()->id()]);

            $body = $data['message'] ?: 'Your quoted budget of $' . number_format((float) $tutorRequest->budget, 2) . ' has been accepted.';
            $conversation->messages()->create(['sender_id' => auth()->id(), 'body' => $body]);

            AppNotification::create([
                'user_id' => $tutorRequest->parent_id,
                'type' => 'price_decision',
                'title' => $data['decision'] === 'accepted' ? 'Budget Accepted' : 'Budget Response',
                'body' => $data['decision'] === 'accepted'
                    ? 'Your budget for ' . $tutorRequest->subject . ' was accepted.'
                    : 'The admin responded to your budget for ' . $tutorRequest->subject . '.',
                'data' => ['tutor_request_id' => $tutorRequest->id, 'conversation_id' => $conversation->id],
            ]);
        });

        return back()->with('success', 'Budget decision sent to the parent.');
    }

    public function match(Request $request, TutorRequest $tutorRequest)
    {
        $request->validate([
            'teacher_id'   => 'required|exists:users,id',
            'flat_rate'    => 'required|numeric|min:1',
            'pricing_type' => 'required|in:per_session,per_month,per_subject',
        ]);

        // Count how many of this parent's students will be under this teacher after matching
        $existingStudentCount = Assignment::whereHas('request', fn($q) => $q->where('parent_id', $tutorRequest->parent_id))
            ->where('teacher_id', $request->teacher_id)
            ->where('status', 'active')
            ->count();
        $totalStudents = $existingStudentCount + 1;

        $package = FamilyPackage::active()->get()->first(fn($p) => $p->appliesTo($totalStudents));
        $finalRate = $package ? $package->discountedAmount((float) $request->flat_rate) : (float) $request->flat_rate;

        // Create assignment
        $assignment = Assignment::create([
            'request_id'        => $tutorRequest->id,
            'teacher_id'        => $request->teacher_id,
            'admin_id'          => auth()->id(),
            'flat_rate'         => $finalRate,
            'pricing_type'      => $request->pricing_type,
            'family_package_id' => $package?->id,
            'matched_at'        => now(),
        ]);

        // Update request status
        $tutorRequest->update(['status' => 'matched']);

        // Create conversation between parent and teacher
        $conversation = Conversation::create([
            'assignment_id' => $assignment->id,
            'title'         => $tutorRequest->subject . ' — ' . $tutorRequest->student->name,
        ]);
        $conversation->participants()->attach([
            $tutorRequest->parent_id,
            $request->teacher_id,
            auth()->id(),
        ]);

        // Notify parent
        AppNotification::create([
            'user_id' => $tutorRequest->parent_id,
            'type'    => 'match',
            'title'   => 'Teacher Assigned!',
            'body'    => 'A teacher has been assigned for ' . $tutorRequest->student->name . '\'s ' . $tutorRequest->subject . ' tutoring.'
                . ($package ? ' A family discount of ' . $package->discount_percent . '% was applied.' : ''),
            'data'    => ['assignment_id' => $assignment->id],
        ]);

        // Notify teacher
        AppNotification::create([
            'user_id' => $request->teacher_id,
            'type'    => 'match',
            'title'   => 'New Student Assigned!',
            'body'    => 'You have been assigned to teach ' . $tutorRequest->subject . ' for ' . $tutorRequest->student->name . '.',
            'data'    => ['assignment_id' => $assignment->id],
        ]);

        // Send emails
        Mail::to($tutorRequest->parent->email)->queue(new TeacherMatched($assignment, 'parent'));
        Mail::to($assignment->teacher->email)->queue(new TeacherMatched($assignment, 'teacher'));

        return redirect()->route('admin.tutor-requests.index')
            ->with('success', 'Teacher matched and conversation created successfully.');
    }
}
