@extends('layouts.app')
@section('title', 'AI Assistant')
@section('content')
@php use Illuminate\Support\Str; @endphp

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">🤖 AI Assistant</h4>
            @if(count($history))
            <form method="POST" action="{{ route('ai.index') }}">
                @csrf
                <input type="hidden" name="clear" value="1">
                <button class="btn btn-outline-secondary btn-sm">🗑 Clear History</button>
            </form>
            @endif
        </div>

        {{-- Conversation history --}}
        @if(count($history))
        <div class="d-flex flex-column gap-3 mb-4" id="chatHistory">
            @foreach($history as $turn)
            {{-- User bubble --}}
            <div class="d-flex justify-content-end">
                <div class="px-3 py-2 rounded-3 text-white small" style="background:#1a3c6e; max-width:80%;">
                    {{ $turn['prompt'] }}
                </div>
            </div>
            {{-- AI bubble --}}
            <div class="d-flex justify-content-start">
                <div class="px-3 py-2 rounded-3 bg-light border small ai-response" style="max-width:90%;">
                    {!! Str::markdown(e($turn['reply'])) !!}
                </div>
            </div>
            @endforeach

            {{-- Latest reply if just submitted --}}
            @if($reply && !in_array($reply, array_column($history, 'reply')))
            <div class="d-flex justify-content-end">
                <div class="px-3 py-2 rounded-3 text-white small" style="background:#1a3c6e; max-width:80%;">
                    {{ $prompt }}
                </div>
            </div>
            <div class="d-flex justify-content-start">
                <div class="px-3 py-2 rounded-3 bg-light border small ai-response" style="max-width:90%;">
                    {!! Str::markdown(e($reply)) !!}
                </div>
            </div>
            @endif
        </div>
        @elseif($reply)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Response</div>
            <div class="card-body ai-response">
                {!! Str::markdown(e($reply)) !!}
            </div>
        </div>
        @endif

        {{-- Input form --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @if(!count($history))
                <p class="text-muted mb-3 small">Ask for lesson ideas, parent summaries, study help, or class planning support. Your conversation is remembered during this session.</p>
                @endif
                <form method="POST" action="{{ route('ai.index') }}" id="aiForm">
                    @csrf
                    <div class="input-group">
                        <textarea name="prompt" class="form-control" rows="2" required
                            placeholder="Ask anything about education, lessons, or tutoring..."
                            id="aiPrompt">{{ old('prompt') }}</textarea>
                        <button class="btn btn-primary px-4" style="background:#1a3c6e;border-color:#1a3c6e;" id="aiSubmit">
                            Send ➤
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<style>
.ai-response { line-height:1.65; }
.ai-response h1,.ai-response h2,.ai-response h3,.ai-response h4 { color:#1a3c6e; margin-top:.75rem; margin-bottom:.4rem; }
.ai-response p { margin-bottom:.6rem; }
.ai-response ul,.ai-response ol { padding-left:1.25rem; margin-bottom:.6rem; }
.ai-response table { width:100%; margin:.75rem 0; }
.ai-response pre { background:#f4f6f9; padding:.75rem; border-radius:6px; font-size:13px; }
</style>

<script>
// Scroll to bottom of history on load
document.addEventListener('DOMContentLoaded', () => {
    const h = document.getElementById('chatHistory');
    if (h) h.scrollIntoView({ behavior: 'smooth', block: 'end' });

    // Ctrl+Enter submits
    document.getElementById('aiPrompt')?.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            document.getElementById('aiForm').submit();
        }
    });
});
</script>
@endsection
