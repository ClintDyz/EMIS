@extends('layouts.app')
@section('title', 'Category Detail')
@section('page-title', 'Category Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Master Data', 'route' => 'equipment-categories.index'], ['label' => 'Categories', 'route' => 'equipment-categories.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Category Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:120px">Name</th><td>{{ $category->category_name }}</td></tr>
                <tr><th>Description</th><td>{{ $category->description ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('equipment-categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
