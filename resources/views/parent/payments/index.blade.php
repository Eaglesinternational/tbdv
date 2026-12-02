@extends('layouts.app')
@section('title', 'My Payments')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">💳 My Payments</h4>
    @if($assignments->isNotEmpty())
    <button class="btn btn-primary btn-sm mt-4" style="background:#1a3c6e;border-color:#1a3c6e;" data-bs-toggle="modal" data-bs-target="#payModal">
        + Make Payment
    </button>
    @endif
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Total Paid</div><div class="fs-5 fw-bold text-success">${{ number_format($stats['total_paid'],2) }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm card-stat">
            <div class="card-body"><div class="small text-muted">Pending</div><div class="fs-5 fw-bold text-warning">{{ $stats['pending'] }}</div></div>
        </div>
    </div>
</div>

@if($payments->isEmpty())
<div class="card border-0 shadow-sm text-center py-5">
    <div style="font-size:56px;">💳</div>
    <h5 class="fw-bold mt-3">No payments yet</h5>
    <p class="text-muted">Once a teacher is assigned, you can make payments here.</p>
</div>
@else
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Subject</th><th>Teacher</th><th>Amount</th><th>Gateway</th><th>Status</th><th>Invoice</th><th>Date</th></tr>
                </thead>
                <tbody>
                @foreach($payments as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->assignment->request->subject }}</td>
                    <td>
                        {{ $p->assignment->teacher->name }}
                        @if($p->assignment->teacher?->teacherProfile?->teacher_code)
                            <div class="small text-muted"><code>{{ $p->assignment->teacher->teacherProfile->teacher_code }}</code></div>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $p->currency === 'NGN' ? '$' : '$' }}{{ number_format($p->amount,2) }}</td>
                    <td><span class="badge {{ $p->gateway === 'flutterwave' ? 'bg-warning text-dark' : 'bg-success' }}">{{ ucfirst($p->gateway) }}</span></td>
                    <td>
                        <span class="badge {{ match($p->status) {
                            'success' => 'bg-success', 'failed' => 'bg-danger', default => 'bg-warning text-dark'
                        } }}">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td>
                        @if($p->invoice)
                            <a href="{{ route('parent.invoices.download', $p->invoice) }}" class="btn btn-outline-secondary btn-sm" title="Download PDF">
                                📄 PDF
                            </a>
                        @else —
                        @endif
                    </td>
                    <td>{{ $p->paid_at?->format('d M Y') ?? $p->created_at->format('d M Y') }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- Make Payment Modal --}}
<div class="modal fade" id="payModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('parent.payments.initiate') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Make a Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Assignment</label>
                        <select name="assignment_id" class="form-select" required>
                            <option value="">— Choose —</option>
                            @foreach($assignments as $a)
                            <option value="{{ $a->id }}">
                                {{ $a->request->subject }} — ${{ number_format($a->flat_rate,2) }} / {{ str_replace('_',' ',$a->pricing_type) }}
                                @if($a->familyPackage) 🏷️ {{ $a->familyPackage->discount_percent }}% family discount applied @endif
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Gateway</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gateway" value="flutterwave" id="gwFlw" checked>
                                <label class="form-check-label" for="gwFlw">🦋 Flutterwave</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gateway" value="paystack" id="gwPaystack">
                                <label class="form-check-label" for="gwPaystack">🏦 Paystack</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-4">Pay Now</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
