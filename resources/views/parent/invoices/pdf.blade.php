<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #222; }
        .header { background: #1a3c6e; color: #fff; padding: 20px; margin-bottom: 24px; }
        .header h1 { margin: 0; font-size: 22px; }
        .header p { margin: 4px 0 0; font-size: 12px; opacity: 0.8; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { background: #f0f4ff; text-align: left; padding: 8px 10px; font-size: 12px; }
        td { padding: 8px 10px; border-bottom: 1px solid #eee; }
        .total { font-size: 16px; font-weight: bold; text-align: right; margin-top: 16px; }
        .footer { margin-top: 40px; font-size: 11px; color: #888; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎓 Tonybede Destiny Builders Venture</h1>
        <p>Invoice #{{ $invoice->invoice_number }}</p>
    </div>

    <table>
        <tr><th>Field</th><th>Details</th></tr>
        <tr><td>Invoice Number</td><td>{{ $invoice->invoice_number }}</td></tr>
        <tr><td>Date Issued</td><td>{{ $invoice->issued_at?->format('d M Y') }}</td></tr>
        <tr><td>Parent</td><td>{{ $invoice->payment->parent->name }}</td></tr>
        <tr><td>Subject</td><td>{{ $invoice->payment->assignment->request->subject ?? 'N/A' }}</td></tr>
        <tr><td>Payment Gateway</td><td>{{ ucfirst($invoice->payment->gateway) }}</td></tr>
        <tr><td>Status</td><td>{{ ucfirst($invoice->payment->status) }}</td></tr>
    </table>

    <div class="total">
        Total: {{ $invoice->payment->currency }} {{ number_format($invoice->payment->amount, 2) }}
    </div>

    <div class="footer">
        Thank you for your payment. This is a computer-generated invoice.
    </div>
</body>
</html>
