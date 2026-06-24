@extends('layouts.app')
@section('title', 'Offices')
@section('page-title', 'Offices')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Master Data'], ['label' => 'Offices']],
        'actions' => '<a href="'.route('offices.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Office</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <span><i class="fas fa-building me-2 text-primary"></i>Office List</span>
        <div class="d-flex gap-2">
            <input type="text" id="tableSearch" class="form-control form-control-sm" style="width:200px" placeholder="Search offices...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table" id="officesTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th class="text-end" style="width:120px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offices as $office)
                    <tr>
                        <td class="fw-medium">{{ $office->office_name }}</td>
                        <td><span class="badge bg-light text-dark">{{ $office->office_code }}</span></td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('offices.edit', $office->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('offices.destroy', $office->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center py-4 text-muted">
                        <i class="fas fa-building fa-2x d-block mb-2" style="opacity:.3"></i>
                        No offices found. <a href="{{ route('offices.create') }}" class="text-decoration-none">Add one now</a>.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($offices->hasPages())
    <div class="card-footer">
        {{ $offices->links() }}
    </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
    $('#tableSearch').on('keyup', function() {
        $('#officesTable tbody tr').each(function() {
            $(this).toggle($(this).text().toLowerCase().includes($(this).val().toLowerCase()));
        });
    });
</script>
@endpush
