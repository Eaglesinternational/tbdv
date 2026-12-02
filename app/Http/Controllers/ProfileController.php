<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Subject;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load(['teacherProfile', 'parentProfile', 'students']);
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user()->load(['teacherProfile', 'parentProfile', 'students']);
        $subjects = Subject::active()->orderBy('level_group')->orderBy('stream')->orderBy('name')->get();
        return view('profile.edit', compact('user', 'subjects'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:20',
            'timezone' => 'nullable|string|timezone',
            'avatar'   => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update(['name' => $request->name, 'phone' => $request->phone, 'timezone' => $request->timezone ?? 'Africa/Lagos']);

        if ($user->isTeacher()) {
            $request->validate([
                'bio'            => 'nullable|string',
                'qualifications' => 'nullable|string|max:500',
                'subjects'       => 'nullable|array',
                'bank_name'      => 'nullable|string|max:100',
                'account_number' => 'nullable|string|max:20',
                'account_name'   => 'nullable|string|max:100',
            ]);
            $availability = [];
            foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day) {
                $availability[$day] = $request->input("availability.{$day}", []);
            }
            $user->teacherProfile()->updateOrCreate(
                ['user_id' => $user->id],
                array_merge(
                    $request->only(['bio', 'qualifications', 'bank_name', 'account_number', 'account_name']),
                    ['subjects' => $request->input('subjects', [])],
                    ['availability' => $availability]
                )
            );
        }

        if ($user->isParent()) {
            $request->validate(['address' => 'nullable|string|max:255']);
            $user->parentProfile()->updateOrCreate(
                ['user_id' => $user->id],
                ['address' => $request->address, 'preferred_payment' => $request->preferred_payment ?? 'paystack']
            );
        }

        return back()->with('success', 'Profile updated successfully.');
    }
}
