@extends('layouts.guest')
@section('title', 'Confirm Password')
@section('content')
<p class="text-muted small mb-3">This is a secure area. Please confirm your password before continuing.</p>
<form method="POST" action="{{ route('password.confirm') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-medium">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Enter your password" required autofocus>
        </div>
        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-check me-2"></i>Confirm</button>
</form>
@endsection
