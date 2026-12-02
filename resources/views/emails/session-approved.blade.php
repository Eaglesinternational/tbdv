@extends('emails.layout')
@section('email_body')
<h2>Session Approved ✅</h2>
@if($recipientRole === 'teacher')
<p>Your session has been approved by the admin. You can now start it at the scheduled time.</p>
@else
<p>Your child's session has been confirmed by our team.</p>
@endif
<table class="info">
    <tr><td>Session</td><td>{{ $session->title }}</td></tr>
    <tr><td>Teacher</td><td>{{ $session->assignment->teacher->name }}</td></tr>
    <tr><td>Student</td><td>{{ $session->assignment->request->student->name }}</td></tr>
    <tr><td>Subject</td><td>{{ $session->assignment->request->subject }}</td></tr>
    <tr><td>Scheduled</td><td>{{ $session->scheduled_at->format('D, d F Y \a\t h:i A') }}</td></tr>
    <tr><td>Duration</td><td>{{ $session->duration_minutes }} minutes</td></tr>
</table>
@if($recipientRole === 'teacher')
<a href="{{ config('app.url') }}/teacher/sessions/{{ $session->id }}" class="btn">View Session</a>
@else
<a href="{{ config('app.url') }}/parent/sessions/{{ $session->id }}" class="btn">View Session</a>
@endif
@endsection
