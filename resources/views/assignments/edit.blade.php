@extends('layouts.app')
@section('title', 'Edit Assignment')
@section('page-title', 'Edit Assignment')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions', 'route' => 'assignments.index'], ['label' => 'Assignments', 'route' => 'assignments.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Assignment</span></div>
        <div class="card-body">
            <form action="{{ route('assignments.update', $assignment->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id', $assignment->equipment_id) == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control @error('assigned_to') is-invalid @enderror" id="assigned_to" name="assigned_to" value="{{ old('assigned_to', $assignment->assigned_to) }}" placeholder="Assigned To" required>
                            <label><i class="fas fa-user me-2 text-muted"></i>Assigned To <span class="text-danger">*</span></label>
                            @error('assigned_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('assigned_date') is-invalid @enderror" id="assigned_date" name="assigned_date" value="{{ old('assigned_date', $assignment->assigned_date ? \Carbon\Carbon::parse($assignment->assigned_date)->format('Y-m-d') : '') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Date Assigned <span class="text-danger">*</span></label>
                            @error('assigned_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks" style="height:100px">{{ old('remarks', $assignment->remarks) }}</textarea>
                            <label><i class="fas fa-comment me-2 text-muted"></i>Remarks</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
