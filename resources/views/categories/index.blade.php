@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-tags text-primary me-2"></i> Category Directory</h5>
        
        <div class="d-flex gap-2">
            <a href="{{ route('categories.trash') }}" class="btn btn-outline-danger d-flex align-items-center shadow-sm">
                <i class="bi bi-trash3 me-2"></i> View Archive
            </a>
            <a href="{{ route('categories.export') }}" class="btn btn-outline-secondary d-flex align-items-center shadow-sm">
                <i class="bi bi-download me-2"></i> Export CSV
            </a>
            <button class="btn btn-outline-primary d-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload me-2"></i> Import CSV
            </button>
            <a href="{{ route('categories.create') }}" class="btn btn-primary d-flex align-items-center">
                <i class="bi bi-plus-lg me-2"></i> New Category
            </a>
        </div>
    </div>



    <!-- Search Form -->
    <div class="bg-light p-3 rounded-3 mb-4 border shadow-sm">
        <form action="{{ route('categories.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label fw-bold text-muted small">Search Category Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Type here..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold">Search</button>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th width="80">ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th width="150" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td class="text-muted fw-bold">#{{ $category->id }}</td>
                    <td class="fw-bold">{{ $category->name }}</td>
                    <td class="text-muted">{{ $category->description ?? 'No description' }}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-light text-primary shadow-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="delete-form">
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
                    <td colspan="4" class="text-center text-muted py-4">No categories found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $categories->appends(request()->query())->links() }}
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold" id="importModalLabel">Import Categories from CSV</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('categories.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body py-4">
                    <p class="text-muted small mb-4">Please upload a .csv file. The column order should match: <br><strong>ID, Name, Description</strong></p>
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
    document.getElementById('page-title').innerText = 'Categories Management';
</script>
@endsection
