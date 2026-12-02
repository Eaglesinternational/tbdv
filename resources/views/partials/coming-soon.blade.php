{{-- Usage: @include('partials.coming-soon', ['icon'=>'📋','title'=>'...','desc'=>'...','features'=>[...],'phase'=>'2']) --}}
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm text-center py-5 px-4">
            <div style="font-size:64px;" class="mb-3">{{ $icon ?? '🚧' }}</div>
            <h3 class="fw-bold mb-2" style="color:#1a3c6e;">{{ $title ?? 'Coming Soon' }}</h3>
            <p class="text-muted mb-4">{{ $desc ?? 'This feature is currently under development and will be available soon.' }}</p>

            @if(!empty($features))
            <div class="row g-3 text-start mb-4">
                @foreach($features as $f)
                <div class="col-md-6">
                    <div class="d-flex align-items-start gap-2 p-3 rounded" style="background:#f0f4ff;">
                        <span class="fs-5">{{ $f['icon'] }}</span>
                        <div>
                            <div class="fw-semibold small">{{ $f['title'] }}</div>
                            <div class="text-muted" style="font-size:12px;">{{ $f['desc'] }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <span class="badge bg-warning text-dark px-3 py-2">Phase {{ $phase ?? '2' }} Feature</span>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>
