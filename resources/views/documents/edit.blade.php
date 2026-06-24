@extends('layouts.app')
@section('title', 'Edit Document')
@section('page-title', 'Edit Document')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Records', 'route' => 'documents.index'], ['label' => 'Documents', 'route' => 'documents.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Document</span></div>
        <div class="card-body">
            <form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id', $document->equipment_id) == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="document_type" class="form-select @error('document_type') is-invalid @enderror" id="document_type" required>
                                <option value="">Select Type</option>
                                <option value="manual" {{ old('document_type', $document->document_type) == 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="invoice" {{ old('document_type', $document->document_type) == 'invoice' ? 'selected' : '' }}>Invoice</option>
                                <option value="warranty" {{ old('document_type', $document->document_type) == 'warranty' ? 'selected' : '' }}>Warranty</option>
                                <option value="certificate" {{ old('document_type', $document->document_type) == 'certificate' ? 'selected' : '' }}>Certificate</option>
                                <option value="other" {{ old('document_type', $document->document_type) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            <label><i class="fas fa-file-alt me-2 text-muted"></i>Document Type <span class="text-danger">*</span></label>
                            @error('document_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('document_name') is-invalid @enderror" id="document_name" name="document_name" value="{{ old('document_name', $document->document_name) }}" placeholder="Document Name" required>
                            <label><i class="fas fa-tag me-2 text-muted"></i>Document Name <span class="text-danger">*</span></label>
                            @error('document_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted small"><i class="fas fa-upload me-1"></i>Replace File</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                            @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($document->file_path)<div class="mt-1"><a href="{{ Storage::url($document->file_path) }}" target="_blank" class="text-decoration-none small"><i class="fas fa-external-link-alt me-1"></i>View current file</a></div>@endif
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
