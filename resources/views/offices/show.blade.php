@extends('layouts.app')
@section('title', 'Office Detail')
@section('page-title', 'Office Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Master Data', 'route' => 'offices.index'], ['label' => 'Offices', 'route' => 'offices.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-info-circle me-2 text-primary"></i>Office Information</span>
                <a href="{{ route('offices.edit', $office->id) }}" class="btn btn-sm btn-soft-primary"><i class="fas fa-edit me-1"></i>Edit</a>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th class="w-25">Name</th><td>{{ $office->office_name }}</td></tr>
                    <tr><th>Code</th><td><span class="badge bg-light text-dark">{{ $office->office_code ?? 'N/A' }}</span></td></tr>
                </table>
                <a href="{{ route('offices.index') }}" class="btn btn-outline-secondary btn-sm mt-2"><i class="fas fa-arrow-left me-1"></i>Back</a>
            </div>
        </div>
    </div>
</div>
@endsection
