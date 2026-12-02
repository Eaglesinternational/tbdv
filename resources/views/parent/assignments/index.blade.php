@extends('layouts.app')
@section('title', "My Children's Tutors")

@section('content')
<h4 class="fw-bold mb-4 mt-4" style="color:#1a3c6e;">👨‍🏫 My Children's Tutors</h4>

@forelse($assignments as $assignment)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-1">{{ $assignment->request->subject ?? 'N/A' }}</h6>
                <div class="text-muted small">
                    Student: {{ $assignment->request->student->name ?? 'N/A' }} &bull;
                    Teacher: {{ $assignment->teacher->name ?? 'Unassigned' }}
                    @if($assignment->teacher?->teacherProfile?->teacher_code)
                        &bull; Code: <code>{{ $assignment->teacher->teacherProfile->teacher_code }}</code>
                    @endif
                </div>
                <div class="text-muted small">
                    Rate: {{ number_format($assignment->flat_rate, 2) }} &bull;
                    Type: {{ ucfirst($assignment->pricing_type) }}
                </div>
            </div>
            <span class="badge bg-{{ $assignment->status === 'active' ? 'success' : ($assignment->status === 'paused' ? 'warning text-dark' : 'secondary') }}">
                {{ ucfirst($assignment->status) }}
            </span>
        </div>

        @if($assignment->status === 'active')
        <div class="mt-3">
            <form class="disengage-form" method="POST" action="{{ route('parent.assignments.disengage', $assignment) }}"
                  data-teacher="{{ $assignment->teacher->name ?? 'this teacher' }}">
                @csrf
                <button type="button" class="btn btn-sm btn-outline-danger disengage-btn">🚫 Disengage Teacher</button>
            </form>
        </div>
        @endif

        @if($assignment->status === 'closed')
        <div class="mt-3">
            <form class="delete-form" method="POST" action="{{ route('parent.assignments.destroy', $assignment) }}">
                @csrf @method('DELETE')
                <button type="button" class="btn btn-sm btn-danger delete-btn">🗑️ Delete</button>
            </form>
        </div>
        @endif

        @if($assignment->sessions->count())
        <div class="mt-3">
            <div class="small fw-semibold text-muted mb-1">Recent Sessions</div>
            @foreach($assignment->sessions as $session)
            <div class="small text-muted">
                📅 {{ $session->title }} — {{ $session->scheduled_at->format('d M Y, h:i A') }}
                <span class="badge bg-{{ $session->status === 'completed' ? 'success' : ($session->status === 'live' ? 'danger' : 'warning text-dark') }} ms-1">
                    {{ ucfirst($session->status) }}
                </span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@empty
<div class="text-center text-muted py-5">
    <div class="fs-1">📚</div>
    <p class="mt-2">No assignments yet. Submit a tutor request to get started.</p>
    <a href="{{ route('parent.tutor-requests.index') }}" class="btn btn-primary btn-sm" style="background:#1a3c6e;border-color:#1a3c6e;">
        Request a Tutor
    </a>
</div>
@endforelse
@endsection

@push('scripts')
<script>
document.querySelectorAll('.disengage-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('.disengage-form');
        const teacher = form.dataset.teacher;
        Swal.fire({
            title: 'Disengage Teacher?',
            html: `Are you sure you want to disengage <strong>${teacher}</strong>?<br><small class="text-muted">The request will go back to admin for re-matching.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, disengage',
            cancelButtonText: 'Cancel',
        }).then(result => {
            if (result.isConfirmed) form.submit();
        });
    });
});

document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('.delete-form');
        Swal.fire({
            title: 'Delete Assignment?',
            text: 'This will permanently remove this assignment record.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
        }).then(result => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush
