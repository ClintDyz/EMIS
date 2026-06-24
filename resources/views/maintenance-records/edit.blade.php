@extends('layouts.app')
@section('title', 'Edit Maintenance Record')
@section('page-title', 'Edit Maintenance Record')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance', 'route' => 'maintenance-records.index'], ['label' => 'Records', 'route' => 'maintenance-records.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-10">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Maintenance Record</span></div>
        <div class="card-body">
            <form action="{{ route('maintenance-records.update', $record->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id', $record->equipment_id) == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('maintenance_date') is-invalid @enderror" id="maintenance_date" name="maintenance_date" value="{{ old('maintenance_date', $record->maintenance_date ? \Carbon\Carbon::parse($record->maintenance_date)->format('Y-m-d') : '') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Maintenance Date <span class="text-danger">*</span></label>
                            @error('maintenance_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="maintenance_type" class="form-select @error('maintenance_type') is-invalid @enderror" id="maintenance_type" required>
                                <option value="preventive" {{ old('maintenance_type', $record->maintenance_type) == 'preventive' ? 'selected' : '' }}>Preventive</option>
                                <option value="corrective" {{ old('maintenance_type', $record->maintenance_type) == 'corrective' ? 'selected' : '' }}>Corrective</option>
                                <option value="predictive" {{ old('maintenance_type', $record->maintenance_type) == 'predictive' ? 'selected' : '' }}>Predictive</option>
                            </select>
                            <label><i class="fas fa-tools me-2 text-muted"></i>Maintenance Type <span class="text-danger">*</span></label>
                            @error('maintenance_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('technician') is-invalid @enderror" id="technician" name="technician" value="{{ old('technician', $record->technician) }}" placeholder="Technician" required>
                            <label><i class="fas fa-user-cog me-2 text-muted"></i>Technician <span class="text-danger">*</span></label>
                            @error('technician')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" step="0.01" class="form-control" id="cost" name="cost" value="{{ old('cost', $record->cost) }}" placeholder="Cost">
                            <label><i class="fas fa-money-bill me-2 text-muted"></i>Cost (₱)</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control" id="next_schedule" name="next_schedule" value="{{ old('next_schedule', $record->next_schedule ? \Carbon\Carbon::parse($record->next_schedule)->format('Y-m-d') : '') }}">
                            <label><i class="fas fa-calendar-alt me-2 text-muted"></i>Next Schedule</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted small"><i class="fas fa-paperclip me-1"></i>Replace Attachment</label>
                            <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror">
                            @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($record->attachment_path)<div class="mt-1"><a href="{{ Storage::url($record->attachment_path) }}" target="_blank" class="text-decoration-none small"><i class="fas fa-external-link-alt me-1"></i>View current</a></div>@endif
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="findings" name="findings" placeholder="Findings" style="height:80px">{{ old('findings', $record->findings) }}</textarea>
                            <label><i class="fas fa-search me-2 text-muted"></i>Findings</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="action_taken" name="action_taken" placeholder="Action Taken" style="height:80px">{{ old('action_taken', $record->action_taken) }}</textarea>
                            <label><i class="fas fa-wrench me-2 text-muted"></i>Action Taken</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks" style="height:60px">{{ old('remarks', $record->remarks) }}</textarea>
                            <label><i class="fas fa-comment me-2 text-muted"></i>Remarks</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('maintenance-records.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
