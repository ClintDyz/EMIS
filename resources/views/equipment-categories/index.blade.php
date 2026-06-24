@extends('layouts.app')
@section('title', 'Equipment Categories')
@section('page-title', 'Equipment Categories')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Master Data'], ['label' => 'Categories']],
        'actions' => '<a href="'.route('equipment-categories.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Category</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-tags me-2 text-primary"></i>Category List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Name</th><th>Description</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td class="fw-medium">{{ $category->category_name }}</td>
                        <td class="text-muted">{{ $category->description ?? 'N/A' }}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('equipment-categories.edit', $category->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('equipment-categories.destroy', $category->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center py-4 text-muted"><i class="fas fa-tags fa-2x d-block mb-2" style="opacity:.3"></i>No categories.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())<div class="card-footer">{{ $categories->links() }}</div>@endif
</div>
@endsection
