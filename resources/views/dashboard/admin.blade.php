@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')

<div class="mb-3">
    <h4 class="fw-bold mb-0 mt-3" style="color:#1a3c6e;">Admin Dashboard</h4>
    <p class="text-muted small">Welcome back, {{ $user->name }}</p>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    @php
    $cards = [
        ['Teachers',              $stats['teachers'],                           'primary', '👩🏫'],
        ['Pending Approval',      $stats['pending_teachers'],                   'warning', '⏳'],
        ['Parents',               $stats['parents'],                            'success', '👨👩👧'],
        ['Pending Requests',      $stats['requests_pending'],                   'danger',  '📋'],
        ['Active Matches',        $stats['active_matches'],                     'info',    '🔗'],
        ['Revenue ($)',           number_format($stats['revenue'],2),           'success', '💰'],
        ['Platform Retained ($)', number_format($stats['platform_retained'],2), 'warning', '💸'],
        ['Sessions Pending',      $stats['pending_sessions'],                   'danger',  '🗓️'],
        ['Live Now',              $stats['live_sessions'],                      'danger',  '🔴'],
        ['Pending Reschedules',   $stats['pending_reschedules'],                'warning', '📅'],
    ];
    @endphp
    @foreach($cards as [$label,$val,$color,$icon])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm card-stat h-100">
            <div class="card-body d-flex align-items-center gap-2">
                <div class="fs-3 flex-shrink-0">{{ $icon }}</div>
                <div class="min-w-0">
                    <div class="fw-bold text-{{ $color }}" style="font-size:clamp(0.9rem,3vw,1.15rem);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $val }}</div>
                    <div class="text-muted" style="font-size:11px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $label }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- Revenue Chart --}}
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">💰 Revenue (Last 6 Months)</div>
            <div class="card-body"><canvas id="revenueChart" height="80"></canvas></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">📅 Completed Sessions</div>
            <div class="card-body"><canvas id="sessionsChart" height="160"></canvas></div>
        </div>
    </div>
</div>

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: @json($revenueChart->pluck('label')),
            datasets: [{ label: 'Revenue ($)', data: @json($revenueChart->pluck('amount')), backgroundColor: 'rgba(26,60,110,0.75)', borderRadius: 6 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { ticks: { callback: v => '$'+v } } } }
    });
    new Chart(document.getElementById('sessionsChart'), {
        type: 'doughnut',
        data: {
            labels: @json($sessionsChart->pluck('label')),
            datasets: [{ data: @json($sessionsChart->pluck('count')), backgroundColor: ['#1a3c6e','#2563eb','#3b82f6','#60a5fa','#93c5fd','#bfdbfe'] }]
        },
        options: { plugins: { legend: { position: 'bottom', labels: { font: { size: 10 } } } } }
    });
});
</script>

<div class="row g-4">
    {{-- Pending Requests --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>📋 Pending Tutor Requests</span>
                <a href="{{ route('admin.tutor-requests.index', ['status'=>'pending']) }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($pending_requests as $req)
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                    <div>
                        <div class="fw-semibold small">{{ $req->subject }} — {{ $req->student->name }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $req->parent->name }} · {{ $req->created_at->diffForHumans() }}</div>
                    </div>
                    <a href="{{ route('admin.tutor-requests.show', $req) }}" class="btn btn-sm btn-success">Match</a>
                </div>
                @empty
                <p class="text-muted text-center py-3 small">No pending requests.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Pending Teacher Approvals --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>⏳ Pending Teacher Approvals</span>
                <a href="{{ route('admin.users.index', ['role'=>'teacher','status'=>'pending']) }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($pending_teachers as $teacher)
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                    <div>
                        <div class="fw-semibold small">{{ $teacher->name }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $teacher->email }} · {{ $teacher->created_at->diffForHumans() }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.users.approve', $teacher) }}">
                        @csrf
                        <button class="btn btn-sm btn-success">Approve</button>
                    </form>
                </div>
                @empty
                <p class="text-muted text-center py-3 small">No pending approvals.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Pending Sessions --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>🗓️ Sessions Awaiting Approval</span>
                <a href="{{ route('admin.sessions.index', ['approval'=>'pending_approval']) }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($pending_sessions as $s)
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                    <div>
                        <div class="fw-semibold small">{{ $s->title }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $s->assignment->teacher->name }} → {{ $s->assignment->request->student->name }} · {{ $s->scheduled_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <a href="{{ route('admin.sessions.show', $s) }}" class="btn btn-sm btn-warning text-dark">Review</a>
                </div>
                @empty
                <p class="text-muted text-center py-3 small">No sessions pending approval.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Pending Reschedule Requests --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>📅 Pending Reschedule Requests</span>
                <a href="{{ route('admin.sessions.index') }}" class="btn btn-sm btn-outline-primary">View Sessions</a>
            </div>
            <div class="card-body p-0">
                @forelse($pending_reschedules as $r)
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                    <div>
                        <div class="fw-semibold small">{{ $r->session->title }}</div>
                        <div class="text-muted" style="font-size:11px;">
                            By {{ $r->requestedBy->name }} · New time: {{ $r->proposed_at->format('d M Y, h:i A') }}
                        </div>
                    </div>
                    <a href="{{ route('admin.sessions.show', $r->session) }}" class="btn btn-sm btn-warning text-dark">Review</a>
                </div>
                @empty
                <p class="text-muted text-center py-3 small">No pending reschedule requests.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>💰 Recent Payments</span>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($recent_payments as $p)
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                    <div>
                        <div class="fw-semibold small">{{ $p->parent->name }} — {{ $p->assignment->request->subject }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $p->paid_at?->format('d M Y H:i') }}</div>
                    </div>
                    <span class="fw-bold text-success">${{ number_format($p->amount,2) }}</span>
                </div>
                @empty
                <p class="text-muted text-center py-3 small">No payments yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
