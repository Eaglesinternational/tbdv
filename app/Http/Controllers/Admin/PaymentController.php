<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Payment;
use App\Models\Payout;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with(['parent', 'assignment.teacher', 'assignment.request', 'payout'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->gateway, fn($q) => $q->where('gateway', $request->gateway))
            ->latest()->paginate(20);

        $stats = [
            'total_received' => Payment::where('status', 'success')->sum('amount'),
            'pending'        => Payment::where('status', 'pending')->count(),
            'total_paid_out' => Payout::where('status', 'completed')->sum('amount'),
            'pending_payout' => Payout::where('status', 'pending')->sum('amount'),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    public function payout(Request $request, Payment $payment)
    {
        abort_if($payment->status !== 'success', 403, 'Can only payout on successful payments.');
        abort_if($payment->payout, 403, 'Payout already exists for this payment.');

        $request->validate([
            'method' => 'required|in:stripe_connect,paystack_transfer,bank_transfer',
        ]);

        $teacher = $payment->assignment->teacher;
        // Teachers receive 70%; the platform retains 30%.
        $payoutAmount = round($payment->amount * config('payments.teacher_share'), 2);

        $payout = Payout::create([
            'teacher_id'  => $teacher->id,
            'payment_id'  => $payment->id,
            'amount'      => $payoutAmount,
            'method'      => $request->method,
            'status'      => 'completed',
            'reference'   => 'PAY-' . strtoupper(uniqid()),
            'processed_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $teacher->id,
            'type'    => 'payout',
            'title'   => 'Payout Processed 💸',
            'body'    => 'Your payout of ' . number_format($payoutAmount, 2) . ' has been processed via ' . ucwords(str_replace('_', ' ', $request->method)) . '.',
            'data'    => ['payout_id' => $payout->id],
        ]);

        return back()->with('success', 'Payout of $' . number_format($payoutAmount, 2) . ' completed for ' . $teacher->name . '.');
    }

    public function markPayoutComplete(Payout $payout)
    {
        $payout->update(['status' => 'completed', 'processed_at' => now()]);
        return back()->with('success', 'Payout marked as completed.');
    }
}
