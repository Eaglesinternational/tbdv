@extends('layouts.app')
@section('title', 'Family Packages')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">👨‍👩‍👧‍👦 Family Packages</h4>
    <button class="btn btn-primary btn-sm mt-4" style="background:#1a3c6e;border-color:#1a3c6e;" data-bs-toggle="modal" data-bs-target="#addPackageModal">
        + Add Package
    </button>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="alert alert-info small">
    Family packages apply a discount when a parent enrolls <strong>3–5 students</strong> under the same assignment.
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Package Name</th>
                    <th>Students</th>
                    <th>Discount</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($packages as $pkg)
                <tr>
                    <td class="fw-semibold">{{ $pkg->name }}</td>
                    <td>{{ $pkg->min_students }}–{{ $pkg->max_students }} students</td>
                    <td><span class="badge bg-success">{{ $pkg->discount_percent }}% off</span></td>
                    <td>
                        <span class="badge {{ $pkg->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $pkg->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-secondary"
                            data-bs-toggle="modal" data-bs-target="#editPkg{{ $pkg->id }}">Edit</button>
                        <form method="POST" action="{{ route('admin.family-packages.destroy', $pkg) }}" class="d-inline"
                              onsubmit="return confirm('Delete this package?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>

                {{-- Edit Modal --}}
                <div class="modal fade" id="editPkg{{ $pkg->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('admin.family-packages.update', $pkg) }}">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Package</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    @include('admin.family-packages._form', ['pkg' => $pkg])
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No packages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add Package Modal --}}
<div class="modal fade" id="addPackageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.family-packages.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Family Package</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('admin.family-packages._form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">Create Package</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
