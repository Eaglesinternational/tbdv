@extends('layouts.app')
@section('title', 'Session Details')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">🗓️ {{ $session->title }}</h4>
    <a href="{{ route('teacher.sessions.index') }}" class="btn btn-outline-secondary btn-sm mt-4">← Back</a>
</div>

<div class="row g-4">
    {{-- Session info --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Session Info</div>
            <div class="card-body">
                <p><strong>Student:</strong> {{ $session->assignment->request->student->name }}</p>
                <p><strong>Parent:</strong> {{ $session->assignment->request->parent->name }}</p>
                <p><strong>Subject:</strong> {{ $session->assignment->request->subject }}</p>
                @if($session->assignment->google_classroom_link)
                <p class="mb-1"><strong>Google Classroom:</strong></p>
                <a href="{{ $session->assignment->google_classroom_link }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary mb-2 w-100">Open Classroom</a>
                @if($session->assignment->google_classroom_id)
                <p class="small text-muted mb-2">Class ID: {{ $session->assignment->google_classroom_id }}</p>
                @endif
                @endif
                <p><strong>Date:</strong> {{ $session->scheduled_at->format('D, d M Y') }}</p>
                <p><strong>Time:</strong> {{ $session->scheduled_at->format('h:i A') }}</p>
                <p><strong>Duration:</strong> {{ $session->duration_minutes }} minutes</p>
                <p><strong>Type:</strong>
                    <span class="badge {{ match($session->type) { 'in_app' => 'bg-primary', 'google_meet' => 'bg-success', default => 'bg-info text-dark' } }}">
                        {{ str_replace('_',' ', ucfirst($session->type)) }}
                    </span>
                </p>
                <p class="mb-0"><strong>Status:</strong>
                    <span class="badge {{ match($session->status) { 'scheduled' => 'bg-warning text-dark', 'live' => 'bg-danger', 'completed' => 'bg-success', default => 'bg-secondary' } }}">
                        {{ ucfirst($session->status) }}
                    </span>
                    <span class="badge ms-1 {{ match($session->approval_status) {
                        'pending_approval' => 'bg-warning text-dark',
                        'approved'         => 'bg-success',
                        'rejected'         => 'bg-danger',
                    } }}">
                        {{ match($session->approval_status) {
                            'pending_approval' => '⏳ Pending Approval',
                            'approved'         => '✅ Approved',
                            'rejected'         => '❌ Rejected',
                        } }}
                    </span>
                </p>
                @if($session->isRejected() && $session->rejection_reason)
                <div class="alert alert-danger mt-2 mb-0 small">❌ Rejection reason: {{ $session->rejection_reason }}</div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body d-flex flex-column gap-2">
                @if($session->status === 'scheduled' && $session->isApproved())
                <form method="POST" action="{{ route('teacher.sessions.start', $session) }}">
                    @csrf
                    <button class="btn btn-danger w-100">🔴 Start Live Session</button>
                </form>
                @elseif($session->status === 'scheduled' && $session->isPendingApproval())
                <div class="alert alert-warning mb-0 small text-center">⏳ Awaiting admin approval before you can start this session.</div>
                @elseif($session->status === 'scheduled' && $session->isRejected())
                <div class="alert alert-danger mb-0 small text-center">❌ Session was rejected. Please reschedule.</div>
                @elseif($session->status === 'live')
                <a href="{{ route('sessions.room', $session->webrtc_room_id) }}" class="btn btn-success w-100">🎥 Rejoin Room</a>
                @endif

                @if($session->status === 'live')
                <form method="POST" action="{{ route('teacher.sessions.complete', $session) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <textarea name="notes" class="form-control form-control-sm" rows="3" placeholder="Session notes (optional)...">{{ $session->notes }}</textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Class recording (MP4, WebM, or MOV)</label>
                        <input type="file" name="recording" accept="video/mp4,video/webm,video/quicktime" class="form-control form-control-sm">
                        <div class="form-text">Or provide a secure recording link below.</div>
                        <input type="url" name="recording_url" class="form-control form-control-sm mt-1" placeholder="https://...">
                    </div>
                    <button class="btn btn-outline-success w-100">✅ Mark Complete</button>
                </form>
                @endif

                @if($session->meeting_link)
                <a href="{{ $session->meeting_link }}" target="_blank" class="btn btn-outline-primary w-100">🔗 Open Meeting Link</a>
                @endif

                @if(in_array($session->status, ['scheduled','live']))
                @php $pending = $session->rescheduleRequests->where('status','pending')->first(); @endphp
                @if($pending && $pending->requested_by !== auth()->id())
                <div class="alert alert-warning p-2 small mb-0">
                    <strong>Reschedule requested</strong> by {{ $pending->requestedBy->name }}<br>
                    New time: <strong>{{ $pending->proposed_at->format('D, d M Y \a\t h:i A') }}</strong><br>
                    @if($pending->reason)<em>"{{ $pending->reason }}"</em><br>@endif
                    <div class="d-flex gap-2 mt-2">
                        <form method="POST" action="{{ route('sessions.reschedule.approve', $pending) }}">@csrf<button class="btn btn-sm btn-success">✅ Approve</button></form>
                        <form method="POST" action="{{ route('sessions.reschedule.reject', $pending) }}">@csrf<button class="btn btn-sm btn-danger">❌ Reject</button></form>
                    </div>
                </div>
                @elseif(!$pending)
                <button class="btn btn-outline-warning w-100 btn-sm" data-bs-toggle="collapse" data-bs-target="#rescheduleForm">📅 Propose Reschedule</button>
                <div class="collapse" id="rescheduleForm">
                    <form method="POST" action="{{ route('sessions.reschedule.propose', $session) }}" class="mt-2">@csrf
                        <input type="datetime-local" name="proposed_at" class="form-control form-control-sm mb-2" required>
                        <input type="text" name="reason" class="form-control form-control-sm mb-2" placeholder="Reason (optional)">
                        <button class="btn btn-sm btn-warning w-100">Send Request</button>
                    </form>
                </div>
                @else
                <div class="alert alert-info p-2 small mb-0">⏳ Reschedule request pending response.</div>
                @endif
                @endif
            </div>
        </div>

        {{-- Attendance --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Attendance</div>
            <div class="card-body p-0">
                @forelse($session->attendance as $att)
                <div class="d-flex justify-content-between px-3 py-2 border-bottom small">
                    <span>{{ $att->user->name }}</span>
                    <span class="text-muted">{{ $att->joined_at?->format('h:i A') }} — {{ $att->left_at?->format('h:i A') ?? 'Active' }}</span>
                </div>
                @empty
                <p class="text-muted text-center py-3 small">No attendance recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Materials --}}
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>📁 Session Materials</span>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">+ Upload</button>
            </div>
            <div class="card-body p-0">
                @forelse($session->materials as $mat)
                <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                    <span class="fs-4">{{ match($mat->type) {
                        'document'   => '📄',
                        'video'      => '🎬',
                        'youtube'    => '▶️',
                        'image'      => '🖼️',
                        'link'       => '🔗',
                        'assignment' => '📝',
                        default      => '📁'
                    } }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $mat->title }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ str_replace('_', ' ', ucfirst($mat->type)) }} · {{ $mat->created_at->diffForHumans() }}</div>
                    </div>
                    @if($mat->file_path)
                    <a href="{{ str_starts_with($mat->file_path, 'http') ? $mat->file_path : Storage::url($mat->file_path) }}"
                       target="_blank" class="btn btn-sm btn-outline-secondary">Open</a>
                    @endif
                </div>
                @empty
                <p class="text-muted text-center py-4 small">No materials uploaded yet.</p>
                @endforelse
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span>📋 Create a Quiz</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('teacher.sessions.quizzes.create', $session) }}" id="quizForm">
                    @csrf
                    <div class="mb-3">
                        <input name="title" class="form-control" placeholder="Quiz title" required value="{{ old('title') }}">
                    </div>
                    <div class="mb-3">
                        <textarea name="instructions" class="form-control" rows="2" placeholder="Instructions (optional)">{{ old('instructions') }}</textarea>
                    </div>

                    <div id="questionsWrap"></div>

                    <input type="hidden" name="questions" id="questionsJson">

                    <div class="d-flex gap-2 mt-3">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btnAddQ">+ Add Question</button>
                        <button type="submit" class="btn btn-primary btn-sm" style="background:#1a3c6e;border-color:#1a3c6e;">Publish Quiz</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">📋 Assignment Submissions &amp; Feedback</div>
            <div class="card-body">
                @php $assignmentMaterials = $session->assignment->materials->where('type', 'assignment'); @endphp
                @forelse($assignmentMaterials as $material)
                    <div class="mb-4">
                        <div class="fw-semibold mb-2">📝 {{ $material->title }}</div>
                        @forelse($material->submissions as $submission)
                        <div class="border rounded p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold small">{{ $submission->student->name }}</span>
                                <span class="badge {{ match($submission->status) { 'reviewed' => 'bg-success', 'submitted' => 'bg-primary', default => 'bg-secondary' } }}">
                                    {{ ucfirst($submission->status) }}
                                </span>
                            </div>
                            @if($submission->body)
                            <p class="small mb-2 text-muted">{{ $submission->body }}</p>
                            @endif
                            @if($submission->file_path)
                            <a href="{{ Storage::url($submission->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary mb-2">📎 View File</a>
                            @endif
                            <form method="POST" action="{{ route('teacher.submissions.review', $submission) }}" class="row g-2">@csrf
                                <div class="col-sm-3">
                                    <input type="number" name="score" class="form-control form-control-sm" min="0" max="100" step="0.01" value="{{ $submission->score }}" placeholder="Score %">
                                </div>
                                <div class="col-sm-7">
                                    <input name="feedback" class="form-control form-control-sm" value="{{ $submission->feedback }}" placeholder="Feedback for student">
                                </div>
                                <div class="col-sm-2">
                                    <button class="btn btn-sm btn-primary w-100" style="background:#1a3c6e;border-color:#1a3c6e;">Save</button>
                                </div>
                            </form>
                        </div>
                        @empty
                        <p class="small text-muted">No submission yet.</p>
                        @endforelse
                    </div>
                @empty
                <p class="text-muted small mb-0">No assignments have been uploaded for this session.</p>
                @endforelse
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">📊 Quiz Results</div>
            <div class="card-body">
                @forelse($session->assignment->quizzes as $quiz)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="fw-semibold">{{ $quiz->title }}</span>
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#quiz-q-{{ $quiz->id }}">View Questions</button>
                    </div>
                    @if($quiz->instructions)<p class="small text-muted mb-2">{{ $quiz->instructions }}</p>@endif

                    <div class="collapse mb-3" id="quiz-q-{{ $quiz->id }}">
                        <div class="border rounded p-3 bg-light">
                            @foreach($quiz->questions as $qi => $q)
                            <div class="mb-3">
                                <div class="small fw-semibold mb-1">{{ $qi + 1 }}. {{ $q['question'] }}</div>
                                @foreach($q['options'] as $oi => $opt)
                                @php
                                    $isCorrect  = $oi === $q['answer'];
                                    $studentPick = $quiz->attempts->first()?->answers[$qi] ?? null;
                                    $isChosen   = (string)$studentPick === (string)$oi;
                                @endphp
                                <div class="small d-flex align-items-center gap-1
                                    {{ $isCorrect ? 'text-success fw-bold' : ($isChosen && !$isCorrect ? 'text-danger' : 'text-muted') }}">
                                    {{ ['A','B','C','D'][$oi] }}. {{ $opt }}
                                    @if($isCorrect) <span>✓ correct</span> @endif
                                    @if($isChosen && !$isCorrect) <span>← student chose</span> @endif
                                    @if($isChosen && $isCorrect) <span>← student chose</span> @endif
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                    </div>

                    @forelse($quiz->attempts as $attempt)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="small fw-semibold">{{ $attempt->student->name }}</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge {{ $attempt->score >= 70 ? 'bg-success' : ($attempt->score >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ number_format($attempt->score, 1) }}%
                            </span>
                            <span class="text-muted small">{{ $attempt->submitted_at?->format('d M, h:i A') }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="small text-muted mb-0">No attempts yet.</p>
                    @endforelse
                </div>
                @empty
                <p class="text-muted small mb-0">No quizzes published for this session.</p>
                @endforelse
            </div>
        </div>

        {{-- Session notes --}}
        @if($session->notes)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">📝 Session Notes</div>
            <div class="card-body">{{ $session->notes }}</div>
        </div>
        @endif
    </div>
</div>

{{-- Upload Material Modal --}}
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('teacher.sessions.materials.upload', $session) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Upload Material</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Type</label>
                        <select name="type" class="form-select" id="matType" required>
                            <option value="document">📄 Document</option>
                            <option value="video">🎬 Video</option>
                            <option value="youtube">▶ YouTube Link</option>
                            <option value="image">🖼️ Image</option>
                            <option value="link">🔗 Link</option>
                            <option value="assignment">📝 Assignment</option>
                        </select>
                    </div>
                    <div id="fileField">
                        <label class="form-label fw-semibold">File</label>
                        <input type="file" name="file" class="form-control">
                    </div>
                    <div id="linkField" style="display:none;">
                        <label class="form-label fw-semibold">URL</label>
                        <input type="url" name="link" class="form-control" placeholder="https://...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('matType')?.addEventListener('change', function () {
    const isLink = ['link', 'youtube'].includes(this.value);
    document.getElementById('fileField').style.display = isLink ? 'none' : '';
    document.getElementById('linkField').style.display = isLink ? '' : 'none';
});

