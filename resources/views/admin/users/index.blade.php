@extends('layouts.app')
@section('title', 'Manage Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0 mt-3" style="color:#1a3c6e;">Manage Users</h4>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name or email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="teacher" {{ request('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                    <option value="parent" {{ request('role') === 'parent' ? 'selected' : '' }}>Parent</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm" style="background:#1a3c6e;border-color:#1a3c6e;">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->phone }}</td>
                    <td><span class="badge badge-role-{{ $u->role }}">{{ ucfirst($u->role) }}</span></td>
                    <td>
                        <span class="badge {{ $u->status === 'active' ? 'bg-success' : ($u->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                            {{ ucfirst($u->status) }}
                        </span>
                    </td>
                    <td>{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.show', $u) }}" class="btn btn-xs btn-outline-secondary btn-sm">View</a>
                        @if($u->status === 'pending')
                        <form method="POST" action="{{ route('admin.users.approve', $u) }}" class="d-inline swal-confirm" data-message="Approve {{ $u->name }}?">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                        </form>
                        @elseif($u->status === 'active')
                        <form method="POST" action="{{ route('admin.users.suspend', $u) }}" class="d-inline swal-confirm" data-message="Suspend {{ $u->name }}?">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning text-dark">Suspend</button>
                        </form>
                        @elseif($u->status === 'suspended')
                        <form method="POST" action="{{ route('admin.users.reactivate', $u) }}" class="d-inline swal-confirm" data-message="Reactivate {{ $u->name }}?">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Reactivate</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white">
        {{ $users->withQueryString()->links() }}
    </div>
    @endif
</div>

<script>
document.querySelectorAll('.swal-confirm').forEach((form) => {
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const message = this.dataset.message || 'Are you sure?';

        Swal.fire({
            title: 'Confirm action',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1a3c6e',
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });
});
</script>
@endsection
