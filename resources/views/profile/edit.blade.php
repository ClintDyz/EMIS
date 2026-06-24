@extends('layouts.app')
@section('title', 'Profile')
@section('page-title', 'Profile')
@section('breadcrumb')
    @include('partials.breadcrumb', ['crumbs' => [['label' => 'System'], ['label' => 'Profile']]])
@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-5">
                <div class="mb-3">
                    <div style="width:80px;height:80px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:2rem;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <h5 class="fw-bold">{{ Auth::user()->full_name }}</h5>
                <p class="text-muted small mb-0">{{ Auth::user()->email }}</p>
                <p class="text-muted small">{{ Auth::user()->position ?? 'Staff' }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-user-edit me-2 text-primary"></i>Profile Information</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" placeholder="First Name" required>
                                <label><i class="fas fa-user me-2 text-muted"></i>First Name</label>
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" placeholder="Last Name" required>
                                <label><i class="fas fa-user me-2 text-muted"></i>Last Name</label>
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Email" required>
                                <label><i class="fas fa-envelope me-2 text-muted"></i>Email Address</label>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4"><i class="fas fa-save me-1"></i>Save Changes</button>
                </form>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-header">
                <span><i class="fas fa-key me-2 text-primary"></i>Change Password</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" placeholder="Current Password" required>
                                <label><i class="fas fa-lock me-2 text-muted"></i>Current Password</label>
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="new_password" name="password" placeholder="New Password" required>
                                <label><i class="fas fa-key me-2 text-muted"></i>New Password</label>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                                <label><i class="fas fa-check-circle me-2 text-muted"></i>Confirm Password</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4"><i class="fas fa-save me-1"></i>Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
