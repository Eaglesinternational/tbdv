@extends('layouts.app')
@section('title', 'My Tutor Requests')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">📋 My Tutor Requests</h4>
    @if($children->isNotEmpty())
    <button class="btn btn-primary btn-sm mt-4" style="background:#1a3c6e;border-color:#1a3c6e;" data-bs-toggle="modal" data-bs-target="#newRequestModal">
        + New Request
    </button>
    @endif
</div>

@if($children->isEmpty())
<div class="alert alert-warning">
    You need to <a href="{{ route('parent.children.index') }}">add a child</a> before submitting a tutor request.
</div>
@endif

@if($requests->isEmpty())
<div class="card border-0 shadow-sm text-center py-5">
    <div style="font-size:56px;">📋</div>
    <h5 class="fw-bold mt-3">No requests yet</h5>
    <p class="text-muted">Submit your first tutor request and we'll find the perfect teacher.</p>
</div>
@else
<div class="row g-3">
    @foreach($requests as $req)
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $req->subject }}</h6>
                        <small class="text-muted">{{ $req->student->name }} — {{ $req->level }}</small>
                    </div>
                    <span class="badge {{ match($req->status) {
                        'pending' => 'bg-warning text-dark',
                        'matched' => 'bg-primary',
                        'active'  => 'bg-success',
                        default   => 'bg-secondary'
                    } }}">{{ ucfirst($req->status) }}</span>
                </div>

                <p class="small text-muted mb-1">
                    <strong>Pricing:</strong> {{ ucwords(str_replace('_',' ',$req->pricing_type)) }}
                    @if($req->budget) — Budget: ${{ number_format($req->budget,2) }} @endif
                </p>

                @if($req->price_status !== 'pending')
                <div class="alert {{ $req->price_status === 'accepted' ? 'alert-success' : 'alert-warning' }} py-2 px-3 mb-2 small">
                    <strong>Budget {{ $req->price_status }}.</strong>
                    @if($req->price_status === 'rejected') You can send a counter-offer below. @endif
                </div>
                @endif

                @if($req->assignment)
                <div class="alert alert-success py-2 px-3 mb-2 small">
                    ✅ Teacher assigned: <strong>{{ $req->assignment->teacher->name }}</strong>
                    @if($req->assignment->teacher?->teacherProfile?->teacher_code)
                        <span class="text-muted small">({{ $req->assignment->teacher->teacherProfile->teacher_code }})</span>
                    @endif
                    — ${{ number_format($req->assignment->flat_rate,2) }} / {{ str_replace('_',' ',$req->assignment->pricing_type) }}
                    @if($req->assignment->familyPackage)
                    <span class="badge bg-success ms-1">🏷️ {{ $req->assignment->familyPackage->discount_percent }}% family discount</span>
                    @endif
                </div>
                @endif

                @if($req->notes)
                <p class="small text-muted mb-2">{{ $req->notes }}</p>
                @endif

                <div class="d-flex gap-2 mt-2">
                    @if($req->negotiationConversation)
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('messages.show', $req->negotiationConversation) }}">Open negotiation</a>
                    @endif
                    @if($req->status === 'pending')
                    <form class="cancel-request-form" method="POST" action="{{ route('parent.tutor-requests.destroy', $req) }}">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-sm btn-outline-danger cancel-request-btn">Cancel</button>
                    </form>
                    @endif
                </div>

                @if($req->status === 'pending' && $req->price_status === 'rejected' && $req->negotiationConversation)
                <form method="POST" action="{{ route('parent.tutor-requests.counter-offer', $req) }}" class="border-top mt-3 pt-3">
                    @csrf
                    <div class="row g-2">
                        <div class="col-sm-4">
                            <input type="number" name="budget" class="form-control form-control-sm" min="0" step="0.01" value="{{ old('budget', $req->budget) }}" required aria-label="Counter-offer budget">
                        </div>
                        <div class="col-sm-8">
                            <input type="text" name="message" class="form-control form-control-sm" maxlength="2000" placeholder="Write your counter-offer to the admin" required>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary mt-2" style="background:#1a3c6e;border-color:#1a3c6e;">Send counter-offer</button>
                </form>
                @endif
            </div>
            <div class="card-footer bg-white border-0 small text-muted">
                Submitted {{ $req->created_at->diffForHumans() }}
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- New Request Modal --}}
<div class="modal fade" id="newRequestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('parent.tutor-requests.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">New Tutor Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Child</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">— Select child —</option>
                            @foreach($children as $child)
                            <option value="{{ $child->id }}">{{ $child->name }} ({{ $child->grade }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject</label>
                        <select name="subject" class="form-select" id="subjectSelect" required>
                            <option value="">— Select subject —</option>
                            @php
                                $grouped = $subjects->groupBy(fn($s) => \App\Models\Subject::LEVEL_GROUPS[$s->level_group]);
                            @endphp
                            @foreach($grouped as $levelLabel => $levelSubjects)
                            <optgroup label="{{ $levelLabel }}">
                                @php $streams = $levelSubjects->groupBy(fn($s) => $s->stream === 'general' ? '' : \App\Models\Subject::STREAMS[$s->stream]); @endphp
                                @foreach($streams as $streamLabel => $streamSubjects)
                                    @if($streamLabel)
                                    <option disabled>── {{ $streamLabel }} ──</option>
                                    @endif
                                    @foreach($streamSubjects as $subject)
                                    <option value="{{ $subject->name }}" data-level="{{ \App\Models\Subject::LEVEL_GROUPS[$subject->level_group] }}">
                                        {{ $subject->name }}
                                    </option>
                                    @endforeach
                                @endforeach
                            </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Level</label>
                        <input type="text" name="level" id="levelInput" class="form-control" placeholder="Auto-filled or enter manually">
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Pricing Type</label>
                            <select name="pricing_type" class="form-select" required>
                                <option value="per_session">Per Session</option>
                                <option value="per_month">Per Month</option>
                                <option value="per_subject">Per Subject</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Budget ($)</label>
                            <input type="number" name="budget" class="form-control" min="0" step="0.01" placeholder="Optional">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Additional Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Any special requirements..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('subjectSelect').addEventListener('change', function () {
    const level = this.options[this.selectedIndex].dataset.level || '';
    document.getElementById('levelInput').value = level;
});

document.querySelectorAll('.cancel-request-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('.cancel-request-form');
        Swal.fire({
            title: 'Cancel Request?',
            text: 'Are you sure you want to cancel this tutor request?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, cancel it',
            cancelButtonText: 'Keep it',
        }).then(result => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endsection
