@extends('layouts.app')
@section('title', 'My Sessions')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">🗓️ My Sessions</h4>
    @if($assignments->isNotEmpty())
    <button class="btn btn-primary btn-sm mt-4" style="background:#1a3c6e;border-color:#1a3c6e;" data-bs-toggle="modal" data-bs-target="#scheduleModal">
        + Schedule Session
    </button>
    @endif
</div>

@if($sessions->isEmpty())
<div class="card border-0 shadow-sm text-center py-5">
    <div style="font-size:56px;">🗓️</div>
    <h5 class="fw-bold mt-3">No sessions yet</h5>
    <p class="text-muted">Schedule your first session with a student.</p>
</div>
@else
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Title</th><th>Student</th><th>Date & Time</th><th>Duration</th><th>Type</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                @foreach($sessions as $s)
                <tr>
                    <td class="fw-semibold">{{ $s->title }}</td>
                    <td>{{ $s->assignment->request->student->name }}</td>
                    <td>{{ $s->scheduled_at->format('d M Y, h:i A') }}</td>
                    <td>{{ $s->duration_minutes }} min</td>
                    <td>
                        <span class="badge {{ match($s->type) {
                            'in_app'      => 'bg-primary',
                            'google_meet' => 'bg-success',
                            default       => 'bg-info text-dark'
                        } }}">{{ str_replace('_',' ', ucfirst($s->type)) }}</span>
                    </td>
                    <td>
                        <span class="badge {{ match($s->status) {
                            'scheduled'  => 'bg-warning text-dark',
                            'live'       => 'bg-danger',
                            'completed'  => 'bg-success',
                            default      => 'bg-secondary'
                        } }}">{{ ucfirst($s->status) }}</span>
                        <span class="badge ms-1 {{ match($s->approval_status) {
                            'pending_approval' => 'bg-warning text-dark',
                            'approved'         => 'bg-success',
                            'rejected'         => 'bg-danger',
                        } }}">{{ match($s->approval_status) {
                            'pending_approval' => '⏳ Pending',
                            'approved'         => '✅ Approved',
                            'rejected'         => '❌ Rejected',
                        } }}</span>
                    </td>
                    <td>
                        <a href="{{ route('teacher.sessions.show', $s) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        @if($s->status === 'scheduled' && $s->isApproved())
                        <form method="POST" action="{{ route('teacher.sessions.start', $s) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-danger">🔴 Start</button>
                        </form>
                        @elseif($s->status === 'scheduled' && $s->isPendingApproval())
                        <span class="badge bg-warning text-dark">⏳ Awaiting Approval</span>
                        @elseif($s->status === 'live')
                        <a href="{{ route('sessions.room', $s->webrtc_room_id) }}" class="btn btn-sm btn-success">🎥 Rejoin</a>
                        @endif
                        @if(in_array($s->status, ['scheduled']))
                        <form method="POST" action="{{ route('teacher.sessions.cancel', $s) }}" class="d-inline"
                              onsubmit="return confirm('Cancel this session?')">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">Cancel</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($sessions->hasPages())
    <div class="card-footer bg-white">{{ $sessions->links() }}</div>
    @endif
</div>
@endif

{{-- Schedule Modal --}}
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('teacher.sessions.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Schedule a Session</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Student / Assignment</label>
                        <select name="assignment_id" class="form-select" required>
                            <option value="">— Select student —</option>
                            @foreach($assignments as $a)
                            <option value="{{ $a->id }}">{{ $a->request->student->name }} — {{ $a->request->subject }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Session Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Introduction to Algebra" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date & Time</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Duration (minutes)</label>
                            <input type="number" name="duration_minutes" class="form-control" value="60" min="15" max="480" required>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Session Type</label>
                            <select name="type" class="form-select" id="sessionType" required>
                                <option value="in_app">🎥 In-App (WebRTC)</option>
                                <option value="google_meet">📹 Google Meet</option>
                                <option value="zoom">💻 Zoom</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="meetingLinkField" style="display:none;">
                            <label class="form-label fw-semibold">Meeting Link</label>
                            <input type="url" name="meeting_link" class="form-control" placeholder="https://...">
                        </div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Google Classroom ID</label>
                        <input type="text" name="google_classroom_id" class="form-control" placeholder="Class code or ID">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Google Classroom Link</label>
                        <input type="url" name="google_classroom_link" class="form-control" placeholder="https://classroom.google.com/...">
                    </div>
                    <hr>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Repeat</label>
                            <select name="repeat" class="form-select" id="repeatSelect">
                                <option value="none">No repeat (one-off)</option>
                                <option value="weekly">Weekly</option>
                                <option value="biweekly">Every 2 weeks</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="repeatCountField" style="display:none;">
                            <label class="form-label fw-semibold">Number of occurrences</label>
                            <input type="number" name="repeat_count" class="form-control" value="4" min="2" max="20">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('sessionType')?.addEventListener('change', function () {
    document.getElementById('meetingLinkField').style.display = this.value !== 'in_app' ? '' : 'none';
});
document.getElementById('repeatSelect')?.addEventListener('change', function () {
    document.getElementById('repeatCountField').style.display = this.value !== 'none' ? '' : 'none';
});
</script>
@endsection
