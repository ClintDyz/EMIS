@extends('layouts.app')
@section('title', 'Edit Repair')
@section('page-title', 'Edit Repair')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance', 'route' => 'repairs.index'], ['label' => 'Repairs', 'route' => 'repairs.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Repair</span></div>
        <div class="card-body">
            <form action="{{ route('repairs.update', $repair->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id', $repair->equipment_id) == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('repair_date') is-invalid @enderror" id="repair_date" name="repair_date" value="{{ old('repair_date', $repair->repair_date ? \Carbon\Carbon::parse($repair->repair_date)->format('Y-m-d') : '') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Repair Date <span class="text-danger">*</span></label>
                            @error('repair_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="repaired_by" name="repaired_by" value="{{ old('repaired_by', $repair->repaired_by) }}" placeholder="Repaired By">
                            <label><i class="fas fa-user-cog me-2 text-muted"></i>Repaired By</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" step="0.01" class="form-control @error('cost') is-invalid @enderror" id="cost" name="cost" value="{{ old('cost', $repair->cost) }}" placeholder="Cost">
                            <label><i class="fas fa-money-bill me-2 text-muted"></i>Cost (₱)</label>
                            @error('cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="status" class="form-select" id="status">
                                <option value="pending" {{ old('status', $repair->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in-progress" {{ old('status', $repair->status) == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', $repair->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            <label><i class="fas fa-info-circle me-2 text-muted"></i>Status</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="description" name="description" placeholder="Description" style="height:100px">{{ old('description', $repair->description) }}</textarea>
                            <label><i class="fas fa-align-left me-2 text-muted"></i>Description</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('repairs.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
