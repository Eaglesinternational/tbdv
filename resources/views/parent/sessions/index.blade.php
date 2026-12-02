@extends('layouts.app')
@section('title', 'Sessions')
@section('content')

<h4 class="fw-bold mb-4 mt-4" style="color:#1a3c6e;">🗓️ My Sessions</h4>

@if($sessions->isEmpty())
<div class="card border-0 shadow-sm text-center py-5">
    <div style="font-size:56px;">🗓️</div>
    <h5 class="fw-bold mt-3">No sessions scheduled yet</h5>
    <p class="text-muted">Your teacher will schedule sessions once matched.</p>
</div>
@else
<div class="row g-3">
    @foreach($sessions as $s)
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 {{ $s->status === 'live' ? 'border-danger border-2' : '' }}">
            @if($s->status === 'live')
            <div class="card-header bg-danger text-white fw-bold small py-1 text-center">🔴 LIVE NOW</div>
            @endif
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0">{{ $s->title }}</h6>
                    <div class="d-flex flex-column align-items-end gap-1">
                        <span class="badge {{ match($s->status) {
                            'scheduled' => 'bg-warning text-dark',
                            'live'      => 'bg-danger',
                            'completed' => 'bg-success',
                            default     => 'bg-secondary'
                        } }}">{{ ucfirst($s->status) }}</span>
                        <span class="badge {{ match($s->approval_status) {
                            'pending_approval' => 'bg-warning text-dark',
                            'approved'         => 'bg-success',
                            'rejected'         => 'bg-danger',
                        } }}" style="font-size:10px;">
                            {{ match($s->approval_status) { 'pending_approval'=>'⏳ Pending','approved'=>'✅ Confirmed','rejected'=>'❌ Rejected' } }}
                        </span>
                    </div>
                </div>
                <p class="small text-muted mb-1"><strong>Teacher:</strong> {{ $s->assignment->teacher->name }}
                    @if($s->assignment->teacher?->teacherProfile?->teacher_code)
                        &bull; Code: <code>{{ $s->assignment->teacher->teacherProfile->teacher_code }}</code>
                    @endif
                </p>
                <p class="small text-muted mb-1"><strong>Student:</strong> {{ $s->assignment->request->student->name }}</p>
                <p class="small text-muted mb-1"><strong>Subject:</strong> {{ $s->assignment->request->subject }}</p>
                @if($s->assignment->google_classroom_link)
                <p class="small text-muted mb-1"><strong>Google Classroom:</strong> <a href="{{ $s->assignment->google_classroom_link }}" target="_blank" rel="noopener">Open class</a></p>
                @endif
                <p class="small text-muted mb-1"><strong>Date:</strong> {{ $s->scheduled_at->format('D, d M Y \a\t h:i A') }}</p>
                <p class="small text-muted mb-0"><strong>Duration:</strong> {{ $s->duration_minutes }} minutes</p>
                @if($s->materials->isNotEmpty())
                <div class="mt-3">
                    <div class="fw-semibold small mb-2">Session Resources</div>
                    <div class="d-flex flex-column gap-2">
                        @foreach($s->materials as $material)
                        <a href="{{ str_starts_with($material->file_path, 'http') ? $material->file_path : Storage::url($material->file_path) }}"
                           target="_blank" rel="noopener"
                           class="text-decoration-none border rounded-3 px-3 py-2 bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small fw-semibold text-dark">
                                    {{ match($material->type) { 'document'=>'📄','video'=>'🎬','image'=>'🖼️','assignment'=>'📝','link'=>'🔗',default=>'📎' } }}
                                    {{ $material->title }}
                                </span>
                                <span class="badge bg-secondary">{{ strtoupper($material->type) }}</span>
                            </div>
                            <div class="small text-muted">
                                {{ $material->uploader?->name ?? 'Teacher' }} · {{ $material->created_at->diffForHumans() }}
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer bg-white border-0 d-flex gap-2">
                <a href="{{ route('parent.sessions.show', $s) }}" class="btn btn-outline-secondary btn-sm">Details</a>
                @if($s->status === 'live' && $s->type === 'in_app')
                    <a href="{{ route('sessions.room', $s->webrtc_room_id) }}" class="btn btn-danger btn-sm flex-grow-1">🎥 Join Live</a>
                @elseif($s->status === 'live' && $s->meeting_link)
                    <a href="{{ $s->meeting_link }}" target="_blank" class="btn btn-danger btn-sm flex-grow-1">🔗 Join Meeting</a>
                @elseif($s->status === 'completed' && $s->recording_url)
                    <a href="{{ $s->recording_url }}" target="_blank" class="btn btn-outline-primary btn-sm flex-grow-1">▶ Recording</a>
                @elseif($s->status === 'scheduled' && $s->isApproved())
                    <span class="btn btn-outline-success btn-sm flex-grow-1 disabled">⏰ Starts {{ $s->scheduled_at->diffForHumans() }}</span>
                @elseif($s->isPendingApproval())
                    <span class="btn btn-outline-warning btn-sm flex-grow-1 disabled">⏳ Awaiting Approval</span>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@if($sessions->hasPages())
<div class="mt-3">{{ $sessions->links() }}</div>
@endif
@endif
@endsection
