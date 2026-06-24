@extends('layouts.app')
@section('title', 'Document Detail')
@section('page-title', 'Document Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Records', 'route' => 'documents.index'], ['label' => 'Documents', 'route' => 'documents.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Document Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:140px">Equipment</th><td>{{ $document->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>Document Type</th><td><span class="badge bg-secondary">{{ ucfirst($document->document_type) }}</span></td></tr>
                <tr><th>Document Name</th><td>{{ $document->document_name }}</td></tr>
                <tr><th>File</th><td>@if($document->file_path)<a href="{{ Storage::url($document->file_path) }}" target="_blank" class="text-decoration-none"><i class="fas fa-download me-1"></i>Download</a>@else <span class="text-muted">N/A</span>@endif</td></tr>
            </table>
            <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
