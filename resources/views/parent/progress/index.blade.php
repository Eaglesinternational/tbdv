@extends('layouts.app')
@section('title', 'Student Progress')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">📊 Student Progress</h4>
    <a href="{{ route('parent.progress.pdf') }}" class="btn btn-sm btn-outline-primary mt-4">📄 Download PDF Report</a>
</div>

@if($assignments->isNotEmpty())
@php
    $allAttempts = $assignments->flatMap(fn($a) => $a->quizzes->flatMap(fn($q) => $q->attempts->map(fn($at) => [
        'label' => $q->title,
        'score' => (float) $at->score,
        'date'  => $at->submitted_at?->format('d M'),
    ])));
@endphp
@if($allAttempts->isNotEmpty())
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">📈 Quiz Score Trend</div>
    <div class="card-body">
        <canvas id="quizChart" height="80"></canvas>
    </div>
</div>
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('quizChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($allAttempts->pluck('date')),
            datasets: [{
                label: 'Quiz Score (%)',
                data: @json($allAttempts->pluck('score')),
                borderColor: '#1a3c6e',
                backgroundColor: 'rgba(26,60,110,0.08)',
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#1a3c6e',
                pointRadius: 5,
            }]
        },
        options: {
            scales: {
                y: { min: 0, max: 100, ticks: { callback: v => v + '%' } }
            },
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endif
@endif

@forelse($assignments as $assignment)
@php
    $student   = $assignment->request->student;
    $sessions  = $assignment->sessions;
    $quizzes   = $assignment->quizzes;
    $materials = $assignment->materials->where('type', 'assignment');
    $totalQuizzes = $quizzes->count();
    $attemptedQuizzes = $quizzes->filter(fn($q) => $q->attempts->isNotEmpty())->count();
    $avgScore = $quizzes->flatMap->attempts->avg('score');
    $totalAssignments = $materials->count();
    $submittedAssignments = $materials->filter(fn($m) => $m->submissions->isNotEmpty())->count();
@endphp
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <span class="fw-bold">{{ $student->name }}</span>
            <span class="text-muted small ms-2">{{ $assignment->request->subject }} · {{ $assignment->request->level }}</span>
        </div>
        <span class="badge bg-{{ $assignment->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($assignment->status) }}</span>
    </div>
    <div class="card-body">

        {{-- Summary stats --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="border rounded p-3 text-center">
                    <div class="fs-4 fw-bold text-success">{{ $sessions->count() }}</div>
                    <div class="small text-muted">Sessions Completed</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="border rounded p-3 text-center">
                    <div class="fs-4 fw-bold text-primary">{{ $attemptedQuizzes }}/{{ $totalQuizzes }}</div>
                    <div class="small text-muted">Quizzes Attempted</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="border rounded p-3 text-center">
                    <div class="fs-4 fw-bold text-warning">{{ $avgScore ? number_format($avgScore, 1) . '%' : '—' }}</div>
                    <div class="small text-muted">Avg Quiz Score</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="border rounded p-3 text-center">
                    <div class="fs-4 fw-bold text-info">{{ $submittedAssignments }}/{{ $totalAssignments }}</div>
                    <div class="small text-muted">Assignments Submitted</div>
                </div>
            </div>
        </div>

        {{-- Quiz results --}}
        @if($quizzes->isNotEmpty())
        <h6 class="fw-bold mb-2">📝 Quiz Results</h6>
        <div class="table-responsive mb-4">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr><th>Quiz</th><th>Score</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                @foreach($quizzes as $quiz)
                @php $attempt = $quiz->attempts->first(); @endphp
                <tr>
                    <td>{{ $quiz->title }}</td>
                    <td>
                        @if($attempt)
                            <span class="fw-bold {{ $attempt->score >= 70 ? 'text-success' : ($attempt->score >= 50 ? 'text-warning' : 'text-danger') }}">
                                {{ number_format($attempt->score, 1) }}%
                            </span>
                        @else —
                        @endif
                    </td>
                    <td>
                        @if($attempt)
                            <span class="badge {{ $attempt->score >= 70 ? 'bg-success' : ($attempt->score >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ $attempt->score >= 70 ? 'Pass' : ($attempt->score >= 50 ? 'Average' : 'Needs Work') }}
                            </span>
                        @else
                            <span class="badge bg-secondary">Not Attempted</span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $attempt?->submitted_at?->format('d M Y') ?? '—' }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Assignment submissions --}}
        @if($materials->isNotEmpty())
        <h6 class="fw-bold mb-2">📋 Assignment Submissions</h6>
        <div class="table-responsive mb-4">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr><th>Assignment</th><th>Status</th><th>Score</th><th>Feedback</th></tr>
                </thead>
                <tbody>
                @foreach($materials as $material)
                @php $submission = $material->submissions->first(); @endphp
                <tr>
                    <td>{{ $material->title }}</td>
                    <td>
                        @if($submission)
                            <span class="badge {{ match($submission->status) {
                                'reviewed' => 'bg-success',
                                'submitted' => 'bg-primary',
                                default => 'bg-secondary'
                            } }}">{{ ucfirst($submission->status) }}</span>
                        @else
                            <span class="badge bg-warning text-dark">Not Submitted</span>
                        @endif
                    </td>
                    <td>{{ $submission?->score ? number_format($submission->score, 1) . '%' : '—' }}</td>
                    <td class="text-muted small">{{ $submission?->feedback ?? '—' }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Recent sessions --}}
        @if($sessions->isNotEmpty())
        <h6 class="fw-bold mb-2">🗓️ Completed Sessions</h6>
        <div class="d-flex flex-column gap-2">
            @foreach($sessions->take(5) as $session)
            <div class="d-flex justify-content-between align-items-center border rounded px-3 py-2 bg-light">
                <div>
                    <span class="fw-semibold small">{{ $session->title }}</span>
                    <span class="text-muted small ms-2">{{ $session->scheduled_at->format('d M Y') }}</span>
                </div>
                <span class="badge bg-success">Completed</span>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</div>
@empty
<div class="text-center text-muted py-5">
    <div class="fs-1">📊</div>
    <p class="mt-2">No active assignments yet. <a href="{{ route('parent.tutor-requests.index') }}">Request a tutor</a> to get started.</p>
</div>
@endforelse
@endsection