// ── Quiz builder ───────────────────────────────────────────────
const LABELS = ['A', 'B', 'C', 'D'];
let qCount = 0;

function addQuestion() {
    qCount++;
    const idx = qCount;
    const div = document.createElement('div');
    div.className = 'border rounded p-3 mb-3 bg-light position-relative';
    div.id = 'q-' + idx;
    div.innerHTML = `
        <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="removeQuestion(${idx})" title="Remove"></button>
        <div class="fw-semibold small text-muted mb-2">Question ${idx}</div>
        <input type="text" class="form-control form-control-sm mb-3 q-text" placeholder="Enter question" required>
        <div class="row g-2 mb-2">
            ${LABELS.map((l, i) => `
            <div class="col-sm-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text fw-bold">${l}</span>
                    <input type="text" class="form-control opt-text" placeholder="Option ${l}" required>
                </div>
            </div>`).join('')}
        </div>
        <div class="d-flex align-items-center gap-2 mt-2">
            <span class="small fw-semibold">Correct answer:</span>
            ${LABELS.map((l, i) => `
            <div class="form-check form-check-inline">
                <input class="form-check-input correct-radio" type="radio" name="correct_${idx}" value="${i}" id="r${idx}_${i}" ${i===0?'checked':''}>
                <label class="form-check-label fw-bold" for="r${idx}_${i}">${l}</label>
            </div>`).join('')}
        </div>`;
    document.getElementById('questionsWrap').appendChild(div);
}

function removeQuestion(idx) {
    document.getElementById('q-' + idx)?.remove();
}

document.getElementById('btnAddQ').addEventListener('click', addQuestion);

document.getElementById('quizForm').addEventListener('submit', function (e) {
    const blocks = document.querySelectorAll('#questionsWrap > div');
    if (!blocks.length) { e.preventDefault(); alert('Add at least one question.'); return; }
    const questions = [];
    for (const block of blocks) {
        const text = block.querySelector('.q-text').value.trim();
        const opts = [...block.querySelectorAll('.opt-text')].map(i => i.value.trim());
        const answer = parseInt(block.querySelector('.correct-radio:checked').value);
        if (!text || opts.some(o => !o)) { e.preventDefault(); alert('Fill in all question fields and options.'); return; }
        questions.push({ question: text, options: opts, answer });
    }
    document.getElementById('questionsJson').value = JSON.stringify(questions);
});

// Start with one question
addQuestion();
</script>
@endsection
