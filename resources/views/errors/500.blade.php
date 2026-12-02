@extends('layouts.app')
@section('title', 'Server Error')
@section('content')
<div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height:60vh;">
    <div style="font-size:64px;">⚙️</div>
    <h3 class="fw-bold mt-3" style="color:#1a3c6e;">Something Went Wrong</h3>
    <p class="text-muted mb-4">We're experiencing a technical issue. Please try again in a moment.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">← Back to Dashboard</a>
</div>
@endsection
