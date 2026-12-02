<?php

namespace App\Http\Controllers;

use App\Models\ClassSession;
use App\Models\SessionAttendance;

class VideoRoomController extends Controller
{
    public function room(string $roomId)
    {
        $session = ClassSession::where('webrtc_room_id', $roomId)
            ->with(['assignment.teacher', 'assignment.request.student', 'assignment.request.parent'])
            ->firstOrFail();

        $user = auth()->user();

        $isTeacher = $session->assignment->teacher_id === $user->id;
        $isStudent = $user->isStudent() && $session->assignment->request->student->user_id !== null
                     && $session->assignment->request->student->user_id === $user->id;
        $isParent  = $user->isParent() && $session->assignment->request->parent_id === $user->id;
        abort_if(!$isTeacher && !$isStudent && !$isParent && !$user->isAdmin(), 403);

        $studentId = $isStudent ? $session->assignment->request->student_id : null;

        SessionAttendance::firstOrCreate(
            ['session_id' => $session->id, 'user_id' => $user->id],
            ['student_id' => $studentId, 'joined_at' => now()]
        );

        $isAdmin = $user->isAdmin();

        return view('sessions.room', compact('session', 'isTeacher', 'isAdmin', 'isParent'));
    }

    public function leave(ClassSession $session)
    {
        SessionAttendance::where('session_id', $session->id)
            ->where('user_id', auth()->id())
            ->whereNull('left_at')
            ->update(['left_at' => now()]);

        return redirect()->route('dashboard')->with('success', 'You have left the session.');
    }
}
