<?php

namespace App\Mail;

use App\Models\ClassSession;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SessionRejected extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ClassSession $session) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '❌ Session Rejected — ' . $this->session->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.session-rejected');
    }
}
