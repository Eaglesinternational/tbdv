<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentSuccess extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Payment $payment, public string $recipientRole) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '💰 Payment Confirmed — ' . $this->payment->assignment->request->subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-success');
    }
}
