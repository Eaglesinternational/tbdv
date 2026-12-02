<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SessionApproved;
use App\Mail\SessionRejected;
use App\Models\AppNotification;
use App\Models\ClassSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $sessions = ClassSession::with(['assignment.teacher', 'assignment.request.student', 'assignment.request.parent'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->approval, fn ($q) => $q->where('approval_status', $request->approval))
            ->orderBy('scheduled_at', 'desc')
            ->paginate(20);

        $stats = [
            'pending_approval' => ClassSession::where('approval_status', 'pending_approval')->count(),
            'scheduled'        => ClassSession::where('status', 'scheduled')->where('approval_status', 'approved')->count(),
            'live'             => ClassSession::where('status', 'live')->count(),
            'completed'        => ClassSession::where('status', 'completed')->count(),
        ];

        return view('admin.sessions.index', compact('sessions', 'stats'));
    }

    public function show(ClassSession $session)
    {
        $session->load([
            'assignment.teacher',
            'assignment.request.student',
            'assignment.request.parent',
            'attendance.user',
            'materials',
            'approvedBy',
            'ratings.parent',
        ]);

        return view('admin.sessions.show', compact('session'));
    }

    public function approve(ClassSession $session)
    {
        abort_unless($session->isPendingApproval(), 422, 'Session is not pending approval.');

        $session->update([
            'approval_status' => 'approved',
            'approved_by'     => auth()->id(),
            'rejection_reason' => null,
        ]);

        // Notify teacher
        AppNotification::create([
            'user_id' => $session->assignment->teacher_id,
            'type'    => 'session',
            'title'   => 'Session Approved ✅',
            'body'    => 'Your session "' . $session->title . '" on ' . $session->scheduled_at->format('D, d M Y \a\t h:i A') . ' has been approved. You can now start it.',
            'data'    => ['session_id' => $session->id],
        ]);

        // Notify parent
        AppNotification::create([
            'user_id' => $session->assignment->request->parent_id,
            'type'    => 'session',
            'title'   => 'Session Confirmed ✅',
            'body'    => '"' . $session->title . '" on ' . $session->scheduled_at->format('D, d M Y \a\t h:i A') . ' has been confirmed.',
            'data'    => ['session_id' => $session->id],
        ]);

        Mail::to($session->assignment->teacher->email)->queue(new SessionApproved($session, 'teacher'));
        Mail::to($session->assignment->request->parent->email)->queue(new SessionApproved($session, 'parent'));

        return back()->with('success', 'Session approved and both parties notified.');
    }

    public function reject(Request $request, ClassSession $session)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        $session->update([
            'approval_status'  => 'rejected',
            'rejection_reason' => $request->reason,
        ]);

        // Notify teacher
        AppNotification::create([
            'user_id' => $session->assignment->teacher_id,
            'type'    => 'session',
            'title'   => 'Session Rejected ❌',
            'body'    => 'Your session "' . $session->title . '" was rejected. Reason: ' . $request->reason,
            'data'    => ['session_id' => $session->id],
        ]);

        Mail::to($session->assignment->teacher->email)->queue(new SessionRejected($session));

        return back()->with('success', 'Session rejected and teacher notified.');
    }

    public function cancel(ClassSession $session)
    {
        abort_if(in_array($session->status, ['live', 'completed']), 422, 'Cannot cancel a live or completed session.');

        $session->update(['status' => 'cancelled']);

        AppNotification::create([
            'user_id' => $session->assignment->teacher_id,
            'type'    => 'session',
            'title'   => 'Session Cancelled by Admin',
            'body'    => '"' . $session->title . '" has been cancelled by the admin.',
            'data'    => ['session_id' => $session->id],
        ]);

        AppNotification::create([
            'user_id' => $session->assignment->request->parent_id,
            'type'    => 'session',
            'title'   => 'Session Cancelled',
            'body'    => '"' . $session->title . '" has been cancelled.',
            'data'    => ['session_id' => $session->id],
        ]);

        return back()->with('success', 'Session cancelled.');
    }

    public function report(ClassSession $session)
    {
        $session->load([
            'assignment.teacher',
            'assignment.request.student',
            'assignment.request.parent',
            'attendance.user',
            'materials',
            'approvedBy',
        ]);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.sessions.report-pdf', compact('session'));

        return $pdf->download('Session_Report_' . $session->id . '_' . str_replace(' ', '_', $session->title) . '.pdf');
    }
}
