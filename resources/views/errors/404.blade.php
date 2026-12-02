@extends('layouts.app')
@section('title', 'Page Not Found')
@section('content')
<div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height:60vh;">
    <div style="font-size:64px;">🔍</div>
    <h3 class="fw-bold mt-3" style="color:#1a3c6e;">Page Not Found</h3>
    <p class="text-muted mb-4">The page you're looking for doesn't exist or has been moved.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">← Back to Dashboard</a>
</div>
@endsection
