<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; margin: 0; padding: 20px; }
    h1 { color: #1a3c6e; font-size: 20px; margin-bottom: 4px; }
    .subtitle { color: #666; font-size: 11px; margin-bottom: 24px; }
    .section { margin-bottom: 28px; }
    .section-title { background: #1a3c6e; color: #fff; padding: 6px 10px; font-size: 13px; font-weight: bold; margin-bottom: 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 0; }
    th { background: #f0f4ff; text-align: left; padding: 6px 8px; font-size: 11px; border-bottom: 1px solid #ccc; }
    td { padding: 6px 8px; font-size: 11px; border-bottom: 1px solid #eee; }
    .badge-pass { background: #d1fae5; color: #065f46; padding: 2px 6px; border-radius: 4px; }
    .badge-avg  { background: #fef3c7; color: #92400e; padding: 2px 6px; border-radius: 4px; }
    .badge-fail { background: #fee2e2; color: #991b1b; padding: 2px 6px; border-radius: 4px; }
    .badge-sub  { background: #dbeafe; color: #1e40af; padding: 2px 6px; border-radius: 4px; }
    .stat-row { display: flex; gap: 12px; margin-bottom: 12px; }
    .stat-box { border: 1px solid #ddd; border-radius: 6px; padding: 8px 14px; text-align: center; flex: 1; }
    .stat-val { font-size: 18px; font-weight: bold; color: #1a3c6e; }
    .stat-lbl { font-size: 10px; color: #666; }
    .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    .student-header { font-size: 15px; font-weight: bold; color: #1a3c6e; margin-bottom: 2px; }
    .student-sub { font-size: 11px; color: #666; margin-bottom: 12px; }
</style>
</head>
<body>

<h1>📊 Student Progress Report</h1>
<div class="subtitle">Generated on {{ now()->format('D, d M Y \a\t h:i A') }} &bull; Tonybede Destiny Builders Venture</div>

@forelse($assignments as $assignment)
@php
    $student   = $assignment->request->student;
    $sessions  = $assignment->sessions;
    $quizzes   = $assignment->quizzes;
    $materials = $assignment->materials->where('type', 'assignment');
    $avgScore  = $quizzes->flatMap->attempts->avg('score');
    $submitted = $materials->filter(fn($m) => $m->submissions->isNotEmpty())->count();
@endphp

<div class="section">
    <div class="student-header">{{ $student->name }}</div>
    <div class="student-sub">{{ $assignment->request->subject }} &bull; {{ $assignment->request->level }} &bull; Status: {{ ucfirst($assignment->status) }}</div>

    {{-- Stats --}}
    <table style="margin-bottom:14px;">
        <tr>
            <td style="width:25%;text-align:center;border:1px solid #ddd;border-radius:4px;padding:8px;">
                <div style="font-size:18px;font-weight:bold;color:#1a3c6e;">{{ $sessions->count() }}</div>
                <div style="font-size:10px;color:#666;">Sessions Completed</div>
            </td>
            <td style="width:25%;text-align:center;border:1px solid #ddd;padding:8px;">
                <div style="font-size:18px;font-weight:bold;color:#1a3c6e;">{{ $quizzes->filter(fn($q)=>$q->attempts->isNotEmpty())->count() }}/{{ $quizzes->count() }}</div>
                <div style="font-size:10px;color:#666;">Quizzes Attempted</div>
            </td>
            <td style="width:25%;text-align:center;border:1px solid #ddd;padding:8px;">
                <div style="font-size:18px;font-weight:bold;color:#1a3c6e;">{{ $avgScore ? number_format($avgScore,1).'%' : '—' }}</div>
                <div style="font-size:10px;color:#666;">Avg Quiz Score</div>
            </td>
            <td style="width:25%;text-align:center;border:1px solid #ddd;padding:8px;">
                <div style="font-size:18px;font-weight:bold;color:#1a3c6e;">{{ $submitted }}/{{ $materials->count() }}</div>
                <div style="font-size:10px;color:#666;">Assignments Submitted</div>
            </td>
        </tr>
    </table>

    @if($quizzes->isNotEmpty())
    <div class="section-title">Quiz Results</div>
    <table>
        <thead><tr><th>Quiz</th><th>Score</th><th>Grade</th><th>Date</th></tr></thead>
        <tbody>
        @foreach($quizzes as $quiz)
        @php $attempt = $quiz->attempts->first(); @endphp
        <tr>
            <td>{{ $quiz->title }}</td>
            <td>{{ $attempt ? number_format($attempt->score,1).'%' : '—' }}</td>
            <td>
                @if($attempt)
                    @if($attempt->score >= 70) <span class="badge-pass">Pass</span>
                    @elseif($attempt->score >= 50) <span class="badge-avg">Average</span>
                    @else <span class="badge-fail">Needs Work</span>
                    @endif
                @else <span style="color:#999;">Not Attempted</span>
                @endif
            </td>
            <td>{{ $attempt?->submitted_at?->format('d M Y') ?? '—' }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif

    @if($materials->isNotEmpty())
    <div class="section-title" style="margin-top:10px;">Assignment Submissions</div>
    <table>
        <thead><tr><th>Assignment</th><th>Status</th><th>Score</th><th>Feedback</th></tr></thead>
        <tbody>
        @foreach($materials as $material)
        @php $sub = $material->submissions->first(); @endphp
        <tr>
            <td>{{ $material->title }}</td>
            <td>
                @if($sub) <span class="badge-sub">{{ ucfirst($sub->status) }}</span>
                @else <span style="color:#999;">Not Submitted</span>
                @endif
            </td>
            <td>{{ $sub?->score ? number_format($sub->score,1).'%' : '—' }}</td>
            <td>{{ $sub?->feedback ?? '—' }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif

    @if($sessions->isNotEmpty())
    <div class="section-title" style="margin-top:10px;">Completed Sessions</div>
    <table>
        <thead><tr><th>Session</th><th>Date</th><th>Duration</th></tr></thead>
        <tbody>
        @foreach($sessions as $s)
        <tr>
            <td>{{ $s->title }}</td>
            <td>{{ $s->scheduled_at->format('d M Y') }}</td>
            <td>{{ $s->duration_minutes }} min</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>
@empty
<p style="color:#999;">No assignment data available.</p>
@endforelse

<div class="footer">&copy; {{ date('Y') }} Tonybede Destiny Builders Venture &bull; Confidential Student Report</div>
</body>
</html>
