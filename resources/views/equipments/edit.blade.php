@extends('layouts.app')
@section('title', 'Edit Equipment')
@section('page-title', 'Edit Equipment')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Equipment', 'route' => 'equipments.index'], ['label' => 'All Equipment', 'route' => 'equipments.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<form action="{{ route('equipments.update', $equipment->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <span><i class="fas fa-info-circle me-2 text-primary"></i>Basic Information</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('equipment_name') is-invalid @enderror" id="equipment_name" name="equipment_name" value="{{ old('equipment_name', $equipment->equipment_name) }}" placeholder="Equipment Name" required>
                                <label><i class="fas fa-tag me-2 text-muted"></i>Equipment Name <span class="text-danger">*</span></label>
                                @error('equipment_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('property_no') is-invalid @enderror" id="property_no" name="property_no" value="{{ old('property_no', $equipment->property_no) }}" placeholder="Property No">
                                <label><i class="fas fa-barcode me-2 text-muted"></i>Property No</label>
                                @error('property_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="serial_no" name="serial_no" value="{{ old('serial_no', $equipment->serial_no) }}" placeholder="Serial No">
                                <label><i class="fas fa-microchip me-2 text-muted"></i>Serial No</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $equipment->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                                    @endforeach
                                </select>
                                <label><i class="fas fa-tags me-2 text-muted"></i>Category <span class="text-danger">*</span></label>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="supplier_id" name="supplier_id">
                                    <option value="">Select Supplier</option>
                                    @foreach($suppliers as $sup)
                                    <option value="{{ $sup->id }}" {{ old('supplier_id', $equipment->supplier_id) == $sup->id ? 'selected' : '' }}>{{ $sup->supplier_name }}</option>
                                    @endforeach
                                </select>
                                <label><i class="fas fa-truck me-2 text-muted"></i>Supplier</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="office_id" name="office_id">
                                    <option value="">Select Office</option>
                                    @foreach($offices as $off)
                                    <option value="{{ $off->id }}" {{ old('office_id', $equipment->office_id) == $off->id ? 'selected' : '' }}>{{ $off->office_name }}</option>
                                    @endforeach
                                </select>
                                <label><i class="fas fa-building me-2 text-muted"></i>Office</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <span><i class="fas fa-cogs me-2 text-primary"></i>Specifications</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="brand" name="brand" value="{{ old('brand', $equipment->brand) }}" placeholder="Brand">
                                <label><i class="fas fa-certificate me-2 text-muted"></i>Brand</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="model" name="model" value="{{ old('model', $equipment->model) }}" placeholder="Model">
                                <label><i class="fas fa-cube me-2 text-muted"></i>Model</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" id="specifications" name="specifications" placeholder="Specifications" style="height:100px">{{ old('specifications', $equipment->specifications) }}</textarea>
                                <label><i class="fas fa-list me-2 text-muted"></i>Specifications</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <span><i class="fas fa-calendar me-2 text-primary"></i>Details</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="form-floating">
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="available" {{ old('status', $equipment->status) == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="in_use" {{ old('status', $equipment->status) == 'in_use' ? 'selected' : '' }}>In Use</option>
                                <option value="under_repair" {{ old('status', $equipment->status) == 'under_repair' ? 'selected' : '' }}>Under Repair</option>
                                <option value="for_disposal" {{ old('status', $equipment->status) == 'for_disposal' ? 'selected' : '' }}>For Disposal</option>
                            </select>
                            <label><i class="fas fa-circle me-2 text-muted"></i>Status <span class="text-danger">*</span></label>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-floating">
                            <input type="date" class="form-control" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', $equipment->purchase_date ? $equipment->purchase_date->format('Y-m-d') : '') }}">
                            <label><i class="fas fa-shopping-cart me-2 text-muted"></i>Purchase Date</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-floating">
                            <input type="number" step="0.01" class="form-control" id="acquisition_cost" name="acquisition_cost" value="{{ old('acquisition_cost', $equipment->acquisition_cost) }}" placeholder="0.00">
                            <label><i class="fas fa-dollar-sign me-2 text-muted"></i>Cost (PHP)</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-floating">
                            <input type="date" class="form-control" id="warranty_expiry" name="warranty_expiry" value="{{ old('warranty_expiry', $equipment->warranty_expiry ? $equipment->warranty_expiry->format('Y-m-d') : '') }}">
                            <label><i class="fas fa-shield-alt me-2 text-muted"></i>Warranty Expiry</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-floating">
                            <textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks" style="height:80px">{{ old('remarks', $equipment->remarks) }}</textarea>
                            <label><i class="fas fa-comment me-2 text-muted"></i>Remarks</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Equipment</button>
        <a href="{{ route('equipments.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
    </div>
</form>
@endsection
