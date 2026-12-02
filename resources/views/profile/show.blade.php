@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">My Profile</h4>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm" style="background:#1a3c6e;border-color:#1a3c6e;">Edit Profile</a>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex align-items-center gap-4 p-4">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;">
                @else
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fs-3 fw-bold"
                         style="width:80px;height:80px;min-width:80px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="mb-1 text-muted">{{ $user->email }}</p>
                    <p class="mb-1 text-muted">{{ $user->phone }}</p>
                    <p class="mb-2 text-muted small">🌍 {{ $user->timezone ?? 'Africa/Lagos' }}</p>
                    <span class="badge badge-role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                    <span class="badge {{ $user->status === 'active' ? 'bg-success' : ($user->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }} ms-1">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>
            </div>
        </div>

        @if($user->isTeacher() && $user->teacherProfile)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Teacher Details</div>
            <div class="card-body">
                <p><strong>Teacher Code:</strong> <code>{{ $user->teacherProfile->teacher_code ?? 'Pending approval' }}</code></p>
                <p><strong>Qualifications:</strong> {{ $user->teacherProfile->qualifications ?? '—' }}</p>
                <p><strong>Subjects:</strong> {{ implode(', ', $user->teacherProfile->subjects ?? []) ?: '—' }}</p>
                <p class="mb-0"><strong>Bio:</strong> {{ $user->teacherProfile->bio ?? '—' }}</p>
            </div>
        </div>
        @if(!empty(array_filter($user->teacherProfile->availability ?? [])))
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Weekly Availability</div>
            <div class="card-body">
                <div class="row g-2">
                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                @php $slots = $user->teacherProfile->availability[$day] ?? []; @endphp
                @if(count($slots))
                <div class="col-md-6">
                    <div class="fw-semibold small">{{ $day }}</div>
                    <div class="text-muted small">{{ implode(', ', $slots) }}</div>
                </div>
                @endif
                @endforeach
                </div>
            </div>
        </div>
        @endif
        @endif

        {{-- Contract status --}}
        @if(!$user->isAdmin())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span>📄 Contractor Agreement</span>
                @if($user->hasAcceptedContract())
                    <span class="badge bg-success">Signed</span>
                @else
                    <span class="badge bg-danger">Not Signed</span>
                @endif
            </div>
            <div class="card-body">
                @if($user->hasAcceptedContract())
                    <p class="mb-1 small">Signed as <strong>{{ $user->contract_signed_name }}</strong></p>
                    <p class="mb-3 small text-muted">{{ $user->contract_accepted_at->format('d F Y, h:i A') }} &bull; {{ $user->contract_version }}</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('contract.show') }}" class="btn btn-outline-secondary btn-sm">👁 View Contract</a>
                        <a href="{{ route('contract.download') }}" class="btn btn-outline-primary btn-sm">⬇️ Download PDF</a>
                    </div>
                @else
                    <p class="text-muted small mb-3">You have not signed the contractor agreement yet.</p>
                    <a href="{{ route('contract.show') }}" class="btn btn-primary btn-sm" style="background:#1a3c6e;border-color:#1a3c6e;">✍️ Sign Now</a>
                @endif
            </div>
        </div>
        @endif

        @if($user->isParent())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Children</div>
            <div class="card-body">
                @forelse($user->students as $student)
                <div class="border rounded p-2 mb-2">
                    <strong>{{ $student->name }}</strong>
                    <span class="text-muted small ms-2">Grade: {{ $student->grade }}</span>
                    <span class="text-muted small ms-2">Subjects: {{ implode(', ', $student->subjects_needed ?? []) }}</span>
                </div>
                @empty
                <p class="text-muted mb-0">No children added. <a href="{{ route('profile.edit') }}">Add now</a></p>
                @endforelse
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
