<?php

namespace App\Mail;

use App\Models\Assignment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TeacherMatched extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Assignment $assignment, public string $recipientRole) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '🔗 Teacher Assigned — ' . $this->assignment->request->subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.teacher-matched');
    }
}
