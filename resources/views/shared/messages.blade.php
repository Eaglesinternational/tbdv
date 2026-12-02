@extends('layouts.app')
@section('title', 'Messages')
@section('content')

<h4 class="fw-bold mb-4 mt-4" style="color:#1a3c6e;">💬 Messages</h4>

<div class="row g-0 messages-shell {{ isset($conversation) ? 'has-active-conversation' : '' }}" style="height:calc(100vh - 180px); min-height:500px; overflow:hidden; align-items:stretch;">

    {{-- Conversation list --}}
    <div class="col-md-4 border-end h-100 messages-list" style="overflow-y:auto; min-height:0;">
        @forelse($conversations as $conv)
        @php $isActive = isset($conversation) && $conversation->id === $conv->id; @endphp
        <a href="{{ route('messages.show', $conv) }}"
           class="d-flex align-items-start gap-3 p-3 text-decoration-none border-bottom {{ $isActive ? 'bg-primary bg-opacity-10' : 'bg-white' }} hover-bg">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                 style="width:42px;height:42px;font-size:16px;">
                {{ strtoupper(substr($conv->title ?? 'C', 0, 1)) }}
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="fw-semibold small text-dark text-truncate">{{ $conv->title ?? 'Conversation' }}</div>
                <div class="text-muted small text-truncate">
                    {{ $conv->latestMessage?->body ?? 'No messages yet' }}
                </div>
            </div>
            <div class="text-muted" style="font-size:10px; white-space:nowrap;">
                {{ $conv->latestMessage?->created_at->diffForHumans(null, true) }}
            </div>
        </a>
        @empty
        <div class="text-center text-muted py-5 px-3">
            <div class="fs-1">💬</div>
            <p class="small mt-2">No conversations yet. Conversations are created when a teacher is assigned to a tutor request.</p>
        </div>
        @endforelse
    </div>

    {{-- Chat window --}}
    <div class="col-md-8 d-flex flex-column bg-white h-100 chat-window" style="min-height:0;">
        @if(isset($conversation))
        {{-- Chat header --}}
        <div class="p-3 border-bottom d-flex align-items-center gap-3">
            <a href="{{ route('messages') }}" class="btn btn-sm btn-outline-secondary d-md-none" aria-label="Back to conversations">←</a>
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                 style="width:38px;height:38px;">
                {{ strtoupper(substr($conversation->title ?? 'C', 0, 1)) }}
            </div>
            <div>
                <div class="fw-bold">{{ $conversation->title }}</div>
                <div class="text-muted small">
                    {{ $conversation->participants->pluck('name')->join(', ') }}
                </div>
            </div>
        </div>

        {{-- Messages --}}
        <div class="flex-grow-1 p-3 overflow-auto" id="chatMessages" data-conversation-id="{{ $conversation->id ?? '' }}" data-sync-url="{{ isset($conversation) ? route('messages.sync', $conversation) : '' }}" style="background:#f8f9fa; min-height:0;">
            @forelse($messages as $msg)
            @php $isMine = $msg->sender_id === auth()->id(); @endphp
            <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }} mb-3 message-item" data-message-id="{{ $msg->id }}">
                <div style="max-width:70%;">
                    @if(!$isMine)
                    <div class="small text-muted mb-1">{{ $msg->sender->name }}</div>
                    @endif
                    <div class="px-3 py-2 rounded-3 {{ $isMine ? 'bg-primary text-white' : 'bg-white border' }}"
                         style="{{ $isMine ? 'background:#1a3c6e!important;' : '' }}">
                        {{ $msg->body }}
                    </div>
                    <div class="small text-muted mt-1 {{ $isMine ? 'text-end' : '' }}">
                        {{ $msg->created_at->format('h:i A') }}
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-5">No messages yet. Say hello! 👋</div>
            @endforelse
        </div>

        {{-- Message input --}}
        <div class="p-3 border-top bg-white">
            <form method="POST" action="{{ route('messages.send', $conversation) }}" class="d-flex gap-2">
                @csrf
                <input type="text" name="body" class="form-control" placeholder="Type a message..." required autocomplete="off">
                <button type="submit" class="btn btn-primary px-3" style="background:#1a3c6e;border-color:#1a3c6e;">Send</button>
            </form>
        </div>

        <script>
            (function () {
                const chat = document.getElementById('chatMessages');
                if (!chat) return;

                const syncUrl = chat.dataset.syncUrl;
                let lastId = Number(chat.querySelector('.message-item:last-child')?.dataset.messageId || 0);
                let isNearBottom = true;

                const scrollToBottom = () => {
                    chat.scrollTop = chat.scrollHeight;
                };

                const renderMessage = (message) => {
                    const wrap = document.createElement('div');
                    wrap.className = `d-flex ${message.is_mine ? 'justify-content-end' : 'justify-content-start'} mb-3 message-item`;
                    wrap.dataset.messageId = message.id;
                    wrap.innerHTML = `
                        <div style="max-width:70%;">
                            ${message.is_mine ? '' : `<div class="small text-muted mb-1">${message.sender_name}</div>`}
                            <div class="px-3 py-2 rounded-3 ${message.is_mine ? 'bg-primary text-white' : 'bg-white border'}" style="${message.is_mine ? 'background:#1a3c6e!important;' : ''}">${escapeHtml(message.body)}</div>
                            <div class="small text-muted mt-1 ${message.is_mine ? 'text-end' : ''}">${message.created_at}</div>
                        </div>
                    `;
                    chat.appendChild(wrap);
                };

                const escapeHtml = (value) => String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');

                chat.addEventListener('scroll', () => {
                    const threshold = 80;
                    isNearBottom = chat.scrollHeight - chat.scrollTop - chat.clientHeight < threshold;
                });

                const syncMessages = async () => {
                    if (!syncUrl) return;
                    try {
                        const response = await fetch(`${syncUrl}?after_id=${lastId}`, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin',
                        });
                        if (!response.ok) return;
                        const data = await response.json();
                        if (data.messages && data.messages.length) {
                            data.messages.forEach(renderMessage);
                            lastId = Number(data.last_id || lastId);
                            if (isNearBottom) scrollToBottom();
                        }
                    } catch (error) {
                        // Silent retry on the next interval.
                    }
                };

                scrollToBottom();
                setInterval(syncMessages, 3000);
            })();
        </script>

        @else
        <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted">
            <div class="fs-1">💬</div>
            <p class="mt-2">Select a conversation to start chatting</p>
        </div>
        @endif
    </div>
</div>

<style>
    .messages-shell {
        min-height: calc(100vh - 180px);
    }

    .messages-shell .col-md-4,
    .messages-shell .col-md-8 {
        min-height: 0;
    }

    @media (max-width: 767.98px) {
        .messages-shell {
            height: calc(100dvh - 170px) !important;
            min-height: 360px !important;
        }

        .messages-shell.has-active-conversation .messages-list {
            display: none;
        }

        .messages-shell.has-active-conversation .chat-window {
            display: flex;
            width: 100%;
        }
    }
</style>
@endsection
