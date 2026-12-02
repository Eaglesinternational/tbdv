@extends('layouts.app')
@section('title', 'Monitor Session')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 mt-3" style="color:#1a3c6e;">{{ $session->title }}</h4>
        <div class="text-muted small">Session #{{ $session->id }} &bull; {{ $session->assignment->request->subject }}</div>
    </div>
    <div class="d-flex gap-2">
        @if($session->status === 'completed')
        <a href="{{ route('admin.sessions.report', $session) }}" class="btn btn-outline-primary btn-sm">⬇️ Download Report</a>
        @endif
        @if(in_array($session->status, ['scheduled']))
        <form method="POST" action="{{ route('admin.sessions.cancel', $session) }}"
              onsubmit="return confirm('Cancel this session?')">
            @csrf
            <button class="btn btn-outline-danger btn-sm">🚫 Cancel Session</button>
        </form>
        @endif
        <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>
</div>

<div class="row g-4">
    {{-- Left column --}}
    <div class="col-lg-4">

        {{-- Session details --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Session Details</div>
            <div class="card-body">
                <p><strong>Teacher:</strong> {{ $session->assignment->teacher->name }}</p>
                <p><strong>Student:</strong> {{ $session->assignment->request->student->name }}</p>
                <p><strong>Parent:</strong> {{ $session->assignment->request->parent->name }}</p>
                <p><strong>Scheduled:</strong> {{ $session->scheduled_at->format('D, d M Y, h:i A') }}</p>
                <p><strong>Duration:</strong> {{ $session->duration_minutes }} min</p>
                <p><strong>Type:</strong> {{ str_replace('_',' ', ucfirst($session->type)) }}</p>
                <p>
                    <strong>Status:</strong>
                    <span class="badge {{ match($session->status) { 'live' => 'bg-danger', 'completed' => 'bg-success', default => 'bg-warning text-dark' } }}">
                        {{ ucfirst($session->status) }}
                    </span>
                </p>
                <p class="mb-0">
                    <strong>Approval:</strong>
                    <span class="badge {{ match($session->approval_status) { 'approved' => 'bg-success', 'rejected' => 'bg-danger', default => 'bg-warning text-dark' } }}">
                        {{ ucfirst(str_replace('_',' ', $session->approval_status)) }}
                    </span>
                    @if($session->approvedBy)
                    <span class="text-muted small ms-1">by {{ $session->approvedBy->name }}</span>
                    @endif
                </p>
                @if($session->rejection_reason)
                <div class="alert alert-danger mt-2 mb-0 small">Reason: {{ $session->rejection_reason }}</div>
                @endif
            </div>
        </div>

        {{-- Approve / Reject --}}
        @if($session->isPendingApproval() && !in_array($session->status, ['completed', 'live', 'cancelled']))
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">⏳ Approval Required</div>
            <div class="card-body d-flex flex-column gap-2">
                <form method="POST" action="{{ route('admin.sessions.approve', $session) }}">
                    @csrf
                    <button class="btn btn-success w-100">✅ Approve Session</button>
                </form>
                <form method="POST" action="{{ route('admin.sessions.reject', $session) }}">
                    @csrf
                    <div class="mb-2">
                        <textarea name="reason" class="form-control form-control-sm" rows="2"
                                  placeholder="Reason for rejection (required)" required></textarea>
                    </div>
                    <button class="btn btn-outline-danger w-100">❌ Reject Session</button>
                </form>
            </div>
        </div>
        @endif

        {{-- Live monitor --}}
        @if($session->isLive())
        <div class="card border-0 shadow-sm mb-3 border-danger">
            <div class="card-header bg-danger text-white fw-bold">🔴 Live Now</div>
            <div class="card-body text-center">
                <div class="fs-2 fw-bold text-danger" id="adminTimer">--:--</div>
                <div class="text-muted small mb-3">Elapsed time</div>
                @if($session->type === 'in_app')
                <a href="{{ route('sessions.room', $session->webrtc_room_id) }}" class="btn btn-danger w-100">Join as Observer</a>
                @elseif($session->meeting_link)
                <a href="{{ $session->meeting_link }}" target="_blank" class="btn btn-danger w-100">Open Live Class</a>
                @endif
            </div>
        </div>
        @endif

        {{-- Recording --}}
        @if($session->recording_url)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">🎬 Recording</div>
            <div class="card-body">
                <a href="{{ $session->recording_url }}" target="_blank" class="btn btn-outline-primary w-100">▶ Watch Recording</a>
            </div>
        </div>
        @endif

        {{-- Notes --}}
        @if($session->notes)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">📝 Session Notes</div>
            <div class="card-body small">{{ $session->notes }}</div>
        </div>
        @endif

        {{-- Ratings --}}
        @if($session->ratings->count())
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">⭐ Parent Ratings</div>
            <div class="card-body p-0">
                @foreach($session->ratings as $r)
                <div class="px-3 py-2 border-bottom small">
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">{{ $r->parent->name }}</span>
                        <span>
                            @for($i=1;$i<=5;$i++){{ $i <= $r->rating ? '⭐' : '☆' }}@endfor
                        </span>
                    </div>
                    @if($r->comment)<p class="text-muted mb-0 mt-1 fst-italic">"{{ $r->comment }}"</p>@endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Right column --}}
    <div class="col-lg-8">

        {{-- Live attendance (auto-refresh when live) --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span>👥 Attendance Log</span>
                @if($session->isLive())
                <span class="badge bg-danger" id="liveAttBadge">Live</span>
                @endif
            </div>
            <div class="table-responsive" id="attendanceTable">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr><th>Name</th><th>Role</th><th>Joined</th><th>Left</th><th>Duration</th></tr>
                    </thead>
                    <tbody id="attendanceBody">
                    @forelse($session->attendance as $att)
                    @php
                        $end = $att->left_at ?? ($session->status === 'completed' ? $session->updated_at : null);
                        $duration = ($att->joined_at && $end) ? (int) $att->joined_at->diffInMinutes($end) : null;
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $att->user->name }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($att->user->role) }}</span></td>
                        <td>{{ $att->joined_at?->format('h:i A') ?? '—' }}</td>
                        <td>
                            @if($att->left_at)
                                {{ $att->left_at->format('h:i A') }}
                            @elseif($session->status === 'live')
                                <span class="badge bg-success">Active</span>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($duration !== null)
                                {{ $duration }} min
                            @elseif($session->status === 'live' && $att->joined_at)
                                <span class="text-success small">In session</span>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No attendance recorded yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Session log / timeline --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">📋 Session Log</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="min-width:130px;">{{ $session->created_at->format('d M Y, h:i A') }}</span>
                        <span>📅 Session scheduled by <strong>{{ $session->assignment->teacher->name }}</strong></span>
                    </li>
                    @if($session->approval_status === 'approved' && $session->approvedBy)
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="min-width:130px;">—</span>
                        <span>✅ Approved by <strong>{{ $session->approvedBy->name }}</strong></span>
                    </li>
                    @elseif($session->approval_status === 'rejected')
                    <li class="list-group-item d-flex gap-3 text-danger">
                        <span class="text-muted" style="min-width:130px;">—</span>
                        <span>❌ Rejected — {{ $session->rejection_reason }}</span>
                    </li>
                    @endif
                    @if($session->started_at)
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="min-width:130px;">{{ $session->started_at->format('d M Y, h:i A') }}</span>
                        <span>🔴 Class started by <strong>{{ $session->assignment->teacher->name }}</strong></span>
                    </li>
                    @endif
                    @foreach($session->attendance as $att)
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="min-width:130px;">{{ $att->joined_at?->format('d M Y, h:i A') ?? '—' }}</span>
                        <span>👤 <strong>{{ $att->user->name }}</strong> joined</span>
                    </li>
                    @if($att->left_at)
                    @php $mins = (int) $att->joined_at->diffInMinutes($att->left_at); @endphp
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="min-width:130px;">{{ $att->left_at->format('d M Y, h:i A') }}</span>
                        <span>🚪 <strong>{{ $att->user->name }}</strong> left ({{ $mins }} min)</span>
                    </li>
                    @endif
                    @endforeach
                    @if($session->status === 'completed')
                    <li class="list-group-item d-flex gap-3">
                        <span class="text-muted" style="min-width:130px;">{{ $session->updated_at->format('d M Y, h:i A') }}</span>
                        <span>✅ Session marked complete</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- Materials --}}
        @if($session->materials->count())
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">📁 Materials</div>
            <div class="card-body p-0">
                @foreach($session->materials as $mat)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom small">
                    <span>{{ match($mat->type) { 'document'=>'📄','video'=>'🎬','image'=>'🖼️','assignment'=>'📝',default=>'🔗' } }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $mat->title }}</div>
                        <div class="text-muted">{{ ucfirst($mat->type) }} · {{ $mat->created_at->diffForHumans() }}</div>
                    </div>
                    @if($mat->file_path)
                    <a href="{{ str_starts_with($mat->file_path,'http') ? $mat->file_path : Storage::url($mat->file_path) }}"
                       target="_blank" class="btn btn-sm btn-outline-secondary">Open</a>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@if($session->isLive())
