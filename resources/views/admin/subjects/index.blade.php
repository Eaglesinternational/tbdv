@extends('layouts.app')
@section('title', 'Manage Subjects')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">📚 Manage Subjects</h4>
    <button class="btn btn-primary btn-sm mt-4" style="background:#1a3c6e;border-color:#1a3c6e;" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
        + Add Subject
    </button>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@php $grouped = $subjects->getCollection()->groupBy('level_group'); @endphp

<div class="accordion" id="subjectAccordion">
@foreach(\App\Models\Subject::LEVEL_GROUPS as $groupKey => $groupLabel)
    @if($grouped->has($groupKey))
    @php $groupSubjects = $grouped[$groupKey]; $collapseId = 'collapse-' . $groupKey; @endphp
    <div class="card border-0 shadow-sm mb-2">
        <div class="card-header bg-white d-flex justify-content-between align-items-center"
             style="cursor:pointer;" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}">
            <span class="fw-bold" style="color:#1a3c6e;">{{ $groupLabel }}</span>
            <span class="badge bg-secondary">{{ $groupSubjects->count() }}</span>
        </div>
        <div id="{{ $collapseId }}" class="collapse">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Stream</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($groupSubjects as $subject)
                <tr>
                    <td class="fw-semibold">{{ $subject->name }}</td>
                    <td>
                        @if($subject->stream !== 'general')
                        <span class="badge bg-info text-dark">{{ \App\Models\Subject::STREAMS[$subject->stream] }}</span>
                        @else
                        <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $subject->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $subject->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-secondary"
                            data-bs-toggle="modal" data-bs-target="#editSubject{{ $subject->id }}">Edit</button>
                        <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" class="d-inline"
                              onsubmit="return confirm('Delete this subject?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>

                {{-- Edit Modal --}}
                <div class="modal fade" id="editSubject{{ $subject->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('admin.subjects.update', $subject) }}">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Subject</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Subject Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $subject->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Level Group</label>
                                        <select name="level_group" class="form-select edit-level-select" required>
                                            @foreach(\App\Models\Subject::LEVEL_GROUPS as $val => $label)
                                            <option value="{{ $val }}" {{ $subject->level_group === $val ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 stream-field {{ $subject->level_group !== 'senior_secondary' ? 'd-none' : '' }}">
                                        <label class="form-label fw-semibold">Stream (Senior Secondary only)</label>
                                        <select name="stream" class="form-select">
                                            @foreach(\App\Models\Subject::STREAMS as $val => $label)
                                            <option value="{{ $val }}" {{ $subject->stream === $val ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active{{ $subject->id }}" {{ $subject->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active{{ $subject->id }}">Active</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
@endforeach
</div>

{{ $subjects->links() }}

{{-- Add Subject Modal --}}
<div class="modal fade" id="addSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.subjects.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Mathematics" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Level Group</label>
                        <select name="level_group" class="form-select" id="addLevelGroup" required>
                            <option value="">— Select level —</option>
                            @foreach(\App\Models\Subject::LEVEL_GROUPS as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3 d-none" id="addStreamField">
                        <label class="form-label fw-semibold">Stream (Senior Secondary only)</label>
                        <select name="stream" class="form-select">
                            @foreach(\App\Models\Subject::STREAMS as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Add Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('addLevelGroup').addEventListener('change', function () {
    document.getElementById('addStreamField').classList.toggle('d-none', this.value !== 'senior_secondary');
});
document.querySelectorAll('.edit-level-select').forEach(function (sel) {
    sel.addEventListener('change', function () {
        const streamField = this.closest('form').querySelector('.stream-field');
        streamField.classList.toggle('d-none', this.value !== 'senior_secondary');
    });
});
</script>
@endsection
