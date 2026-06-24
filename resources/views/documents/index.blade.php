@extends('layouts.app')
@section('title', 'Documents')
@section('page-title', 'Documents')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Records'], ['label' => 'Documents']],
        'actions' => '<a href="'.route('documents.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Document</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-file-alt me-2 text-primary"></i>Document List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Document Type</th><th>Document Name</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($documents as $document)
                    <tr>
                        <td class="fw-medium">{{ $document->equipment->equipment_name ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($document->document_type) }}</span></td>
                        <td>{{ $document->document_name }}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('documents.show', $document->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('documents.edit', $document->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('documents.destroy', $document->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted"><i class="fas fa-file-alt fa-2x d-block mb-2" style="opacity:.3"></i>No documents.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($documents->hasPages())<div class="card-footer">{{ $documents->links() }}</div>@endif
</div>
@endsection
