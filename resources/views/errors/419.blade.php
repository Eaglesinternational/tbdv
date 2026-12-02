@extends('layouts.app')
@section('title', 'Session Expired')
@section('content')
<div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height:60vh;">
    <div style="font-size:64px;">⏳</div>
    <h3 class="fw-bold mt-3" style="color:#1a3c6e;">Session Expired</h3>
    <p class="text-muted mb-4">Your session timed out. Please go back and try again.</p>
    <a href="javascript:history.back()" class="btn btn-primary" style="background:#1a3c6e;border-color:#1a3c6e;">← Go Back</a>
</div>
@endsection
