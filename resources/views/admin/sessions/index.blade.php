@extends('layouts.app')
@section('title', 'All Sessions')
@section('content')

<h4 class="fw-bold mb-4 mt-3" style="color:#1a3c6e;">🗓️ Sessions</h4>

{{-- Stats --}}
<div class="row g-3 mb-4">
    @foreach([
        ['⏳ Pending Approval', $stats['pending_approval'], 'warning'],
        ['📅 Approved & Scheduled', $stats['scheduled'], 'primary'],
        ['🔴 Live Now', $stats['live'], 'danger'],
        ['✅ Completed', $stats['completed'], 'success'],
    ] as [$label, $val, $color])
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body">
                <div class="small text-muted">{{ $label }}</div>
                <div class="fs-4 fw-bold text-{{ $color }}">{{ $val }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filter --}}
<div class="d-flex gap-2 mb-3 flex-wrap">
    @foreach([''=>'All', 'pending_approval'=>'⏳ Pending', 'approved'=>'✅ Approved', 'rejected'=>'❌ Rejected'] as $val => $label)
    <a href="{{ request()->fullUrlWithQuery(['approval' => $val]) }}"
       class="btn btn-sm {{ request('approval', '') === $val ? 'btn-primary' : 'btn-outline-secondary' }}"
       style="{{ request('approval', '') === $val ? 'background:#1a3c6e;border-color:#1a3c6e;' : '' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Title</th><th>Teacher</th><th>Student</th><th>Date</th><th>Approval</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                @forelse($sessions as $s)
                <tr>
                    <td class="fw-semibold">{{ $s->title }}</td>
                    <td>{{ $s->assignment->teacher->name }}</td>
                    <td>{{ $s->assignment->request->student->name }}</td>
                    <td>{{ $s->scheduled_at->format('d M Y, h:i A') }}</td>
                    <td>
                        <span class="badge {{ match($s->approval_status) {
                            'pending_approval' => 'bg-warning text-dark',
                            'approved'         => 'bg-success',
                            'rejected'         => 'bg-danger',
                        } }}">{{ ucfirst(str_replace('_',' ',$s->approval_status)) }}</span>
                    </td>
                    <td>
                        <span class="badge {{ match($s->status) {
                            'scheduled' => 'bg-warning text-dark', 'live' => 'bg-danger',
                            'completed' => 'bg-success', default => 'bg-secondary'
                        } }}">{{ ucfirst($s->status) }}</span>
                    </td>
                    <td><a href="{{ route('admin.sessions.show', $s) }}" class="btn btn-sm btn-outline-primary">Monitor</a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No sessions found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($sessions->hasPages())
    <div class="card-footer bg-white">{{ $sessions->links() }}</div>
    @endif
</div>
@endsection
