@extends('layouts.app')
@section('title', 'Create Disposal')
@section('page-title', 'Create Disposal')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions', 'route' => 'disposals.index'], ['label' => 'Disposals', 'route' => 'disposals.index'], ['label' => 'Create']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-plus-circle me-2 text-primary"></i>New Disposal</span></div>
        <div class="card-body">
            <form action="{{ route('disposals.store') }}" method="POST">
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
                            <input type="date" class="form-control @error('disposal_date') is-invalid @enderror" id="disposal_date" name="disposal_date" value="{{ old('disposal_date') }}" required>
                            <label><i class="fas fa-calendar me-2 text-muted"></i>Disposal Date <span class="text-danger">*</span></label>
                            @error('disposal_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="disposal_method" class="form-select @error('disposal_method') is-invalid @enderror" id="disposal_method" required>
                                <option value="">Select Method</option>
                                <option value="auction" {{ old('disposal_method') == 'auction' ? 'selected' : '' }}>Auction</option>
                                <option value="donation" {{ old('disposal_method') == 'donation' ? 'selected' : '' }}>Donation</option>
                                <option value="scrap" {{ old('disposal_method') == 'scrap' ? 'selected' : '' }}>Scrap</option>
                                <option value="transfer" {{ old('disposal_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                            <label><i class="fas fa-recycle me-2 text-muted"></i>Disposal Method <span class="text-danger">*</span></label>
                            @error('disposal_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                    <a href="{{ route('disposals.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-1"></i>Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
@endsection
