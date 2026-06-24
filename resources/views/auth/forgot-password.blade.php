@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('content')
<p class="text-muted small mb-3">Forgot your password? No problem. Just enter your email and we'll send you a reset link.</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label fw-medium">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    @if(session('status'))
    <div class="alert alert-success d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i> {{ session('status') }}</div>
    @endif
    <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-paper-plane me-2"></i> Send Reset Link
    </button>
    <p class="text-center mt-3 small">
        <a href="{{ route('login') }}" class="text-decoration-none"><i class="fas fa-arrow-left me-1"></i>Back to login</a>
    </p>
</form>
@endsection
