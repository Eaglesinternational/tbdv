<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('level_group')->orderBy('stream')->orderBy('name')->paginate(200);
        return view('admin.subjects.index', compact('subjects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'level_group' => 'required|in:' . implode(',', array_keys(Subject::LEVEL_GROUPS)),
            'stream'      => 'required|in:' . implode(',', array_keys(Subject::STREAMS)),
        ]);

        // stream must be general for non-senior levels
        if ($data['level_group'] !== 'senior_secondary') {
            $data['stream'] = 'general';
        }

        Subject::create($data);
        return back()->with('success', 'Subject added.');
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'level_group' => 'required|in:' . implode(',', array_keys(Subject::LEVEL_GROUPS)),
            'stream'      => 'required|in:' . implode(',', array_keys(Subject::STREAMS)),
            'is_active'   => 'boolean',
        ]);

        if ($data['level_group'] !== 'senior_secondary') {
            $data['stream'] = 'general';
        }

        $subject->update($data);
        return back()->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return back()->with('success', 'Subject deleted.');
    }
}
