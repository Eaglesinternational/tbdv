@extends('layouts.app')
@section('title', 'My Earnings')
@section('content')

<h4 class="fw-bold mb-4 mt-4" style="color:#1a3c6e;">💰 My Earnings</h4>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Total Earned</div><div class="fs-5 fw-bold text-success">${{ number_format($stats['total_earned'],2) }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Pending Payout</div><div class="fs-5 fw-bold text-warning">${{ number_format($stats['pending'],2) }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Completed Payouts</div><div class="fs-5 fw-bold text-primary">{{ $stats['completed'] }}</div></div>
        </div>
    </div>
</div>

@if($payouts->isEmpty())
<div class="card border-0 shadow-sm text-center py-5">
    <div style="font-size:56px;">💰</div>
    <h5 class="fw-bold mt-3">No earnings yet</h5>
    <p class="text-muted">Earnings will appear here once parents make payments for your sessions.</p>
</div>
@else
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Subject</th><th>Amount</th><th>Method</th><th>Status</th><th>Reference</th><th>Date</th></tr>
                </thead>
                <tbody>
                @foreach($payouts as $payout)
                <tr>
                    <td>{{ $payout->id }}</td>
                    <td>{{ $payout->payment->assignment->request->subject }}</td>
                    <td class="fw-bold">${{ number_format($payout->amount,2) }}</td>
                    <td><span class="badge bg-info text-dark">{{ ucwords(str_replace('_',' ',$payout->method)) }}</span></td>
                    <td>
                        <span class="badge {{ match($payout->status) {
                            'completed'  => 'bg-success',
                            'processing' => 'bg-primary',
                            'failed'     => 'bg-danger',
                            default      => 'bg-warning text-dark'
                        } }}">{{ ucfirst($payout->status) }}</span>
                    </td>
                    <td><code class="small">{{ $payout->reference ?? '—' }}</code></td>
                    <td>{{ $payout->processed_at?->format('d M Y') ?? $payout->created_at->format('d M Y') }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
