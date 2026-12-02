<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\ClassSession;
use App\Models\RescheduleRequest;
use Illuminate\Http\Request;

class RescheduleController extends Controller
{
    public function propose(Request $request, ClassSession $session)
    {
        $this->authorizeAccess($session);

        $request->validate([
            'proposed_at' => 'required|date|after:now',
            'reason'      => 'nullable|string|max:500',
        ]);

        // Cancel any existing pending request
        RescheduleRequest::where('session_id', $session->id)->where('status', 'pending')->delete();

        RescheduleRequest::create([
            'session_id'   => $session->id,
            'requested_by' => auth()->id(),
            'proposed_at'  => $request->proposed_at,
            'reason'       => $request->reason,
        ]);

        // Notify the other party
        $notifyUserId = $this->otherPartyId($session);
        AppNotification::create([
            'user_id' => $notifyUserId,
            'type'    => 'session',
            'title'   => 'Reschedule Requested',
            'body'    => auth()->user()->name . ' proposed rescheduling "' . $session->title . '" to ' . \Carbon\Carbon::parse($request->proposed_at)->format('D, d M Y \a\t h:i A') . '.',
            'data'    => ['session_id' => $session->id],
        ]);

        return back()->with('success', 'Reschedule request sent.');
    }

    public function approve(RescheduleRequest $reschedule)
    {
        $this->authorizeAccess($reschedule->session);
        abort_if($reschedule->requested_by === auth()->id(), 403, 'You cannot approve your own request.');
        abort_if($reschedule->status !== 'pending', 422);

        $reschedule->session->update(['scheduled_at' => $reschedule->proposed_at]);
        $reschedule->update(['status' => 'approved']);

        AppNotification::create([
            'user_id' => $reschedule->requested_by,
            'type'    => 'session',
            'title'   => 'Reschedule Approved ✅',
            'body'    => '"' . $reschedule->session->title . '" has been rescheduled to ' . $reschedule->proposed_at->format('D, d M Y \a\t h:i A') . '.',
            'data'    => ['session_id' => $reschedule->session_id],
        ]);

        return back()->with('success', 'Session rescheduled successfully.');
    }

    public function reject(RescheduleRequest $reschedule)
    {
        $this->authorizeAccess($reschedule->session);
        abort_if($reschedule->requested_by === auth()->id(), 403, 'You cannot reject your own request.');
        abort_if($reschedule->status !== 'pending', 422);

        $reschedule->update(['status' => 'rejected']);

        AppNotification::create([
            'user_id' => $reschedule->requested_by,
            'type'    => 'session',
            'title'   => 'Reschedule Rejected ❌',
            'body'    => 'Your reschedule request for "' . $reschedule->session->title . '" was declined.',
            'data'    => ['session_id' => $reschedule->session_id],
        ]);

        return back()->with('success', 'Reschedule request rejected.');
    }

    private function authorizeAccess(ClassSession $session): void
    {
        $user = auth()->user();
        $isTeacher = $session->assignment->teacher_id === $user->id;
        $isParent  = $session->assignment->request->parent_id === $user->id;
        abort_unless($isTeacher || $isParent || $user->isAdmin(), 403);
    }

    private function otherPartyId(ClassSession $session): int
    {
        $user = auth()->user();
        if ($user->isTeacher()) return $session->assignment->request->parent_id;
        return $session->assignment->teacher_id;
    }
}
