@extends('layouts.app')
@section('title', 'Parent Dashboard')
@section('content')

<div class="mb-3">
    <h4 class="fw-bold mb-0 mt-3" style="color:#1a3c6e;">Parent Dashboard</h4>
    <p class="text-muted small">Welcome, {{ $user->name }}</p>
</div>

<div class="row g-3 mb-4">
    @php
    $cards = [
        ['My Children', $stats['children'], 'primary', '🎒', route('parent.children.index')],
        ['Active Tutors', $stats['active_requests'], 'success', '👩‍🏫', route('parent.tutor-requests.index')],
        ['Pending Requests', $stats['pending_requests'], 'warning', '📋', route('parent.tutor-requests.index')],
        ['Total Paid ($)', number_format($stats['total_paid'], 2), 'info', '💳', route('parent.payments.index')],
        ['AI Assistant', 'Ask now', 'dark', '🤖', route('ai.index')],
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
        <span>📋 My Tutor Requests</span>
        <a href="{{ route('parent.tutor-requests.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        @forelse($requests as $req)
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
            <div>
                <div class="fw-semibold small">{{ $req->subject }} - {{ $req->student->name }}</div>
                @if($req->assignment)
                <div class="text-muted" style="font-size:11px;">Teacher: {{ $req->assignment->teacher->name }}</div>
                @else
                <div class="text-muted" style="font-size:11px;">Awaiting teacher assignment</div>
                @endif
            </div>
            <span class="badge {{ match($req->status) {
                'pending' => 'bg-warning text-dark',
                'matched' => 'bg-primary',
                'active' => 'bg-success',
                default => 'bg-secondary'
            } }}">{{ ucfirst($req->status) }}</span>
        </div>
        @empty
        <div class="text-center text-muted py-4">
            <p class="mb-2 small">No requests yet.</p>
            <a href="{{ route('parent.tutor-requests.index') }}" class="btn btn-sm btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Submit First Request</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
