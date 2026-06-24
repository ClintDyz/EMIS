@extends('layouts.guest')
@section('title', 'Verify Email')
@section('content')
<p class="text-muted small mb-3">Thanks for signing up! Before getting started, could you verify your email address by clicking the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</p>
@if(session('status') == 'verification-link-sent')
<div class="alert alert-success d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i> A new verification link has been sent to your email.</div>
@endif
<form method="POST" action="{{ route('verification.send') }}" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-primary w-100 mb-2"><i class="fas fa-paper-plane me-2"></i>Resend Verification Email</button>
</form>
<form method="POST" action="{{ route('logout') }}" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-secondary w-100"><i class="fas fa-sign-out-alt me-2"></i>Log Out</button>
</form>
@endsection
