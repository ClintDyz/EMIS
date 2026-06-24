@extends('layouts.app')
@section('title', 'Edit Office')
@section('page-title', 'Edit Office')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Master Data', 'route' => 'offices.index'], ['label' => 'Offices', 'route' => 'offices.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-edit me-2 text-primary"></i>Edit Office</span>
            </div>
            <div class="card-body">
                <form action="{{ route('offices.update', $office->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('office_name') is-invalid @enderror" id="office_name" name="office_name" value="{{ old('office_name', $office->office_name) }}" placeholder="Office Name" required>
                                <label for="office_name"><i class="fas fa-building me-2 text-muted"></i>Office Name <span class="text-danger">*</span></label>
                                @error('office_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('office_code') is-invalid @enderror" id="office_code" name="office_code" value="{{ old('office_code', $office->office_code) }}" placeholder="Office Code">
                                <label for="office_code"><i class="fas fa-code me-2 text-muted"></i>Office Code</label>
                                @error('office_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                        <a href="{{ route('offices.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
