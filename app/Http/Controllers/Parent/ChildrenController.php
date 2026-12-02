<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ChildrenController extends Controller
{
    public function index()
    {
        $children = auth()->user()->students()->with('user')->latest()->get();
        return view('parent.children.index', compact('children'));
    }

    public function createAccount(Request $request, Student $student)
    {
        abort_if($student->parent_id !== auth()->id(), 403);
        abort_if($student->user_id, 422, 'This child already has a student account.');

        $data = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $student->name,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'student',
            'status' => 'active',
        ]);
        $student->update(['user_id' => $user->id]);

        return back()->with('success', 'Student account created. Your child can now log in with the email and password you set.');
    }

    public function resetAccount(Request $request, Student $student)
    {
        abort_if($student->parent_id !== auth()->id() || ! $student->user, 403);
        $data = $request->validate(['password' => 'required|string|min:8|confirmed']);
        $student->user->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Student password updated.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'grade' => 'nullable|string|max:50',
        ]);

        $subjects = array_filter(array_map('trim', explode(',', $request->subjects_needed ?? '')));

        auth()->user()->students()->create([
            'name'            => $request->name,
            'grade'           => $request->grade,
            'date_of_birth'   => $request->date_of_birth ?: null,
            'subjects_needed' => array_values($subjects),
            'notes'           => $request->notes,
        ]);

        return back()->with('success', $request->name . ' added successfully.');
    }
}
