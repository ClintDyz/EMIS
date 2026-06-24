@extends('layouts.guest')
@section('title', 'Register')
@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-medium">First Name</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name') }}" placeholder="First name">
            </div>
            @error('first_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-medium">Last Name</label>
            <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" placeholder="Last name">
            @error('last_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-medium">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="you@example.com">
        </div>
        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label fw-medium">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Min. 8 characters">
        </div>
        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label fw-medium">Confirm Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
            <input type="password" class="form-control" name="password_confirmation" placeholder="Repeat password">
        </div>
    </div>
    <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-user-plus me-2"></i> Create Account
    </button>
    <p class="text-center mt-3 small">
        Already registered? <a href="{{ route('login') }}" class="text-decoration-none">Sign in</a>
    </p>
</form>
@endsection
