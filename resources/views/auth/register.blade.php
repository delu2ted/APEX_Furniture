@extends('layouts.auth')

@section('title', 'Client Registration')

@section('content')

<div class="text-center mb-4">
    <h3 class="fw-bold" style="color: #123D2A;">Create Your Account</h3>
    <p class="text-muted">Register as an Apex Furniture client.</p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               class="form-control @error('name') is-invalid @enderror"
               required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone"
               value="{{ old('phone') }}"
               class="form-control @error('phone') is-invalid @enderror">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password"
               class="form-control" required>
        @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-4">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation"
               class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success w-100 py-2">
        Create Account
    </button>
</form>

<div class="text-center mt-4">
    <span class="text-muted">Already have an account?</span>
    <a href="{{ route('login') }}" class="text-success fw-semibold">Sign in</a>
</div>

@endsection