<script>
const startedAt = {{ $session->started_at ? $session->started_at->timestamp : 'null' }};
const statusUrl = '{{ route('admin.sessions.live-status', $session) }}';

// Timer
const timerEl = document.getElementById('adminTimer');
if (startedAt && timerEl) {
    setInterval(() => {
        const elapsed = Math.floor(Date.now() / 1000) - startedAt;
        const m = String(Math.floor(elapsed / 60)).padStart(2, '0');
        const s = String(elapsed % 60).padStart(2, '0');
        timerEl.textContent = m + ':' + s;
    }, 1000);
}

// Poll attendance every 10s
const pollAttendance = async () => {
    try {
        const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
        if (!res.ok) return;
        const data = await res.json();
        const tbody = document.getElementById('attendanceBody');
        if (!tbody || !data.attendance) return;
        tbody.innerHTML = data.attendance.map(a => `
            <tr>
                <td class="fw-semibold">${a.name}</td>
                <td><span class="badge bg-secondary">—</span></td>
                <td>${a.joined_at ?? '—'}</td>
                <td>${a.left_at ?? '<span class="badge bg-success">Active</span>'}</td>
                <td>${a.active ? '<span class="text-success small">In session</span>' : '—'}</td>
            </tr>`).join('') || '<tr><td colspan="5" class="text-center text-muted py-3">No attendance yet.</td></tr>';
    } catch(e) {}
};
pollAttendance();
setInterval(pollAttendance, 10000);
</script>
@endif
@endsection
