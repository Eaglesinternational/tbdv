@extends('layouts.app')
@section('title', 'My Children')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">🎒 My Children</h4>
    <button class="btn btn-primary btn-sm mt-4" style="background:#1a3c6e;border-color:#1a3c6e;" data-bs-toggle="modal" data-bs-target="#addChildModal">
        + Add Child
    </button>
</div>

@if($children->isEmpty())
    <div class="card border-0 shadow-sm text-center py-5">
        <div style="font-size:56px;">🎒</div>
        <h5 class="fw-bold mt-3">No children added yet</h5>
        <p class="text-muted">Add your child's details so we can find the right tutor for them.</p>
        <div>
            <button class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;" data-bs-toggle="modal" data-bs-target="#addChildModal">
                + Add First Child
            </button>
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach($children as $child)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-bold"
                             style="width:48px;height:48px;font-size:18px;">
                            {{ strtoupper(substr($child->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold">{{ $child->name }}</div>
                            <div class="text-muted small">Grade: {{ $child->grade ?? '—' }}</div>
                        </div>
                    </div>
                    <p class="small text-muted mb-1">
                        <strong>Subjects:</strong> {{ implode(', ', $child->subjects_needed ?? []) ?: '—' }}
                    </p>
                    <p class="small text-muted mb-1">
                        <strong>DOB:</strong> {{ $child->date_of_birth?->format('d M Y') ?? '—' }}
                    </p>
                    @if($child->notes)
                    <p class="small text-muted mb-0"><strong>Notes:</strong> {{ $child->notes }}</p>
                    @endif
                </div>
                <div class="card-footer bg-white border-0 pt-0">
                    @if($child->user)
                    <div class="small text-success mb-2">Student portal account active: {{ $child->user->email }}</div>
                    <button class="btn btn-sm btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#resetAccount{{ $child->id }}">Reset student password</button>
                    @else
                    <button class="btn btn-sm btn-primary w-100 mb-2" style="background:#1a3c6e;border-color:#1a3c6e;" data-bs-toggle="modal" data-bs-target="#createAccount{{ $child->id }}">Create student login</button>
                    @endif
                    <button class="btn btn-sm btn-outline-secondary w-100" disabled>✏️ Edit </button>
                </div>
            </div>
            <div class="modal fade" id="{{ $child->user ? 'resetAccount' : 'createAccount' }}{{ $child->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
                <form method="POST" action="{{ $child->user ? route('parent.children.account.password', $child) : route('parent.children.account.create', $child) }}">@csrf
                    <div class="modal-header"><h5 class="modal-title">{{ $child->user ? 'Reset' : 'Create' }} {{ $child->name }}'s student login</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        @if(!$child->user)<div class="mb-3"><label class="form-label">Student email</label><input name="email" type="email" class="form-control" required></div>@endif
                        <div class="mb-3"><label class="form-label">New password</label><input name="password" type="password" class="form-control" minlength="8" required></div>
                        <div><label class="form-label">Confirm password</label><input name="password_confirmation" type="password" class="form-control" minlength="8" required></div>
                        <p class="small text-muted mt-3 mb-0">This login is restricted to {{ $child->name }}'s learning activities.</p>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save student login</button></div>
                </form>
            </div></div></div>
        </div>
        @endforeach
    </div>
@endif

{{-- Add Child Modal --}}
<div class="modal fade" id="addChildModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('parent.children.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Child</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Child's Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Grade / Class</label>
                            <input type="text" name="grade" class="form-control" placeholder="e.g. JSS 2, Grade 5">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Subjects Needed (comma-separated)</label>
                        <input type="text" name="subjects_needed" class="form-control" placeholder="e.g. Mathematics, English">
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Additional Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Any special needs or preferences..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Save Child</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
