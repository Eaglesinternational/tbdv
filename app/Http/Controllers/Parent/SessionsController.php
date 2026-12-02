<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\SessionAttendance;
use App\Models\SessionRating;
use Illuminate\Http\Request;

class SessionsController extends Controller
{
    public function index()
    {
        $sessions = ClassSession::whereHas('assignment.request', fn($q) => $q->where('parent_id', auth()->id()))
            ->with(['assignment.request.student', 'assignment.teacher.teacherProfile', 'attendance.user', 'materials'])
            ->orderBy('scheduled_at', 'desc')->paginate(20);

        return view('parent.sessions.index', compact('sessions'));
    }

    public function show(ClassSession $session)
    {
        abort_unless(
            $session->assignment->request->parent_id === auth()->id(), 403
        );

        $session->load([
            'assignment.request.student',
            'assignment.teacher.teacherProfile',
            'assignment.materials.submissions.student',
            'assignment.quizzes.attempts.student',
            'attendance.user',
            'materials',
            'ratings',
            'rescheduleRequests.requestedBy',
        ]);

        return view('parent.sessions.show', compact('session'));
    }

    public function rate(Request $request, ClassSession $session)
    {
        abort_unless($session->assignment->request->parent_id === auth()->id(), 403);
        abort_unless($session->status === 'completed', 422, 'You can only rate completed sessions.');

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        SessionRating::updateOrCreate(
            ['session_id' => $session->id, 'parent_id' => auth()->id()],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );

        return back()->with('success', 'Thank you for your rating!');
    }

    // JSON endpoint polled by parent/admin to get live timer & attendance
    public function liveStatus(ClassSession $session)
    {
        $isParent = auth()->user()->isParent() && $session->assignment->request->parent_id === auth()->id();
        $isAdmin  = auth()->user()->isAdmin();
        abort_unless($isParent || $isAdmin, 403);

        $elapsed = $session->started_at ? now()->diffInSeconds($session->started_at) : 0;

        return response()->json([
            'status'        => $session->status,
            'elapsed'       => $elapsed,
            'started_at'    => $session->started_at?->toISOString(),
            'attendance'    => $session->attendance()->with('user')->get()->map(fn ($a) => [
                'name'      => $a->user->name,
                'joined_at' => $a->joined_at?->format('h:i A'),
                'left_at'   => $a->left_at?->format('h:i A'),
                'active'    => is_null($a->left_at),
            ]),
        ]);
    }
}
