<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;

class StudentsController extends Controller
{
    public function index()
    {
        $assignments = auth()->user()->assignments()
            ->with(['request.student', 'request.parent'])
            ->where('status', 'active')
            ->latest()->get();

        return view('teacher.students.index', compact('assignments'));
    }
}
