<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Mail\SessionStarted;
use App\Models\AppNotification;
use App\Models\Assignment;
use App\Models\ClassroomMaterial;
use App\Models\ClassSession;
use App\Models\SessionAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SessionsController extends Controller
{
    public function index()
    {
        $sessions = ClassSession::whereHas('assignment', fn($q) => $q->where('teacher_id', auth()->id()))
            ->with(['assignment.request.student', 'assignment.request.parent'])
            ->orderBy('scheduled_at', 'desc')->paginate(20);

        $assignments = auth()->user()->assignments()
            ->where('status', 'active')
            ->with('request.student')->get();

        return view('teacher.sessions.index', compact('sessions', 'assignments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'title'         => 'required|string|max:255',
            'scheduled_at'  => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'type'          => 'required|in:in_app,google_meet,zoom',
            'meeting_link'  => 'nullable|url',
            'google_classroom_id' => 'nullable|string|max:255',
            'google_classroom_link' => 'nullable|url|max:2048',
            'repeat'        => 'nullable|in:none,weekly,biweekly',
            'repeat_count'  => 'nullable|integer|min:2|max:20',
        ]);

        $assignment = Assignment::findOrFail($request->assignment_id);
        abort_if($assignment->teacher_id !== auth()->id(), 403);

        $assignment->update([
            'google_classroom_id' => $request->google_classroom_id,
            'google_classroom_link' => $request->google_classroom_link,
        ]);

        $baseData = $request->only(['assignment_id', 'title', 'duration_minutes', 'type', 'meeting_link']);
        $baseData['approval_status'] = 'pending_approval';

        $repeat = $request->input('repeat', 'none');
        $count  = $repeat !== 'none' ? (int) $request->input('repeat_count', 1) : 1;
        $intervalDays = $repeat === 'biweekly' ? 14 : 7;
        $scheduledAt = \Carbon\Carbon::parse($request->scheduled_at);

        $sessions = [];
        for ($i = 0; $i < $count; $i++) {
            $session = ClassSession::create(array_merge($baseData, [
                'scheduled_at' => $i === 0 ? $scheduledAt : $scheduledAt->copy()->addDays($intervalDays * $i),
            ]));
            $sessions[] = $session;
        }
        $session = $sessions[0]; // for notification reference

        // Notify parent
        AppNotification::create([
            'user_id' => $assignment->request->parent_id,
            'type'    => 'session',
            'title'   => 'Session Scheduled',
            'body'    => count($sessions) > 1
                ? count($sessions) . ' recurring sessions starting ' . $scheduledAt->format('D, d M Y') . ' submitted for approval.'
                : 'A new session "' . $session->title . '" has been scheduled for ' . $session->scheduled_at->format('D, d M Y \a\t h:i A') . '. Awaiting admin approval.',
            'data'    => ['session_id' => $session->id],
        ]);

        // Notify admin
        \App\Models\User::where('role', 'admin')->each(function ($admin) use ($session, $assignment, $sessions) {
            AppNotification::create([
                'user_id' => $admin->id,
                'type'    => 'session',
                'title'   => 'Session Needs Approval',
                'body'    => $assignment->teacher->name . ' scheduled ' . count($sessions) . ' session(s) starting "' . $session->title . '" on ' . $session->scheduled_at->format('D, d M Y \a\t h:i A') . '.',
                'data'    => ['session_id' => $session->id],
            ]);
        });

        $msg = count($sessions) > 1
            ? count($sessions) . ' recurring sessions submitted for admin approval.'
            : 'Session submitted for admin approval.';

        return back()->with('success', $msg);
    }

    public function show(ClassSession $session)
    {
        abort_if($session->assignment->teacher_id !== auth()->id(), 403);
        $session->load([
            'assignment.request.student',
            'assignment.request.parent',
            'assignment.materials.submissions.student',
            'assignment.quizzes.attempts.student',
            'attendance.user',
            'materials.submissions.student',
            'materials',
            'rescheduleRequests.requestedBy',
        ]);
        return view('teacher.sessions.show', compact('session'));
    }

    public function start(ClassSession $session)
    {
        abort_if($session->assignment->teacher_id !== auth()->id(), 403);
        abort_unless($session->isApproved(), 403, 'This session has not been approved by admin yet.');

        $session->update(['status' => 'live', 'started_at' => now()]);

        // Log teacher attendance
        SessionAttendance::firstOrCreate(
            ['session_id' => $session->id, 'user_id' => auth()->id()],
            ['joined_at' => now()]
        );

        // Notify parent
        AppNotification::create([
            'user_id' => $session->assignment->request->parent_id,
            'type'    => 'session',
            'title'   => 'Class is Live! 🎥',
            'body'    => '"' . $session->title . '" has started. Join now!',
            'data'    => ['session_id' => $session->id, 'room_id' => $session->webrtc_room_id],
        ]);

        Mail::to($session->assignment->request->parent->email)->queue(new SessionStarted($session));

        // Notify admin
        \App\Models\User::where('role', 'admin')->each(function ($admin) use ($session) {
            AppNotification::create([
                'user_id' => $admin->id,
                'type'    => 'session',
                'title'   => 'Class Started 🔴',
                'body'    => '"' . $session->title . '" is now live.',
                'data'    => ['session_id' => $session->id],
            ]);
        });

        return redirect()->route('sessions.room', $session->webrtc_room_id);
    }

    public function complete(ClassSession $session, Request $request)
    {
        abort_if($session->assignment->teacher_id !== auth()->id(), 403);
        $request->validate([
            'notes' => 'nullable|string|max:2000',
            'recording' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:512000',
            'recording_url' => 'nullable|url|max:2048',
        ]);

        $recordingUrl = $request->recording_url;
        if ($request->hasFile('recording')) {
            $recordingUrl = Storage::disk('public')->url(
                $request->file('recording')->store('recordings/' . $session->assignment_id, 'public')
            );
        }

        $session->update([
            'status'          => 'completed',
            'approval_status' => 'approved',
            'approved_by'     => $session->approved_by ?? auth()->id(),
            'notes'           => $request->notes,
            'recording_url'   => $recordingUrl ?: $session->recording_url,
        ]);

        SessionAttendance::where('session_id', $session->id)
            ->where('user_id', auth()->id())
            ->whereNull('left_at')
            ->update(['left_at' => now()]);

        return back()->with('success', 'Session marked as completed.');
    }

    public function cancel(ClassSession $session)
    {
        abort_if($session->assignment->teacher_id !== auth()->id(), 403);
        abort_if(in_array($session->status, ['live', 'completed']), 422, 'Cannot cancel a live or completed session.');

        $session->update(['status' => 'cancelled', 'approval_status' => 'rejected']);

        AppNotification::create([
            'user_id' => $session->assignment->request->parent_id,
            'type'    => 'session',
            'title'   => 'Session Cancelled',
            'body'    => '"' . $session->title . '" scheduled for ' . $session->scheduled_at->format('D, d M Y') . ' has been cancelled by the teacher.',
            'data'    => ['session_id' => $session->id],
        ]);

        \App\Models\User::where('role', 'admin')->each(fn ($admin) => AppNotification::create([
            'user_id' => $admin->id,
            'type'    => 'session',
            'title'   => 'Session Cancelled',
            'body'    => $session->assignment->teacher->name . ' cancelled "' . $session->title . '".',
            'data'    => ['session_id' => $session->id],
        ]));

        return back()->with('success', 'Session cancelled.');
    }

    public function uploadMaterial(Request $request, ClassSession $session)
    {
        abort_if($session->assignment->teacher_id !== auth()->id(), 403);
        $request->validate([
            'title' => 'required|string|max:255',
            'type'  => 'required|in:document,video,youtube,image,link,assignment',
            'file'  => 'nullable|file|max:20480',
            'link'  => 'nullable|url',
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materials/' . $session->assignment_id, 'public');
        }

        $materialType = $request->type === 'youtube' ? 'link' : $request->type;
        $materialLink = $path ?? $request->link;
        if ($request->type === 'youtube' && $request->link) {
            $materialLink = $request->link;
        }

        ClassroomMaterial::create([
            'assignment_id' => $session->assignment_id,
            'session_id'    => $session->id,
            'uploaded_by'   => auth()->id(),
            'title'         => $request->title,
            'file_path'     => $materialLink,
            'type'          => $materialType,
        ]);

        return back()->with('success', 'Material uploaded.');
    }
}
