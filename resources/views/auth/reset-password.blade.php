@extends('layouts.guest')
@section('title', 'Reset Password')
@section('content')
<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div class="mb-3">
        <label class="form-label fw-medium">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $request->email) }}" placeholder="you@example.com" required readonly>
        </div>
        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label fw-medium">New Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Min. 8 characters" required>
        </div>
        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label fw-medium">Confirm Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
            <input type="password" class="form-control" name="password_confirmation" placeholder="Repeat password" required>
        </div>
    </div>
    <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-key me-2"></i> Reset Password
    </button>
</form>
@endsection
