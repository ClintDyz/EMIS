@extends('layouts.app')
@section('title', 'Edit Utilization')
@section('page-title', 'Edit Utilization')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Records', 'route' => 'utilizations.index'], ['label' => 'Utilizations', 'route' => 'utilizations.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Utilization</span></div>
        <div class="card-body">
            <form action="{{ route('utilizations.update', $utilization->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id', $utilization->equipment_id) == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', $utilization->date ? \Carbon\Carbon::parse($utilization->date)->format('Y-m-d') : '') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Date <span class="text-danger">*</span></label>
                            @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" step="0.5" class="form-control @error('hours_used') is-invalid @enderror" id="hours_used" name="hours_used" value="{{ old('hours_used', $utilization->hours_used) }}" placeholder="Hours Used" required>
                            <label><i class="fas fa-clock me-2 text-muted"></i>Hours Used <span class="text-danger">*</span></label>
                            @error('hours_used')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="purpose" name="purpose" placeholder="Purpose" style="height:100px">{{ old('purpose', $utilization->purpose) }}</textarea>
                            <label><i class="fas fa-bullseye me-2 text-muted"></i>Purpose</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks" style="height:80px">{{ old('remarks', $utilization->remarks) }}</textarea>
                            <label><i class="fas fa-comment me-2 text-muted"></i>Remarks</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('utilizations.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
