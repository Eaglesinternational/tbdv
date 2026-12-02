@extends('layouts.app')
@section('title', 'My Students')
@section('content')

<h4 class="fw-bold mb-4 mt-4" style="color:#1a3c6e;">📚 My Students</h4>

@if($assignments->isEmpty())
<div class="card border-0 shadow-sm text-center py-5">
    <div style="font-size:56px;">📚</div>
    <h5 class="fw-bold mt-3">No students assigned yet</h5>
    <p class="text-muted">The admin will assign students to you once a tutor request is matched.</p>
</div>
@else
<div class="row g-3">
    @foreach($assignments as $assignment)
    @php $student = $assignment->request->student; $parent = $assignment->request->parent; @endphp
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-bold"
                         style="width:48px;height:48px;font-size:18px;">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $student->name }}</div>
                        <div class="text-muted small">Grade: {{ $student->grade ?? '—' }}</div>
                    </div>
                </div>
                <p class="small mb-1"><strong>Subject:</strong> {{ $assignment->request->subject }}</p>
                <p class="small mb-1"><strong>Level:</strong> {{ $assignment->request->level }}</p>
                <p class="small mb-1"><strong>Your Rate:</strong> ${{ number_format($assignment->flat_rate * 0.7, 2) }} / {{ str_replace('_',' ',$assignment->pricing_type) }} <span class="text-muted">(70% of ${{ number_format($assignment->flat_rate, 2) }})</span></p>
                <p class="small mb-1"><strong>Parent:</strong> {{ $parent->name }}</p>
                <p class="small mb-0"><strong>Matched:</strong> {{ $assignment->matched_at?->format('d M Y') }}</p>
            </div>
            <div class="card-footer bg-white border-0 small text-muted">For parent enquiries, contact the administrator.</div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
