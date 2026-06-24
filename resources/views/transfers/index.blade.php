@extends('layouts.app')
@section('title', 'Transfers')
@section('page-title', 'Transfers')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions'], ['label' => 'Transfers']],
        'actions' => '<a href="'.route('transfers.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Transfer</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-exchange-alt me-2 text-primary"></i>Transfer List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>From Office</th><th>To Office</th><th>Transfer Date</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($transfers as $transfer)
                    <tr>
                        <td class="fw-medium">{{ $transfer->equipment->equipment_name ?? 'N/A' }}</td>
                        <td>{{ $transfer->fromOffice->office_name ?? 'N/A' }}</td>
                        <td>{{ $transfer->toOffice->office_name ?? 'N/A' }}</td>
                        <td>{{ $transfer->transfer_date }}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('transfers.show', $transfer->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('transfers.edit', $transfer->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('transfers.destroy', $transfer->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-exchange-alt fa-2x d-block mb-2" style="opacity:.3"></i>No transfers.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transfers->hasPages())<div class="card-footer">{{ $transfers->links() }}</div>@endif
</div>
@endsection
