<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\ParentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'phone'    => 'required|string|max:20',
            'role'     => 'required|in:parent,teacher',
            'password' => ['required', 'confirmed', Password::min(8)],
            'avatar'   => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'identity_document_type' => 'required|in:drivers_license,national_id,passport',
            'identity_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $avatarPath = $request->file('avatar')->store('avatars', 'public');
        $identityDocumentPath = $request->file('identity_document')->store('identity-documents');

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
            'status'   => $request->role === 'teacher' ? 'pending' : 'active',
            'avatar'   => $avatarPath,
            'identity_document' => $identityDocumentPath,
            'identity_document_type' => $request->identity_document_type,
        ]);

        if ($request->role === 'teacher') {
            TeacherProfile::create(['user_id' => $user->id]);

            User::where('role', 'admin')->each(fn ($admin) =>
                AppNotification::create([
                    'user_id' => $admin->id,
                    'type'    => 'teacher_registration',
                    'title'   => 'New Teacher Registration',
                    'body'    => $user->name . ' registered as a teacher and is awaiting approval.',
                    'data'    => ['user_id' => $user->id],
                ])
            );

            return redirect()->route('login')
                ->with('success', 'Registration successful! Your account is pending admin approval.');
        }

        ParentProfile::create(['user_id' => $user->id]);
        Auth::login($user);
        return redirect()->route('dashboard');
    }
}
