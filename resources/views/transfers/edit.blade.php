@extends('layouts.app')
@section('title', 'Edit Transfer')
@section('page-title', 'Edit Transfer')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions', 'route' => 'transfers.index'], ['label' => 'Transfers', 'route' => 'transfers.index'], ['label' => 'Edit']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-edit me-2 text-primary"></i>Edit Transfer</span></div>
        <div class="card-body">
            <form action="{{ route('transfers.update', $transfer->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" id="equipment_id" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $eq)<option value="{{ $eq->id }}" {{ old('equipment_id', $transfer->equipment_id) == $eq->id ? 'selected' : '' }}>{{ $eq->equipment_name }} ({{ $eq->equipment_code }})</option>@endforeach
                            </select>
                            <label><i class="fas fa-microchip me-2 text-muted"></i>Equipment <span class="text-danger">*</span></label>
                            @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" class="form-control @error('transfer_date') is-invalid @enderror" id="transfer_date" name="transfer_date" value="{{ old('transfer_date', $transfer->transfer_date ? \Carbon\Carbon::parse($transfer->transfer_date)->format('Y-m-d') : '') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Transfer Date <span class="text-danger">*</span></label>
                            @error('transfer_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="from_office_id" class="form-select @error('from_office_id') is-invalid @enderror" id="from_office_id" required>
                                <option value="">Select Office</option>
                                @foreach($offices as $office)<option value="{{ $office->id }}" {{ old('from_office_id', $transfer->from_office_id) == $office->id ? 'selected' : '' }}>{{ $office->office_name }}</option>@endforeach
                            </select>
                            <label><i class="fas fa-building me-2 text-muted"></i>From Office <span class="text-danger">*</span></label>
                            @error('from_office_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="to_office_id" class="form-select @error('to_office_id') is-invalid @enderror" id="to_office_id" required>
                                <option value="">Select Office</option>
                                @foreach($offices as $office)<option value="{{ $office->id }}" {{ old('to_office_id', $transfer->to_office_id) == $office->id ? 'selected' : '' }}>{{ $office->office_name }}</option>@endforeach
                            </select>
                            <label><i class="fas fa-building me-2 text-muted"></i>To Office <span class="text-danger">*</span></label>
                            @error('to_office_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" id="remarks" name="remarks" placeholder="Remarks" style="height:100px">{{ old('remarks', $transfer->remarks) }}</textarea>
                            <label><i class="fas fa-comment me-2 text-muted"></i>Remarks</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
                    <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
