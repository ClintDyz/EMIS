@extends('layouts.app')
@section('title', 'Edit Calibration')
@section('page-title', 'Edit Calibration')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Quality', 'route' => 'calibrations.index'], ['label' => 'Calibrations', 'route' => 'calibrations.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Calibration</span></div>
        <div class="card-body">
            <form action="{{ route('calibrations.update', $calibration->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id', $calibration->equipment_id) == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('calibration_date') is-invalid @enderror" id="calibration_date" name="calibration_date" value="{{ old('calibration_date', $calibration->calibration_date ? \Carbon\Carbon::parse($calibration->calibration_date)->format('Y-m-d') : '') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Calibration Date <span class="text-danger">*</span></label>
                            @error('calibration_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control" id="next_calibration_date" name="next_calibration_date" value="{{ old('next_calibration_date', $calibration->next_calibration_date ? \Carbon\Carbon::parse($calibration->next_calibration_date)->format('Y-m-d') : '') }}">
                            <label><i class="fas fa-calendar-alt me-2 text-muted"></i>Next Calibration Date</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="calibrated_by" name="calibrated_by" value="{{ old('calibrated_by', $calibration->calibrated_by) }}" placeholder="Calibrated By">
                            <label><i class="fas fa-user me-2 text-muted"></i>Calibrated By</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="result" class="form-select @error('result') is-invalid @enderror" id="result" required>
                                <option value="pass" {{ old('result', $calibration->result) == 'pass' ? 'selected' : '' }}>Pass</option>
                                <option value="fail" {{ old('result', $calibration->result) == 'fail' ? 'selected' : '' }}>Fail</option>
                            </select>
                            <label><i class="fas fa-check-circle me-2 text-muted"></i>Result <span class="text-danger">*</span></label>
                            @error('result')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('calibrations.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
