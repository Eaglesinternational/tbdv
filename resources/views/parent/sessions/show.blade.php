@extends('layouts.app')
@section('title', $session->title)
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">{{ $session->title }}</h4>
        <div class="text-muted small">{{ $session->assignment->request->subject }} &bull; {{ $session->assignment->teacher->name }}</div>
    </div>
    <a href="{{ route('parent.sessions.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>

<div class="row g-4">
    <div class="col-md-4">

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Session Info</div>
            <div class="card-body">
                <p><strong>Student:</strong> {{ $session->assignment->request->student->name }}</p>
                <p><strong>Teacher:</strong> {{ $session->assignment->teacher->name }}
                    @if($session->assignment->teacher?->teacherProfile?->teacher_code)
                        &bull; Code: <code>{{ $session->assignment->teacher->teacherProfile->teacher_code }}</code>
                    @endif
                </p>
                <p><strong>Date:</strong> {{ $session->scheduled_at->format('D, d M Y') }}</p>
                <p><strong>Time:</strong> {{ $session->scheduled_at->format('h:i A') }}</p>
                <p><strong>Duration:</strong> {{ $session->duration_minutes }} min</p>
                <p>
                    <strong>Status:</strong>
                    <span class="badge {{ match($session->status) { 'live'=>'bg-danger','completed'=>'bg-success',default=>'bg-warning text-dark' } }}">
                        {{ ucfirst($session->status) }}
                    </span>
                </p>
                <p class="mb-0">
                    <strong>Approval:</strong>
                    <span class="badge {{ match($session->approval_status) { 'approved'=>'bg-success','rejected'=>'bg-danger',default=>'bg-warning text-dark' } }}">
                        {{ ucfirst(str_replace('_',' ',$session->approval_status)) }}
                    </span>
                </p>
            </div>
        </div>

        @if($session->isLive())
        <div class="card border-0 shadow-sm mb-3 border-danger">
            <div class="card-header bg-danger text-white fw-bold">🔴 Class is Live</div>
            <div class="card-body text-center">
                <div class="fs-2 fw-bold text-danger mb-1" id="parentTimer">--:--</div>
                <div class="text-muted small mb-3">Elapsed time</div>
                @if($session->type === 'in_app')
                <a href="{{ route('sessions.room', $session->webrtc_room_id) }}" class="btn btn-danger w-100">🎥 Join Class</a>
                @elseif($session->meeting_link)
                <a href="{{ $session->meeting_link }}" target="_blank" class="btn btn-danger w-100">🔗 Join via Link</a>
                @endif
            </div>
        </div>
        @endif

        @if(in_array($session->status, ['scheduled','live']))
        @php $pending = $session->rescheduleRequests->where('status','pending')->first(); @endphp
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">📅 Reschedule</div>
            <div class="card-body">
                @if($pending && $pending->requested_by !== auth()->id())
                <div class="alert alert-warning p-2 small mb-2">
                    <strong>{{ $pending->requestedBy->name }}</strong> proposed: <strong>{{ $pending->proposed_at->format('D, d M Y \a\t h:i A') }}</strong><br>
                    @if($pending->reason)<em>"{{ $pending->reason }}"</em>@endif
                </div>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('sessions.reschedule.approve', $pending) }}">@csrf<button class="btn btn-sm btn-success">✅ Approve</button></form>
                    <form method="POST" action="{{ route('sessions.reschedule.reject', $pending) }}">@csrf<button class="btn btn-sm btn-danger">❌ Reject</button></form>
                </div>
                @elseif($pending)
                <p class="small text-muted mb-0">⏳ Your reschedule request is pending response.</p>
                @else
                <button class="btn btn-outline-warning btn-sm w-100" data-bs-toggle="collapse" data-bs-target="#parentRescheduleForm">Propose New Time</button>
                <div class="collapse mt-2" id="parentRescheduleForm">
                    <form method="POST" action="{{ route('sessions.reschedule.propose', $session) }}">@csrf
                        <input type="datetime-local" name="proposed_at" class="form-control form-control-sm mb-2" required>
                        <input type="text" name="reason" class="form-control form-control-sm mb-2" placeholder="Reason (optional)">
                        <button class="btn btn-sm btn-warning w-100">Send Request</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @endif

        @if($session->recording_url)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">🎬 Recording</div>
            <div class="card-body">
                <a href="{{ $session->recording_url }}" target="_blank" class="btn btn-outline-primary w-100">▶ Watch Recording</a>
            </div>
        </div>
        @endif

        @if($session->notes)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">📝 Teacher Notes</div>
            <div class="card-body small">{{ $session->notes }}</div>
        </div>
        @endif
    </div>

    <div class="col-md-8">

        {{-- Attendance --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span>👥 Attendance</span>
                @if($session->isLive())
                <span class="badge bg-danger">Live</span>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr><th>Name</th><th>Joined</th><th>Left</th><th>Duration</th></tr>
                    </thead>
                    <tbody id="parentAttendanceBody">
                    @forelse($session->attendance as $att)
                    <tr>
                        <td class="fw-semibold">{{ $att->user->name }}</td>
                        <td>{{ $att->joined_at?->format('h:i A') ?? '—' }}</td>
                        <td>{!! $att->left_at ? $att->left_at->format('h:i A') : '<span class="badge bg-success">Active</span>' !!}</td>
                        <td>
                            @if($att->joined_at && $att->left_at)
                                {{ $att->joined_at->diffInMinutes($att->left_at) }} min
                            @elseif($att->joined_at)
                                <span class="text-success small">In session</span>
                            @else —
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">No attendance recorded yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Materials --}}
        @if($session->materials->count())
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">📁 Session Materials</div>
            <div class="card-body p-0">
                @foreach($session->materials as $mat)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom small">
                    <span>{{ match($mat->type) { 'document'=>'📄','video'=>'🎬','image'=>'🖼️','assignment'=>'📝',default=>'🔗' } }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $mat->title }}</div>
                        <div class="text-muted">{{ ucfirst($mat->type) }}</div>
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

        {{-- Assignment submissions --}}
        @php $assignmentMaterials = $session->assignment->materials->where('type', 'assignment'); @endphp
        @if($assignmentMaterials->isNotEmpty())
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">📋 Assignment Submissions</div>
            <div class="card-body p-0">
                @foreach($assignmentMaterials as $material)
                @php $submission = $material->submissions->first(); @endphp
                <div class="px-3 py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold small">📝 {{ $material->title }}</span>
                        @if($submission)
                        <span class="badge {{ match($submission->status) { 'reviewed' => 'bg-success', 'submitted' => 'bg-primary', default => 'bg-secondary' } }}">
                            {{ ucfirst($submission->status) }}
                        </span>
                        @else
                        <span class="badge bg-warning text-dark">Not Submitted</span>
                        @endif
                    </div>
                    @if($submission)
                        @if($submission->score !== null)
                        <div class="small mt-1">Score: <strong>{{ number_format($submission->score, 1) }}%</strong></div>
                        @endif
                        @if($submission->feedback)
                        <div class="small text-muted mt-1">Feedback: {{ $submission->feedback }}</div>
                        @endif
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Quiz results --}}
        @if($session->assignment->quizzes->isNotEmpty())
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">📊 Quiz Results</div>
            <div class="card-body p-0">
                @foreach($session->assignment->quizzes as $quiz)
                @php $attempt = $quiz->attempts->first(); @endphp
                <div class="px-3 py-3 border-bottom d-flex justify-content-between align-items-center">
                    <span class="small fw-semibold">{{ $quiz->title }}</span>
                    @if($attempt)
                    <span class="badge {{ $attempt->score >= 70 ? 'bg-success' : ($attempt->score >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                        {{ number_format($attempt->score, 1) }}%
                    </span>
                    @else
                    <span class="badge bg-secondary">Not Attempted</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Rating --}}
        @if($session->status === 'completed')
        @php $existingRating = $session->ratings->where('parent_id', auth()->id())->first(); @endphp
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">⭐ Rate This Session</div>
            <div class="card-body">
                @if($existingRating)
                <div class="mb-2">
                    <span class="fs-4">
                        @for($i=1;$i<=5;$i++)
                            {{ $i <= $existingRating->rating ? '⭐' : '☆' }}
                        @endfor
                    </span>
                    <span class="text-muted small ms-2">Your rating: {{ $existingRating->rating }}/5</span>
                </div>
                @if($existingRating->comment)
                <p class="text-muted small fst-italic mb-2">"{{ $existingRating->comment }}"</p>
                @endif
                <p class="text-muted small mb-0">You can update your rating below.</p>
                @endif
                <form method="POST" action="{{ route('parent.sessions.rate', $session) }}" class="mt-2">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label fw-semibold small">Rating</label>
                        <div class="d-flex gap-2">
                            @for($i=1;$i<=5;$i++)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="rating" value="{{ $i }}"
                                    id="star{{ $i }}" {{ ($existingRating?->rating ?? 0) == $i ? 'checked' : '' }} required>
                                <label class="form-check-label" for="star{{ $i }}">{{ $i }}⭐</label>
                            </div>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-2">
                        <textarea name="comment" class="form-control form-control-sm" rows="2"
                            placeholder="Optional comment...">{{ $existingRating?->comment }}</textarea>
                    </div>
                    <button class="btn btn-primary btn-sm" style="background:#1a3c6e;border-color:#1a3c6e;">Submit Rating</button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>

