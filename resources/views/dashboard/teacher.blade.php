@extends('layouts.app')
@section('title', 'Teacher Dashboard')
@section('content')

<div class="mb-3">
    <h4 class="fw-bold mb-0 mt-3" style="color:#1a3c6e;">Teacher Dashboard</h4>
    <p class="text-muted small">Welcome, {{ $user->name }}</p>
</div>

@if(!auth()->user()->teacherProfile?->is_approved)
<div class="alert alert-info">⏳ Your account is pending admin approval. You'll be notified once approved.</div>
@endif

@php
$profile = auth()->user()->teacherProfile;
$missing = [];
if (!$profile?->bio) $missing[] = 'Bio';
if (!$profile?->qualifications) $missing[] = 'Qualifications';
if (empty($profile?->subjects)) $missing[] = 'Subjects';
if (!$profile?->bank_name || !$profile?->account_number) $missing[] = 'Bank Details';
@endphp
@if(count($missing))
<div class="alert alert-warning d-flex justify-content-between align-items-center">
    <span>⚠️ Your profile is incomplete: <strong>{{ implode(', ', $missing) }}</strong> missing.</span>
    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-warning">Complete Profile</a>
</div>
@endif

<div class="row g-3 mb-4">
    @php
    $cards = [
        ['My Students',   $stats['students'],                                                          'primary', '📚', route('teacher.students.index')],
        ['Pending Payout','$'.number_format($stats['pending_payout'], 2),                             'warning', '💸', route('teacher.earnings.index')],
        ['Total Earned',  '$'.number_format($stats['total_earned'], 2),                               'success', '💰', route('teacher.earnings.index')],
        ['My Rating',     $stats['avg_rating'] ? '⭐ '.$stats['avg_rating'].'/5' : 'No ratings yet', 'info',    '⭐', route('teacher.sessions.index')],
    ];
    @endphp
    @foreach($cards as [$label, $val, $color, $icon, $link])
    <div class="col-6 col-md-3">
        <a href="{{ $link }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm card-stat h-100">
                <div class="card-body d-flex align-items-center gap-2">
                    <div class="fs-3 flex-shrink-0">{{ $icon }}</div>
                    <div class="min-w-0">
                        <div class="fw-bold text-{{ $color }}" style="font-size:clamp(0.9rem,3vw,1.15rem);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $val }}</div>
                        <div class="text-muted" style="font-size:11px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $label }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between">
        <span>📚 Active Students</span>
        <a href="{{ route('teacher.students.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        @forelse($assignments as $a)
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
            <div>
                <div class="fw-semibold small">{{ $a->request->student->name }}</div>
                <div class="text-muted" style="font-size:11px;">{{ $a->request->subject }} - {{ $a->request->level }}</div>
            </div>
            <span class="fw-bold text-success small">${{ number_format($a->flat_rate, 2) }}</span>
        </div>
        @empty
        <p class="text-muted text-center py-4 small">No students assigned yet.</p>
        @endforelse
    </div>
</div>
@endsection
