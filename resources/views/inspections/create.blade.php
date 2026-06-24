@extends('layouts.app')
@section('title', 'Create Inspection')
@section('page-title', 'Create Inspection')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Quality', 'route' => 'inspections.index'], ['label' => 'Inspections', 'route' => 'inspections.index'], ['label' => 'Create']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-plus-circle me-2 text-primary"></i>New Inspection</span></div>
        <div class="card-body">
            <form action="{{ route('inspections.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id') == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('inspection_date') is-invalid @enderror" id="inspection_date" name="inspection_date" value="{{ old('inspection_date') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Inspection Date <span class="text-danger">*</span></label>
                            @error('inspection_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="inspected_by" name="inspected_by" value="{{ old('inspected_by') }}" placeholder="Inspected By">
                            <label><i class="fas fa-user me-2 text-muted"></i>Inspected By</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="result" class="form-select @error('result') is-invalid @enderror" id="result" required>
                                <option value="">Select Result</option>
                                <option value="pass" {{ old('result') == 'pass' ? 'selected' : '' }}>Pass</option>
                                <option value="fail" {{ old('result') == 'fail' ? 'selected' : '' }}>Fail</option>
                                <option value="conditional" {{ old('result') == 'conditional' ? 'selected' : '' }}>Conditional</option>
                            </select>
                            <label><i class="fas fa-check-circle me-2 text-muted"></i>Result <span class="text-danger">*</span></label>
                            @error('result')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks" style="height:100px">{{ old('remarks') }}</textarea>
                            <label><i class="fas fa-comment me-2 text-muted"></i>Remarks</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button>
                    <a href="{{ route('inspections.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
