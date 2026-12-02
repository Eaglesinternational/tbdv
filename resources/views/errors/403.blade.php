@extends('layouts.app')
@section('title', 'Access Denied')
@section('content')
<div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height:60vh;">
    <div style="font-size:64px;">🚫</div>
    <h3 class="fw-bold mt-3" style="color:#1a3c6e;">Access Denied</h3>
    <p class="text-muted mb-4">You don't have permission to view this page.</p>
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">← Go Back</a>
</div>
@endsection
