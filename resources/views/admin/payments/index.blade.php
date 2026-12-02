@extends('layouts.app')
@section('title', 'Payments & Payouts')
@section('content')

<h4 class="fw-bold mb-4 mt-4" style="color:#1a3c6e;">💰 Payments & Payouts</h4>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Total Received</div><div class="fs-5 fw-bold text-success">${{ number_format($stats['total_received'],2) }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Pending Payments</div><div class="fs-5 fw-bold text-warning">{{ $stats['pending'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Total Paid Out</div><div class="fs-5 fw-bold text-primary">${{ number_format($stats['total_paid_out'],2) }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Pending Payouts</div><div class="fs-5 fw-bold text-danger">${{ number_format($stats['pending_payout'],2) }}</div></div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
            <select name="status" class="form-select form-select-sm" style="width:140px;">
                <option value="">All Status</option>
                @foreach(['pending','success','failed'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <select name="gateway" class="form-select form-select-sm" style="width:140px;">
                <option value="">All Gateways</option>
                <option value="stripe" {{ request('gateway') === 'stripe' ? 'selected' : '' }}>Stripe</option>
                <option value="paystack" {{ request('gateway') === 'paystack' ? 'selected' : '' }}>Paystack</option>
            </select>
            <button class="btn btn-primary btn-sm" style="background:#1a3c6e;border-color:#1a3c6e;">Filter</button>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Parent</th><th>Teacher</th><th>Subject</th><th>Amount</th><th>Gateway</th><th>Status</th><th>Payout</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $payment->parent->name }}</td>
                    <td>{{ $payment->assignment->teacher->name }}</td>
                    <td>{{ $payment->assignment->request->subject }}</td>
                    <td class="fw-bold">${{ number_format($payment->amount,2) }}</td>
                    <td><span class="badge {{ $payment->gateway === 'stripe' ? 'bg-primary' : 'bg-success' }}">{{ ucfirst($payment->gateway) }}</span></td>
                    <td>
                        <span class="badge {{ match($payment->status) {
                            'success' => 'bg-success', 'failed' => 'bg-danger', default => 'bg-warning text-dark'
                        } }}">{{ ucfirst($payment->status) }}</span>
                    </td>
                    <td>
                        @if($payment->payout)
                            <span class="badge {{ match($payment->payout->status) {
                                'completed' => 'bg-success', 'failed' => 'bg-danger', default => 'bg-warning text-dark'
                            } }}">{{ ucfirst($payment->payout->status) }}</span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>{{ $payment->paid_at?->format('d M Y') ?? $payment->created_at->format('d M Y') }}</td>
                    <td>
                        @if($payment->status === 'success' && !$payment->payout)
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#payoutModal{{ $payment->id }}">
                            💸 Payout
                        </button>
                        {{-- Payout Modal --}}
                        <div class="modal fade" id="payoutModal{{ $payment->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.payments.payout', $payment) }}" class="swal-confirm" data-message="Create a payout for {{ $payment->assignment->teacher->name }}?">
                                        @csrf
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Payout to {{ $payment->assignment->teacher->name }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="small text-muted">Amount: <strong>${{ number_format($payment->amount * config('payments.teacher_share'), 2) }}</strong> ({{ config('payments.teacher_percentage') }}% of ${{ number_format($payment->amount,2) }})</p>
                                            <label class="form-label fw-semibold small">Payout Method</label>
                                            <select name="method" class="form-select form-select-sm" required>
                                                <option value="paystack_transfer">Paystack Transfer</option>
                                                <option value="bank_transfer">Bank Transfer</option>
                                                <option value="stripe_connect">Stripe Connect</option>
                                            </select>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-success btn-sm w-100">Confirm Payout</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @elseif($payment->payout && $payment->payout->status === 'processing')
                        <form method="POST" action="{{ route('admin.payouts.complete', $payment->payout) }}" class="swal-confirm" data-message="Mark this payout as completed?">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">✅ Mark Done</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center text-muted py-4">No payments found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payments->hasPages())
    <div class="card-footer bg-white">{{ $payments->withQueryString()->links() }}</div>
    @endif
</div>

<script>
document.querySelectorAll('.swal-confirm').forEach((form) => {
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        Swal.fire({
            title: 'Confirm action',
            text: this.dataset.message || 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#1a3c6e',
        }).then((result) => {
            if (result.isConfirmed) this.submit();
        });
    });
});
</script>
@endsection
