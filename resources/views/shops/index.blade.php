@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-shop text-primary me-2"></i> Shop Management</h5>
        
        <div class="d-flex gap-2">
            <a href="{{ route('shops.create') }}" class="btn btn-primary d-flex align-items-center shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Register New Shop
            </a>
        </div>
    </div>

    <!-- Search Form -->
    <div class="bg-light p-3 rounded-3 mb-4 border shadow-sm">
        <form action="{{ route('shops.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label class="form-label fw-bold text-muted small">Search Shop Name or Contact</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Type here..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold w-100">Search</button>
                <a href="{{ route('shops.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th width="80">ID</th>
                    <th>Shop Name</th>
                    <th>Balance Due</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th width="200" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shops as $shop)
                <tr>
                    <td class="text-muted fw-bold">#{{ $shop->id }}</td>
                    <td class="fw-bold text-dark">
                        {{ $shop->name }}
                    </td>
                    <td>
                        <div class="fw-bold text-{{ $shop->balance > 5000 ? 'danger' : 'primary' }}">
                            ${{ number_format($shop->balance, 2) }}
                        </div>
                        @if($shop->balance > 5000)
                            <span class="badge bg-danger p-1" style="font-size: 10px;">HIGH DUE</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border shadow-sm">
                            <i class="bi bi-phone me-1 opacity-50"></i>{{ $shop->mobile ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ Str::limit($shop->address, 50) }}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('shops.show', $shop->id) }}" class="btn btn-sm btn-info text-white shadow-sm" title="View Details">
                                <i class="bi bi-eye-fill"></i> Details
                            </a>
                            <a href="{{ route('shops.edit', $shop->id) }}" class="btn btn-sm btn-light text-primary shadow-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('shops.destroy', $shop->id) }}" method="POST" class="delete-form">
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
                    <td colspan="5" class="text-center text-muted py-5">No shops registered yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $shops->appends(request()->query())->links() }}
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Distribution Shops';
</script>
@endsection
