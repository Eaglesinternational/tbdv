@extends('layouts.app')
@section('title', 'My Learning')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1a3c6e;">My Learning</h4>
        <p class="text-muted mb-0">Welcome, {{ $student->name }}. Your classes and work are shown here.</p>
    </div>
    <span class="small text-muted" id="refreshStatus">Checking for live classes…</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Classes attended</div><div class="fs-3 fw-bold">{{ $attendance->count() }}</div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Assignments submitted</div><div class="fs-3 fw-bold">{{ $materials->pluck('submissions')->flatten()->count() }}</div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Quiz average</div><div class="fs-3 fw-bold">{{ $quizzes->pluck('attempts')->flatten()->avg('score') !== null ? number_format($quizzes->pluck('attempts')->flatten()->avg('score'), 0).'%' : '—' }}</div></div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">My Classes</div>
            <div class="card-body p-0">
                @forelse($sessions as $session)
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center gap-3">
                    <div><div class="fw-semibold">{{ $session->title }}</div><div class="small text-muted">{{ $session->assignment->request->subject }} · {{ $session->scheduled_at->format('D, d M · h:i A') }} · {{ $session->assignment->teacher->name }}</div></div>
                    @if($session->isLive() && $session->type === 'in_app')
                    <a class="btn btn-sm btn-danger" href="{{ route('sessions.room', $session->webrtc_room_id) }}">Join live class</a>
                    @elseif($session->meeting_link)
                    <a class="btn btn-sm btn-outline-primary" href="{{ $session->meeting_link }}" target="_blank" rel="noopener">Join classroom</a>
                    @else
                    <span class="badge {{ $session->status === 'completed' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($session->status) }}</span>
                    @endif
                </div>
                @empty <p class="text-muted text-center py-4 mb-0">No classes have been scheduled yet.</p> @endforelse
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Assignments &amp; Learning Materials</div>
            <div class="card-body">
                @forelse($materials as $material)
                @php $submission = $material->submissions->first(); @endphp
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between gap-3"><div><div class="fw-semibold">{{ $material->title }}</div><div class="small text-muted">{{ ucfirst($material->type) }} · {{ $material->assignment->request->subject }}</div></div>
                    @if($material->file_path)<a class="btn btn-sm btn-outline-secondary" target="_blank" href="{{ str_starts_with($material->file_path, 'http') ? $material->file_path : Storage::url($material->file_path) }}">Open</a>@endif</div>
                    @if($material->type === 'assignment')
                        @if($submission)
                        <div class="alert {{ $submission->reviewed_at ? 'alert-success' : 'alert-info' }} py-2 small mt-3 mb-0">Submitted. @if($submission->score !== null) Score: {{ $submission->score }}. @endif {{ $submission->feedback ?? 'Awaiting teacher feedback.' }}</div>
                        @else
                        <form class="mt-3" method="POST" enctype="multipart/form-data" action="{{ route('student.assignments.submit', $material) }}">@csrf
                            <textarea name="body" class="form-control form-control-sm mb-2" rows="3" placeholder="Write your answer here..."></textarea>
                            <input type="file" name="file" class="form-control form-control-sm mb-2">
                            <button class="btn btn-sm btn-primary">Submit assignment</button>
                        </form>
                        @endif
                    @endif
                </div>
                @empty <p class="text-muted text-center py-3 mb-0">No learning materials have been shared yet.</p> @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">📋 Quizzes</div>
            <div class="card-body">
                @forelse($quizzes as $quiz)
                @php $attempt = $quiz->attempts->first(); @endphp
                <div class="border rounded p-3 mb-3">
                    <div class="fw-semibold mb-1">{{ $quiz->title }}</div>
                    @if($quiz->instructions)<p class="small text-muted mb-2">{{ $quiz->instructions }}</p>@endif
                    @if($attempt)
                        <div class="alert alert-success py-2 small mb-0">✅ Completed &mdash; Score: <strong>{{ $attempt->score }}%</strong></div>
                    @else
                        <form method="POST" action="{{ route('student.quizzes.submit', $quiz) }}">@csrf
                            @foreach($quiz->questions as $index => $question)
                            <div class="mb-3">
                                <div class="small fw-semibold mb-2">{{ $index + 1 }}. {{ $question['question'] }}</div>
                                @foreach($question['options'] as $optIdx => $option)
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="radio" name="answers[{{ $index }}]" value="{{ $optIdx }}" id="q{{ $quiz->id }}_{{ $index }}_{{ $optIdx }}" required>
                                    <label class="form-check-label small" for="q{{ $quiz->id }}_{{ $index }}_{{ $optIdx }}">
                                        <span class="fw-bold">{{ ['A','B','C','D'][$optIdx] }}.</span> {{ $option }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                            <button class="btn btn-sm btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Submit Quiz</button>
                        </form>
                    @endif
                </div>
                @empty
                <p class="text-muted text-center py-3 mb-0">No quizzes yet.</p>
                @endforelse
            </div>
        </div>
        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold">My Attendance</div><div class="card-body p-0">
            @forelse($attendance as $record)<div class="px-3 py-2 border-bottom small"><div class="fw-semibold">{{ $record->session->title }}</div><div class="text-muted">{{ $record->joined_at?->format('d M Y, h:i A') }} @if($record->left_at) · Left {{ $record->left_at->format('h:i A') }} @endif</div></div>@empty <p class="text-muted text-center py-3 mb-0">No attendance recorded yet.</p> @endforelse
        </div></div>
    </div>
</div>

<script>
    // A live session can be started by the teacher at any time. Refreshing keeps
    // the student's Join button current without requiring them to log out/in.
    setTimeout(() => window.location.reload(), 30000);
    setInterval(() => {
        const status = document.getElementById('refreshStatus');
        if (status) status.textContent = 'Refreshing class status…';
    }, 28000);
</script>
@endsection
