<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; line-height: 1.6; }
        .header { background: #1a3c6e; color: #fff; padding: 16px 20px; margin-bottom: 20px; }
        .header h1 { margin: 0 0 4px; font-size: 16px; }
        .header p { margin: 0; font-size: 11px; opacity: 0.8; }
        h3 { font-size: 13px; color: #1a3c6e; border-bottom: 1px solid #ddd; padding-bottom: 4px; margin: 18px 0 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th { background: #f0f4ff; text-align: left; padding: 6px 8px; font-size: 11px; }
        td { padding: 6px 8px; border-bottom: 1px solid #eee; font-size: 11px; }
        .badge { padding: 2px 8px; border-radius: 4px; font-size: 10px; color: #fff; }
        .badge-success { background: #16a34a; }
        .badge-danger  { background: #dc2626; }
        .badge-warning { background: #d97706; }
        .footer { margin-top: 30px; font-size: 10px; color: #888; text-align: center; border-top: 1px solid #eee; padding-top: 8px; }
        .info-row { display: table; width: 100%; margin-bottom: 4px; }
        .info-label { display: table-cell; width: 140px; font-weight: bold; }
        .info-value { display: table-cell; }
    </style>
</head>
<body>

<div class="header">
    <h1>Session Report — {{ $session->title }}</h1>
    <p>Tonybede Destiny Builders &bull; Generated: {{ now()->format('d F Y, h:i A') }}</p>
</div>

<h3>Session Details</h3>
<div class="info-row"><span class="info-label">Session ID:</span><span class="info-value">#{{ $session->id }}</span></div>
<div class="info-row"><span class="info-label">Title:</span><span class="info-value">{{ $session->title }}</span></div>
<div class="info-row"><span class="info-label">Teacher:</span><span class="info-value">{{ $session->assignment->teacher->name }}</span></div>
<div class="info-row"><span class="info-label">Student:</span><span class="info-value">{{ $session->assignment->request->student->name }}</span></div>
<div class="info-row"><span class="info-label">Parent:</span><span class="info-value">{{ $session->assignment->request->parent->name }}</span></div>
<div class="info-row"><span class="info-label">Subject:</span><span class="info-value">{{ $session->assignment->request->subject }}</span></div>
<div class="info-row"><span class="info-label">Scheduled:</span><span class="info-value">{{ $session->scheduled_at->format('D, d M Y, h:i A') }}</span></div>
<div class="info-row"><span class="info-label">Started:</span><span class="info-value">{{ $session->started_at?->format('D, d M Y, h:i A') ?? 'Not started' }}</span></div>
<div class="info-row"><span class="info-label">Duration:</span><span class="info-value">{{ $session->duration_minutes }} minutes</span></div>
<div class="info-row"><span class="info-label">Type:</span><span class="info-value">{{ str_replace('_',' ', ucfirst($session->type)) }}</span></div>
<div class="info-row"><span class="info-label">Status:</span><span class="info-value">{{ ucfirst($session->status) }}</span></div>
<div class="info-row"><span class="info-label">Approved by:</span><span class="info-value">{{ $session->approvedBy?->name ?? '—' }}</span></div>

@if($session->notes)
<h3>Session Notes</h3>
<p>{{ $session->notes }}</p>
@endif

<h3>Attendance Log</h3>
<table>
    <thead>
        <tr><th>Name</th><th>Role</th><th>Joined</th><th>Left</th><th>Duration</th></tr>
    </thead>
    <tbody>
    @forelse($session->attendance as $att)
    <tr>
        <td>{{ $att->user->name }}</td>
        <td>{{ ucfirst($att->user->role) }}</td>
        <td>{{ $att->joined_at?->format('h:i A') ?? '—' }}</td>
        <td>{{ $att->left_at?->format('h:i A') ?? 'Still active' }}</td>
        <td>{{ ($att->joined_at && $att->left_at) ? $att->joined_at->diffInMinutes($att->left_at).' min' : '—' }}</td>
    </tr>
    @empty
    <tr><td colspan="5" style="text-align:center;color:#888;">No attendance recorded.</td></tr>
    @endforelse
    </tbody>
</table>

@if($session->materials->count())
<h3>Materials Shared</h3>
<table>
    <thead><tr><th>Title</th><th>Type</th><th>Uploaded</th></tr></thead>
    <tbody>
    @foreach($session->materials as $mat)
    <tr>
        <td>{{ $mat->title }}</td>
        <td>{{ ucfirst($mat->type) }}</td>
        <td>{{ $mat->created_at->format('d M Y, h:i A') }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
@endif

<div class="footer">
    Session #{{ $session->id }} &bull; {{ $session->title }} &bull; Tonybede Destiny Builders &copy; {{ date('Y') }}
</div>

</body>
</html>