@if($session->isLive())
<script>
const startedAt = {{ $session->started_at ? $session->started_at->timestamp : 'null' }};
const statusUrl = '{{ route('parent.sessions.live-status', $session) }}';

const timerEl = document.getElementById('parentTimer');
if (startedAt && timerEl) {
    setInterval(() => {
        const elapsed = Math.floor(Date.now() / 1000) - startedAt;
        const m = String(Math.floor(elapsed / 60)).padStart(2, '0');
        const s = String(elapsed % 60).padStart(2, '0');
        timerEl.textContent = m + ':' + s;
    }, 1000);
}

const pollAttendance = async () => {
    try {
        const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
        if (!res.ok) return;
        const data = await res.json();
        const tbody = document.getElementById('parentAttendanceBody');
        if (!tbody || !data.attendance) return;
        tbody.innerHTML = data.attendance.map(a => `
            <tr>
                <td class="fw-semibold">${a.name}</td>
                <td>${a.joined_at ?? '—'}</td>
                <td>${a.left_at ?? '<span class="badge bg-success">Active</span>'}</td>
                <td>${a.active ? '<span class="text-success small">In session</span>' : '—'}</td>
            </tr>`).join('') || '<tr><td colspan="4" class="text-center text-muted py-3">No attendance yet.</td></tr>';
    } catch(e) {}
};
pollAttendance();
setInterval(pollAttendance, 10000);
</script>
@endif
@endsection
