@extends('layouts.app')
@section('title', 'Sign In')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-body p-4">
                <h4 class="fw-bold text-center mb-4" style="color:#1a3c6e;">Welcome Back</h4>

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <button type="submit" id="loginBtn" class="btn btn-primary w-100" style="background:#1a3c6e;border-color:#1a3c6e;">
                        Sign In
                    </button>
                </form>

                <p class="text-center mt-3 mb-0 small">
                    Don't have an account? <a href="{{ route('register') }}">Sign up here</a>
                </p>
                <p class="text-center mt-2 mb-0 small">
                    <a href="{{ route('password.request') }}">Forgot your password?</a>
                </p>
                <p class="text-center mt-2 mb-0 small">
                    <a href="{{ route('home') }}">← Back to Home</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
