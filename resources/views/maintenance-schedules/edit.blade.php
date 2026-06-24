@extends('layouts.app')
@section('title', 'Edit Schedule')
@section('page-title', 'Edit Schedule')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance', 'route' => 'maintenance-schedules.index'], ['label' => 'Schedules', 'route' => 'maintenance-schedules.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Schedule</span></div>
        <div class="card-body">
            <form action="{{ route('maintenance-schedules.update', $schedule->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id', $schedule->equipment_id) == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('scheduled_date') is-invalid @enderror" id="scheduled_date" name="scheduled_date" value="{{ old('scheduled_date', $schedule->scheduled_date ? \Carbon\Carbon::parse($schedule->scheduled_date)->format('Y-m-d') : '') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Scheduled Date <span class="text-danger">*</span></label>
                            @error('scheduled_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="maintenance_type" class="form-select @error('maintenance_type') is-invalid @enderror" id="maintenance_type" required>
                                <option value="preventive" {{ old('maintenance_type', $schedule->maintenance_type) == 'preventive' ? 'selected' : '' }}>Preventive</option>
                                <option value="corrective" {{ old('maintenance_type', $schedule->maintenance_type) == 'corrective' ? 'selected' : '' }}>Corrective</option>
                                <option value="predictive" {{ old('maintenance_type', $schedule->maintenance_type) == 'predictive' ? 'selected' : '' }}>Predictive</option>
                            </select>
                            <label><i class="fas fa-tools me-2 text-muted"></i>Maintenance Type <span class="text-danger">*</span></label>
                            @error('maintenance_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="frequency" class="form-select" id="frequency">
                                <option value="">Select</option>
                                <option value="once" {{ old('frequency', $schedule->frequency) == 'once' ? 'selected' : '' }}>Once</option>
                                <option value="daily" {{ old('frequency', $schedule->frequency) == 'daily' ? 'selected' : '' }}>Daily</option>
                                <option value="weekly" {{ old('frequency', $schedule->frequency) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                <option value="monthly" {{ old('frequency', $schedule->frequency) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                <option value="quarterly" {{ old('frequency', $schedule->frequency) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                <option value="yearly" {{ old('frequency', $schedule->frequency) == 'yearly' ? 'selected' : '' }}>Yearly</option>
                            </select>
                            <label><i class="fas fa-sync me-2 text-muted"></i>Frequency</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="assigned_technician" name="assigned_technician" value="{{ old('assigned_technician', $schedule->assigned_technician) }}" placeholder="Assigned Technician">
                            <label><i class="fas fa-user-cog me-2 text-muted"></i>Assigned Technician</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks" style="height:100px">{{ old('remarks', $schedule->remarks) }}</textarea>
                            <label><i class="fas fa-comment me-2 text-muted"></i>Remarks</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('maintenance-schedules.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
