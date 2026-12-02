<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Assignment;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::whereHas('request', fn ($q) => $q->where('parent_id', auth()->id()))
            ->with(['request.student', 'teacher.teacherProfile', 'sessions' => fn ($q) => $q->latest()->limit(3)])
            ->latest()
            ->get();

        return view('parent.assignments.index', compact('assignments'));
    }

    public function disengage(Assignment $assignment)
    {
        abort_unless($assignment->request->parent_id === auth()->id(), 403);

        if ($assignment->status !== 'active') {
            return redirect()->route('parent.assignments.index')->with('error', 'This assignment is no longer active.');
        }

        $assignment->update(['status' => 'closed']);
        $assignment->request->update(['status' => 'pending']);

        return redirect()->route('parent.assignments.index')->with('success', 'Teacher disengaged. Admin will re-match you with a new teacher.');
    }

    public function destroy(Assignment $assignment)
    {
        abort_unless($assignment->request->parent_id === auth()->id(), 403);
        abort_unless($assignment->status === 'closed', 403, 'Only closed assignments can be deleted.');

        $assignment->request->delete();
        $assignment->delete();

        return redirect()->route('parent.assignments.index')->with('success', 'Assignment deleted.');
    }
}
