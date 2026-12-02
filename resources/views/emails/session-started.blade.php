@extends('emails.layout')
@section('email_body')
<h2>🔴 Class is Live Now!</h2>
<p>Hi <strong>{{ $session->assignment->request->parent->name }}</strong>,</p>
<p>Your child's class has just started. Join now to monitor the session.</p>
<table class="info">
    <tr><td>Session</td><td>{{ $session->title }}</td></tr>
    <tr><td>Teacher</td><td>{{ $session->assignment->teacher->name }}</td></tr>
    <tr><td>Student</td><td>{{ $session->assignment->request->student->name }}</td></tr>
    <tr><td>Subject</td><td>{{ $session->assignment->request->subject }}</td></tr>
    <tr><td>Started At</td><td>{{ $session->started_at?->format('h:i A') }}</td></tr>
</table>
@if($session->type === 'in_app')
<a href="{{ config('app.url') }}/room/{{ $session->webrtc_room_id }}" class="btn">🎥 Join Live Session</a>
@elseif($session->meeting_link)
<a href="{{ $session->meeting_link }}" class="btn">🔗 Join Meeting</a>
@endif
@endsection
