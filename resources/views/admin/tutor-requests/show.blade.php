@extends('layouts.app')
@section('title', 'Match Teacher')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-3" style="color:#1a3c6e;">🔗 Tutor Request #{{ $tutorRequest->id }}</h4>
    <a href="{{ route('admin.tutor-requests.index') }}" class="btn btn-outline-secondary btn-sm mt-3">← Back</a>
</div>

<div class="row g-4">
    {{-- Request details --}}
    <div class="{{ $tutorRequest->status === 'pending' ? 'col-md-5' : 'col-12' }}">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Request Details</div>
            <div class="card-body">
                <p><strong>Parent:</strong> {{ $tutorRequest->parent->name }} ({{ $tutorRequest->parent->email }})</p>
                <p><strong>Student:</strong> {{ $tutorRequest->student->name }} — Grade {{ $tutorRequest->student->grade }}</p>
                <p><strong>Subject:</strong> {{ $tutorRequest->subject }}</p>
                <p><strong>Level:</strong> {{ $tutorRequest->level }}</p>
                <p><strong>Pricing:</strong> {{ str_replace('_',' ', $tutorRequest->pricing_type) }}</p>
                <p><strong>Budget:</strong> {{ $tutorRequest->budget ? '$'.number_format($tutorRequest->budget,2) : 'Not specified' }}</p>
                <p><strong>Notes:</strong> {{ $tutorRequest->notes ?? '—' }}</p>
                <p><strong>Budget review:</strong>
                    <span class="badge {{ match($tutorRequest->price_status) {
                        'accepted' => 'bg-success',
                        'rejected' => 'bg-danger',
                        default => 'bg-warning text-dark'
                    } }}">{{ ucfirst($tutorRequest->price_status) }}</span>
                    @if($tutorRequest->agreed_budget)
                        <span class="text-muted small">(Agreed: ${{ number_format($tutorRequest->agreed_budget, 2) }})</span>
                    @endif
                </p>
                <p class="mb-0"><strong>Status:</strong>
                    <span class="badge {{ match($tutorRequest->status) {
                        'pending' => 'bg-warning text-dark',
                        'matched' => 'bg-primary',
                        'active'  => 'bg-success',
                        default   => 'bg-secondary'
                    } }}">{{ ucfirst($tutorRequest->status) }}</span>
                </p>
            </div>
        </div>

        @if($tutorRequest->assignment)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Current Assignment</div>
            <div class="card-body">
                <p><strong>Teacher:</strong> {{ $tutorRequest->assignment->teacher->name }}
                    @if($tutorRequest->assignment->teacher?->teacherProfile?->teacher_code)
                        <span class="text-muted">(<code>{{ $tutorRequest->assignment->teacher->teacherProfile->teacher_code }}</code>)</span>
                    @endif
                </p>
                <p><strong>Rate:</strong> ${{ number_format($tutorRequest->assignment->flat_rate, 2) }} / {{ str_replace('_',' ',$tutorRequest->assignment->pricing_type) }}
                    @if($tutorRequest->assignment->familyPackage)
                    <span class="badge bg-success ms-1">🏷️ {{ $tutorRequest->assignment->familyPackage->discount_percent }}% family discount</span>
                    @endif
                </p>
                <p class="mb-0"><strong>Matched:</strong> {{ $tutorRequest->assignment->matched_at?->format('d M Y H:i') }}</p>
            </div>
        </div>
        @endif
    </div>

    {{-- Match form --}}
    @if($tutorRequest->status === 'pending')
    <div class="col-md-7">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Budget Review &amp; Negotiation</div>
            <div class="card-body">
                <p class="small text-muted">Accept the parent's quoted budget, or reject it with a clear response. A dedicated conversation is created so you and the parent can continue negotiating.</p>
                <form method="POST" action="{{ route('admin.tutor-requests.price-decision', $tutorRequest) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Message to parent</label>
                        <textarea name="message" class="form-control" rows="3" placeholder="Required when rejecting. Include a counter-offer or reason.">{{ old('message') }}</textarea>
                        @error('message')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <button name="decision" value="accepted" class="btn btn-success">Accept quoted budget</button>
                    <button name="decision" value="rejected" class="btn btn-outline-danger ms-2">Reject &amp; message parent</button>
                    @if($tutorRequest->negotiationConversation)
                        <a href="{{ route('messages.show', $tutorRequest->negotiationConversation) }}" class="btn btn-outline-primary ms-2">Open negotiation</a>
                    @endif
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Assign a Teacher</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.tutor-requests.match', $tutorRequest) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Teacher</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">— Choose a teacher —</option>
                            @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">
                                {{ $teacher->name }}
                                @if($teacher->teacherProfile?->teacher_code)
                                    ({{ $teacher->teacherProfile->teacher_code }})
                                @endif
                                @if($teacher->teacherProfile?->subjects)
                                    — {{ implode(', ', $teacher->teacherProfile->subjects) }}
                                @endif
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Flat Rate ($)</label>
                            <input type="number" name="flat_rate" class="form-control" min="1" step="0.01"
                                   value="{{ $tutorRequest->budget }}" required id="flatRateInput">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pricing Type</label>
                            <select name="pricing_type" class="form-select" required>
                                @foreach(['per_session','per_month','per_subject'] as $pt)
                                <option value="{{ $pt }}" {{ $tutorRequest->pricing_type === $pt ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_',' ',$pt)) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Family package preview --}}
                    <div id="familyDiscountPreview" class="alert alert-success mt-3 d-none">
                        <strong>🏷️ Family Discount Applied</strong><br>
                        <span id="familyDiscountText"></span>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success px-4">✅ Confirm Match & Notify Both Parties</button>
                    </div>

                    <script>
                    (function () {
                        const packages = @json($familyPackages);
                        const countsByTeacher = @json($studentCountsByTeacher);
                        const teacherSelect = document.querySelector('select[name="teacher_id"]');
                        const rateInput = document.getElementById('flatRateInput');
                        const preview = document.getElementById('familyDiscountPreview');
                        const previewText = document.getElementById('familyDiscountText');

                        function updatePreview() {
                            const teacherId = teacherSelect?.value;
                            const rate = parseFloat(rateInput?.value) || 0;
                            const existing = parseInt(countsByTeacher[teacherId] || 0);
                            const total = existing + 1;
                            const pkg = packages.find(p => total >= p.min_students && total <= p.max_students && p.is_active);
                            if (pkg && rate > 0) {
                                const discounted = (rate * (1 - pkg.discount_percent / 100)).toFixed(2);
                                previewText.textContent = pkg.name + ': ' + total + ' students under this teacher — ' + pkg.discount_percent + '% off. Rate $' + rate.toFixed(2) + ' → $' + discounted;
                                preview.classList.remove('d-none');
                            } else {
                                preview.classList.add('d-none');
                            }
                        }

                        teacherSelect?.addEventListener('change', updatePreview);
                        rateInput?.addEventListener('input', updatePreview);
                    })();
                    </script>
                </form>
            </div>
        </div>

        {{-- Available teachers list --}}
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span>Available Teachers</span>
                <input type="text" id="teacherSearch" class="form-control form-control-sm w-auto" placeholder="Filter by name or subject...">
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0" id="teacherTable">
                        <thead class="table-light"><tr><th>Name</th><th>Teacher Code</th><th>Subjects</th><th>Qualifications</th><th>Availability</th></tr></thead>
                        <tbody>
                        @foreach($teachers as $t)
                        <tr class="teacher-row"
                            data-name="{{ strtolower($t->name) }}"
                            data-subjects="{{ strtolower(implode(' ', $t->teacherProfile?->subjects ?? [])) }}">
                            <td>{{ $t->name }}</td>
                            <td><code>{{ $t->teacherProfile?->teacher_code ?? '—' }}</code></td>
                            <td>{{ implode(', ', $t->teacherProfile?->subjects ?? []) ?: '—' }}</td>
                            <td>{{ $t->teacherProfile?->qualifications ?? '—' }}</td>
                            <td class="small text-muted">
                                @php
                                    $avail = collect($t->teacherProfile?->availability ?? [])
                                        ->filter(fn($slots) => count($slots))
                                        ->keys()->implode(', ');
                                @endphp
                                {{ $avail ?: '—' }}
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <script>
        document.getElementById('teacherSearch')?.addEventListener('input', function() {
            const q = this.value.toLowerCase();
            document.querySelectorAll('.teacher-row').forEach(row => {
                const match = row.dataset.name.includes(q) || row.dataset.subjects.includes(q);
                row.style.display = match ? '' : 'none';
            });
        });
        </script>
    </div>
    @endif
</div>
@endsection
