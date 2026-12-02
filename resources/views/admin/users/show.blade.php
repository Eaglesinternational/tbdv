@extends('layouts.app')
@section('title', 'User Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0 mt-3" style="color:#1a3c6e;">User Details</h4>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm mt-3">← Back</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-4">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" class="rounded-circle mb-3" style="width:80px;height:80px;object-fit:cover;">
                @else
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fs-3 fw-bold mx-auto mb-3"
                         style="width:80px;height:80px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <h5 class="fw-bold">{{ $user->name }}</h5>
                <p class="text-muted mb-1">{{ $user->email }}</p>
                <p class="text-muted mb-2">{{ $user->phone }}</p>
                @if($user->identity_document)
                    <p class="mb-2"><span class="text-muted">ID:</span> {{ ucwords(str_replace('_', ' ', $user->identity_document_type)) }}</p>
                    <a href="{{ route('admin.users.identity-document.download', $user) }}" class="btn btn-outline-primary btn-sm">View Identity Document</a>
                @endif
                <span class="badge badge-role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                <span class="badge {{ $user->status === 'active' ? 'bg-success' : ($user->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }} ms-1">
                    {{ ucfirst($user->status) }}
                </span>

                <div class="mt-3 d-flex flex-column gap-2">
                    @if($user->status === 'pending')
                    <form method="POST" action="{{ route('admin.users.approve', $user) }}" class="swal-confirm" data-message="Approve {{ $user->name }} and assign a teacher code?">
                        @csrf
                        <button class="btn btn-success w-100">✅ Approve Account</button>
                    </form>
                    @endif
                    @if($user->status === 'active')
                    <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="swal-confirm" data-message="Suspend {{ $user->name }}?">
                        @csrf
                        <button class="btn btn-warning w-100">⏸ Suspend Account</button>
                    </form>
                    @endif
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="swal-confirm" data-message="Delete {{ $user->name }} permanently? This cannot be undone." data-confirm-text="Yes, delete">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger w-100">🗑 Delete User</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        @if($user->isTeacher() && $user->teacherProfile)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Teacher Profile</div>
            <div class="card-body">
                <p><strong>Qualifications:</strong> {{ $user->teacherProfile->qualifications ?? '—' }}</p>
                <p><strong>Subjects:</strong> {{ implode(', ', $user->teacherProfile->subjects ?? []) ?: '—' }}</p>
                <p><strong>Bio:</strong> {{ $user->teacherProfile->bio ?? '—' }}</p>
                <p><strong>Bank:</strong> {{ $user->teacherProfile->bank_name ?? '—' }}</p>
                <p><strong>Account:</strong> {{ $user->teacherProfile->account_number ?? '—' }} ({{ $user->teacherProfile->account_name ?? '—' }})</p>
                <p><strong>Teacher Code:</strong> <code>{{ $user->teacherProfile->teacher_code ?? 'Assigned on approval' }}</code></p>
                @php
                    $avgRating = \App\Models\SessionRating::whereHas('session.assignment', fn($q) => $q->where('teacher_id', $user->id))->avg('rating');
                    $ratingCount = \App\Models\SessionRating::whereHas('session.assignment', fn($q) => $q->where('teacher_id', $user->id))->count();
                @endphp
                <p><strong>Rating:</strong>
                    @if($avgRating)
                        <span class="text-warning fw-bold">⭐ {{ number_format($avgRating,1) }}/5</span>
                        <span class="text-muted small">({{ $ratingCount }} review{{ $ratingCount !== 1 ? 's' : '' }})</span>
                    @else
                        <span class="text-muted">No ratings yet</span>
                    @endif
                </p>
                <p><strong>Identity Doc:</strong>
                    @if($user->identity_document)
                        <span class="badge bg-success">✅ Uploaded</span>
                        <a href="{{ route('admin.users.identity-document.download', $user) }}" class="btn btn-outline-primary btn-sm ms-2">View</a>
                    @else
                        <span class="badge bg-danger">Not uploaded</span>
                    @endif
                </p>
                <p class="mb-0"><strong>Approved:</strong>
                    @if($user->teacherProfile->is_approved)
                        <span class="text-success">Yes — {{ $user->teacherProfile->approved_at?->format('d M Y') }}</span>
                    @else
                        <span class="text-warning">Not yet</span>
                    @endif
                </p>
            </div>
        </div>
        @endif

        @if($user->isParent())
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Parent Profile</div>
            <div class="card-body">
                <p><strong>Address:</strong> {{ $user->parentProfile?->address ?? '—' }}</p>
                <p class="mb-0"><strong>Preferred Payment:</strong> {{ ucfirst($user->parentProfile?->preferred_payment ?? '—') }}</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Children</div>
            <div class="card-body">
                @forelse($user->students as $student)
                <div class="border rounded p-2 mb-2">
                    <strong>{{ $student->name }}</strong>
                    <span class="text-muted small ms-2">Grade: {{ $student->grade }}</span>
                </div>
                @empty
                <p class="text-muted mb-0">No children added.</p>
                @endforelse
            </div>
        </div>
        @endif
    </div>
</div>
<script>
document.querySelectorAll('.swal-confirm').forEach((form) => {
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        Swal.fire({
            title: 'Confirm action',
            text: this.dataset.message || 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: this.dataset.confirmText || 'Yes, continue',
            cancelButtonText: 'Cancel',
            confirmButtonColor: this.dataset.confirmText ? '#dc3545' : '#1a3c6e',
        }).then((result) => {
            if (result.isConfirmed) this.submit();
        });
    });
});
</script>
@endsection
