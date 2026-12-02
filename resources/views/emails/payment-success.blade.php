@extends('emails.layout')
@section('email_body')
<h2>Payment Confirmed ✅</h2>
@if($recipientRole === 'parent')
<p>Hi <strong>{{ $payment->parent->name }}</strong>, your payment has been received successfully.</p>
@else
<p>Hi <strong>{{ $payment->assignment->teacher->name }}</strong>, a payment has been made for your tutoring session.</p>
@endif
<table class="info">
    <tr><td>Subject</td><td>{{ $payment->assignment->request->subject }}</td></tr>
    <tr><td>Student</td><td>{{ $payment->assignment->request->student->name }}</td></tr>
    <tr><td>Amount</td><td>${{ number_format($payment->amount, 2) }}</td></tr>
    <tr><td>Gateway</td><td>{{ ucfirst($payment->gateway) }}</td></tr>
    <tr><td>Date</td><td>{{ $payment->paid_at?->format('d F Y, h:i A') }}</td></tr>
    <tr><td>Reference</td><td>{{ $payment->gateway_ref }}</td></tr>
</table>
@if($recipientRole === 'parent')
<p>You can download your invoice from your payments page.</p>
<a href="{{ config('app.url') }}/parent/payments" class="btn">View Payments</a>
@endif
@endsection
