<?php

namespace App\Jobs;

use App\Mail\PaymentSuccess;
use App\Models\AppNotification;
use App\Models\Payment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendPaymentNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Payment $payment) {}

    public function handle(): void
    {
        $payment = $this->payment->load(['assignment.teacher', 'assignment.request', 'parent']);

        // Notify parent
        AppNotification::create([
            'user_id' => $payment->parent_id,
            'type'    => 'payment',
            'title'   => 'Payment Confirmed ✅',
            'body'    => 'Your payment of ' . $payment->currency . ' ' . number_format($payment->amount, 2) . ' was received.',
            'data'    => ['payment_id' => $payment->id],
        ]);

        // Notify teacher
        if ($payment->assignment?->teacher_id) {
            AppNotification::create([
                'user_id' => $payment->assignment->teacher_id,
                'type'    => 'payment',
                'title'   => 'Payment Received 💰',
                'body'    => 'A payment of ' . $payment->currency . ' ' . number_format($payment->amount, 2) . ' has been made for your assignment.',
                'data'    => ['payment_id' => $payment->id],
            ]);
        }

        // Notify admins
        \App\Models\User::where('role', 'admin')->each(fn ($admin) =>
            AppNotification::create([
                'user_id' => $admin->id,
                'type'    => 'payment_received',
                'title'   => 'Payment Received 💳',
                'body'    => $payment->parent->name . ' made a payment of ' . $payment->currency . ' ' . number_format($payment->amount, 2) . ' for ' . ($payment->assignment->request->subject ?? 'a session') . '.',
                'data'    => ['payment_id' => $payment->id],
            ])
        );

        // Send emails
        Mail::to($payment->parent->email)->queue(new PaymentSuccess($payment, 'parent'));
        if ($payment->assignment?->teacher) {
            Mail::to($payment->assignment->teacher->email)->queue(new PaymentSuccess($payment, 'teacher'));
        }
    }
}
