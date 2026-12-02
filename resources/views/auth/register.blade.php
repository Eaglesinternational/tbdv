@extends('layouts.app')
@section('title', 'Sign Up')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-4" style="color:#1a3c6e;">Create Account</h4>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">I am registering as</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="role" id="roleParent"
                                       value="parent" {{ old('role','parent') === 'parent' ? 'checked' : '' }}>
                                <label class="form-check-label" for="roleParent">👨‍👩‍👧 Parent</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="role" id="roleTeacher"
                                       value="teacher" {{ old('role') === 'teacher' ? 'checked' : '' }}>
                                <label class="form-check-label" for="roleTeacher">👩‍🏫 Teacher</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="avatar">Profile Photo</label>
                        <input id="avatar" type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/webp" required>
                        <div class="form-text">JPG, PNG, or WEBP; up to 2 MB.</div>
                        <img id="avatarPreview" class="d-none rounded-circle mt-2" alt="Selected profile photo preview"
                             style="width:96px;height:96px;object-fit:cover;">
                        @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="identity_document_type">Supporting Identity Document</label>
                        <select id="identity_document_type" name="identity_document_type" class="form-select @error('identity_document_type') is-invalid @enderror" required>
                            <option value="">Select document type</option>
                            <option value="drivers_license" {{ old('identity_document_type') === 'drivers_license' ? 'selected' : '' }}>Driver's Licence</option>
                            <option value="national_id" {{ old('identity_document_type') === 'national_id' ? 'selected' : '' }}>National ID Card</option>
                            <option value="passport" {{ old('identity_document_type') === 'passport' ? 'selected' : '' }}>International Passport</option>
                        </select>
                        @error('identity_document_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="identity_document">Upload Supporting Document</label>
                        <input id="identity_document" type="file" name="identity_document" class="form-control @error('identity_document') is-invalid @enderror"
                               accept="image/jpeg,image/png,application/pdf" required>
                        <div class="form-text">JPG, PNG, or PDF; up to 5 MB. This document is visible only to administrators for verification.</div>
                        @error('identity_document')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <div id="teacherNote" class="alert alert-info small d-none">
                        ℹ️ Teacher accounts require admin approval before you can log in.
                    </div>

                    <button type="submit" class="btn btn-primary w-100" style="background:#1a3c6e;border-color:#1a3c6e;">
                        Sign Up
                    </button>
                </form>

                <p class="text-center mt-3 mb-0 small">
                    Already have an account? <a href="{{ route('login') }}">Sign in here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="role"]').forEach(r => {
    r.addEventListener('change', () => {
        document.getElementById('teacherNote').classList.toggle('d-none', r.value !== 'teacher');
    });
});
// Show on load if teacher pre-selected
if (document.querySelector('input[name="role"]:checked')?.value === 'teacher') {
    document.getElementById('teacherNote').classList.remove('d-none');
}

const avatarInput = document.getElementById('avatar');
const avatarPreview = document.getElementById('avatarPreview');

avatarInput?.addEventListener('change', () => {
    const [file] = avatarInput.files;

    if (!file || !file.type.startsWith('image/')) {
        avatarPreview.classList.add('d-none');
        avatarPreview.removeAttribute('src');
        return;
    }

    const reader = new FileReader();
    reader.addEventListener('load', () => {
        avatarPreview.src = reader.result;
        avatarPreview.classList.remove('d-none');
    });
    reader.readAsDataURL(file);
});
</script>
@endsection
