@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<div class="text-center mb-4">
    <h3 class="fw-bold" style="color: #123D2A;">Welcome Back</h3>
    <p class="text-muted">Sign in to access your dashboard.</p>
</div>

@if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label fw-semibold">Email Address</label>

        <input
            type="email"
            name="email"
            id="email"
            value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="Enter your email"
            required
            autofocus
        >

        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label fw-semibold">Password</label>

        <input
            type="password"
            name="password"
            id="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Enter your password"
            required
        >

        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input
                type="checkbox"
                name="remember"
                id="remember"
                class="form-check-input"
            >
            <label for="remember" class="form-check-label small">
                Remember me
            </label>
        </div>

        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}"
               class="small text-success">
                Forgot password?
            </a>
        @endif
    </div>

    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
        Sign In
    </button>
</form>

@endsection