@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-truck text-primary me-2"></i> Supplier Contacts</h5>
        
        <div class="d-flex gap-2">
            <a href="{{ route('suppliers.trash') }}" class="btn btn-outline-danger d-flex align-items-center shadow-sm">
                <i class="bi bi-trash3 me-2"></i> View Archive
            </a>
            <a href="{{ route('suppliers.export') }}" class="btn btn-outline-secondary d-flex align-items-center shadow-sm">
                <i class="bi bi-download me-2"></i> Export CSV
            </a>
            <button class="btn btn-outline-primary d-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload me-2"></i> Import CSV
            </button>
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary d-flex align-items-center">
                <i class="bi bi-plus-lg me-2"></i> New Supplier
            </a>
        </div>
    </div>



    <!-- Search Form -->
    <div class="bg-light p-3 rounded-3 mb-4 border shadow-sm">
        <form action="{{ route('suppliers.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label class="form-label fw-bold text-muted small">Search Supplier Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Type here..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold w-100">Search</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th width="80">ID</th>
                    <th>Supplier Name</th>
                    <th>Our Payable</th>
                    <th>Contact Information</th>
                    <th>Address Details</th>
                    <th width="150" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                <tr>
                    <td class="text-muted fw-bold">#{{ $supplier->id }}</td>
                    <td class="fw-bold text-dark">
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-2 text-primary" style="width:35px;height:35px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-building"></i>
                            </div>
                            {{ $supplier->name }}
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-{{ $supplier->balance > 0 ? 'danger' : 'success' }}">
                            {{ number_format($supplier->balance, 2) }}
                        </div>
                    </td>
                    <td>
                        @if($supplier->contact_info)
                            <span class="badge bg-light text-dark shadow-sm border"><i class="bi bi-envelope me-1"></i> {{ $supplier->contact_info }}</span>
                        @else
                            <span class="text-muted fst-italic">No contact info</span>
                        @endif
                    </td>
                    <td class="text-muted" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $supplier->address }}">
                        {{ $supplier->address ?? '-' }}
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-sm btn-light text-primary shadow-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light text-danger shadow-sm" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No suppliers found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $suppliers->appends(request()->query())->links() }}
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold" id="importModalLabel">Import Suppliers from CSV</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('suppliers.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body py-4">
                    <p class="text-muted small mb-4">Please upload a .csv file. The column order should match: <br><strong>ID, Name, Contact Info, Address</strong></p>
                    <div class="input-group">
                        <input type="file" name="csv_file" class="form-control" id="formFile" accept=".csv" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Upload and Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Supplier Management';
</script>
@endsection
