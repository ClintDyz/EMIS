@extends('layouts.app')
@section('title', 'Edit Category')
@section('page-title', 'Edit Category')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Master Data', 'route' => 'equipment-categories.index'], ['label' => 'Categories', 'route' => 'equipment-categories.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Category</span></div>
        <div class="card-body">
            <form action="{{ route('equipment-categories.update', $category->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <div class="form-floating">
                        <input type="text" class="form-control @error('category_name') is-invalid @enderror" id="category_name" name="category_name" value="{{ old('category_name', $category->category_name) }}" placeholder="Category Name" required>
                        <label><i class="fas fa-tag me-2 text-muted"></i>Category Name <span class="text-danger">*</span></label>
                        @error('category_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-floating">
                        <textarea class="form-control" id="description" name="description" placeholder="Description" style="height:100px">{{ old('description', $category->description) }}</textarea>
                        <label><i class="fas fa-align-left me-2 text-muted"></i>Description</label>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('equipment-categories.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
