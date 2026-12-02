@extends('layouts.app')
@section('title', 'Notifications')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color:#1a3c6e;">🔔 Notifications</h4>
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button class="btn btn-outline-secondary btn-sm">Mark all as read</button>
    </form>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @forelse($notifications as $notif)
        @php
            $data = $notif->data ?? [];
            $url = '#';
            $user = auth()->user();
            if (!empty($data['session_id'])) {
                $url = $user->isAdmin()
                    ? route('admin.sessions.show', $data['session_id'])
                    : ($user->isTeacher()
                        ? route('teacher.sessions.show', $data['session_id'])
                        : route('parent.sessions.show', $data['session_id']));
            } elseif (!empty($data['payment_id'])) {
                $url = $user->isAdmin() ? route('admin.payments.index') : route('parent.payments.index');
            } elseif (!empty($data['assignment_id'])) {
                $url = $user->isAdmin()
                    ? route('admin.tutor-requests.index')
                    : ($user->isTeacher() ? route('teacher.students.index') : route('parent.tutor-requests.index'));
            } elseif (!empty($data['tutor_request_id'])) {
                $url = $user->isAdmin()
                    ? route('admin.tutor-requests.show', $data['tutor_request_id'])
                    : route('parent.tutor-requests.index');
            } elseif (!empty($data['conversation_id'])) {
                $url = route('messages.show', $data['conversation_id']);
            }
            $icon = match($notif->type) {
                'match'   => '🔗',
                'payout'  => '💰',
                'payment' => '💳',
                'message' => '💬',
                'session' => '🗓️',
                default   => '🔔',
            };
        @endphp
        <a href="{{ $url }}" class="text-decoration-none text-dark">
            <div class="d-flex align-items-start gap-3 p-3 border-bottom {{ $notif->read_at ? '' : 'bg-primary bg-opacity-10' }} hover-bg">
                <div class="fs-4 mt-1">{{ $icon }}</div>
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $notif->title }}</div>
                    <div class="text-muted small">{{ $notif->body }}</div>
                    <div class="text-muted" style="font-size:11px;">{{ $notif->created_at->diffForHumans() }}</div>
                </div>
                @if(!$notif->read_at)
                <span class="badge bg-primary rounded-pill mt-1">New</span>
                @endif
            </div>
        </a>
        @empty
        <div class="text-center text-muted py-5">
            <div class="fs-1">🔔</div>
            <p class="mt-2">No notifications yet.</p>
        </div>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="card-footer bg-white">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
