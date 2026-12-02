@extends('emails.layout')
@section('email_body')
<h2>Session Rejected ❌</h2>
<p>Hi <strong>{{ $session->assignment->teacher->name }}</strong>,</p>
<p>Unfortunately, your session request has been rejected by the admin.</p>
<table class="info">
    <tr><td>Session</td><td>{{ $session->title }}</td></tr>
    <tr><td>Scheduled</td><td>{{ $session->scheduled_at->format('D, d F Y \a\t h:i A') }}</td></tr>
    <tr><td>Reason</td><td>{{ $session->rejection_reason }}</td></tr>
</table>
<p>Please reschedule with a different time or contact the admin for clarification.</p>
<a href="{{ config('app.url') }}/teacher/sessions" class="btn">My Sessions</a>
@endsection
