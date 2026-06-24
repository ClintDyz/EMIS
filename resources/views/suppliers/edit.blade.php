@extends('layouts.app')
@section('title', 'Edit Supplier')
@section('page-title', 'Edit Supplier')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Master Data', 'route' => 'suppliers.index'], ['label' => 'Suppliers', 'route' => 'suppliers.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Supplier</span></div>
            <div class="card-body">
                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('supplier_name') is-invalid @enderror" id="supplier_name" name="supplier_name" value="{{ old('supplier_name', $supplier->supplier_name) }}" placeholder="Supplier Name" required>
                                <label><i class="fas fa-building me-2 text-muted"></i>Supplier Name <span class="text-danger">*</span></label>
                                @error('supplier_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="contact_person" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" placeholder="Contact Person">
                                <label><i class="fas fa-user me-2 text-muted"></i>Contact Person</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="contact_no" name="contact_no" value="{{ old('contact_no', $supplier->contact_no) }}" placeholder="Contact No">
                                <label><i class="fas fa-phone me-2 text-muted"></i>Contact No</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $supplier->email) }}" placeholder="Email">
                                <label><i class="fas fa-envelope me-2 text-muted"></i>Email</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" id="address" name="address" placeholder="Address" style="height:100px">{{ old('address', $supplier->address) }}</textarea>
                                <label><i class="fas fa-map-marker-alt me-2 text-muted"></i>Address</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
