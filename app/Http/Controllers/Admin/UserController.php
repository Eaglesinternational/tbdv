<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->role, fn($q) => $q->where('role', $request->role))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            }))
            ->with(['teacherProfile', 'parentProfile'])
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['teacherProfile', 'parentProfile', 'students']);
        return view('admin.users.show', compact('user'));
    }

    public function downloadIdentityDocument(User $user)
    {
        abort_unless($user->identity_document && Storage::exists($user->identity_document), 404);

        return Storage::download(
            $user->identity_document,
            $user->identity_document_type . '-' . $user->id . '.' . pathinfo($user->identity_document, PATHINFO_EXTENSION)
        );
    }

    public function approve(User $user)
    {
        abort_unless($user->isTeacher(), 422, 'Only teacher accounts require approval.');

        $teacherProfile = $user->teacherProfile()->firstOrFail();
        $teacherCode = $teacherProfile->teacher_code ?: $this->makeTeacherCode($user->name, $teacherProfile->id);

        $user->update(['status' => 'active']);
        $teacherProfile->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'teacher_code' => $teacherCode,
        ]);
        return back()->with('success', "{$user->name} has been approved. Teacher code: {$teacherCode}.");
    }

    public function suspend(User $user)
    {
        $user->update(['status' => 'suspended']);
        return back()->with('success', "{$user->name} has been suspended.");
    }

    public function reactivate(User $user)
    {
        $user->update(['status' => 'active']);
        return back()->with('success', "{$user->name} has been reactivated.");
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    private function makeTeacherCode(string $name, int $profileId): string
    {
        $firstName = Str::of($name)
            ->trim()
            ->before(' ')
            ->ascii()
            ->replaceMatches('/[^A-Za-z0-9]/', '')
            ->substr(0, 20);

        return ($firstName->isNotEmpty() ? $firstName : 'Teacher') . str_pad((string) $profileId, 4, '0', STR_PAD_LEFT);
    }
}
