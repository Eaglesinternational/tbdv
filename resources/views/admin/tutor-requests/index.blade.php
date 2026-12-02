@extends('layouts.app')
@section('title', 'Tutor Requests')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-3" style="color:#1a3c6e;">📋 Tutor Requests</h4>
</div>

{{-- Filter bar --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
            <select name="status" class="form-select form-select-sm" style="width:160px;">
                <option value="">All Status</option>
                @foreach(['pending','matched','active','closed'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary btn-sm" style="background:#1a3c6e;border-color:#1a3c6e;">Filter</button>
            <a href="{{ route('admin.tutor-requests.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Parent</th><th>Student</th><th>Subject</th><th>Level</th><th>Pricing</th><th>Status</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->parent->name }}</td>
                    <td>{{ $req->student->name }}</td>
                    <td>{{ $req->subject }}</td>
                    <td>{{ $req->level }}</td>
                    <td><span class="badge bg-info text-dark">{{ str_replace('_',' ', $req->pricing_type) }}</span></td>
                    <td>
                        <span class="badge {{ match($req->status) {
                            'pending' => 'bg-warning text-dark',
                            'matched' => 'bg-primary',
                            'active'  => 'bg-success',
                            default   => 'bg-secondary'
                        } }}">{{ ucfirst($req->status) }}</span>
                    </td>
                    <td>{{ $req->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.tutor-requests.show', $req) }}" class="btn btn-sm btn-outline-primary">
                            {{ $req->status === 'pending' ? '🔗 Match' : '👁 View' }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No tutor requests found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($requests->hasPages())
    <div class="card-footer bg-white">{{ $requests->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
