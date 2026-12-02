@extends('emails.layout')
@section('email_body')
<h2>🔗 Teacher Assigned!</h2>
@if($recipientRole === 'parent')
<p>Hi <strong>{{ $assignment->request->parent->name }}</strong>,</p>
<p>Great news! A qualified teacher has been assigned to your child's tutoring request.</p>
@else
<p>Hi <strong>{{ $assignment->teacher->name }}</strong>,</p>
<p>You have been assigned a new student. Please review the details below.</p>
@endif
<table class="info">
    <tr><td>Subject</td><td>{{ $assignment->request->subject }}</td></tr>
    <tr><td>Student</td><td>{{ $assignment->request->student->name }}</td></tr>
    <tr><td>Teacher</td><td>{{ $assignment->teacher->name }}</td></tr>
    <tr><td>Rate</td><td>${{ number_format($assignment->flat_rate, 2) }} / {{ str_replace('_', ' ', $assignment->pricing_type) }}</td></tr>
    <tr><td>Matched On</td><td>{{ $assignment->matched_at?->format('d F Y') }}</td></tr>
</table>
@if($recipientRole === 'parent')
<a href="{{ config('app.url') }}/parent/tutor-requests" class="btn">View My Requests</a>
@else
<a href="{{ config('app.url') }}/teacher/students" class="btn">View My Students</a>
@endif
@endsection
