@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-trash3 text-danger me-2"></i> Trashed Products (Archive)</h5>
        
        <div class="d-flex gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-light d-flex align-items-center shadow-sm">
                <i class="bi bi-arrow-left me-2"></i> Back to Active Inventory
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th width="100">SKU</th>
                    <th>Product Name</th>
                    <th>Deleted At</th>
                    <th width="200" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td><span class="badge bg-light text-dark border font-monospace shadow-sm">{{ $product->sku }}</span></td>
                    <td><div class="fw-bold text-dark text-decoration-line-through opacity-50">{{ $product->name }}</div></td>
                    <td><span class="text-muted small">{{ $product->deleted_at->format('M d, Y H:i') }}</span></td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <form action="{{ route('products.restore', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success shadow-sm" title="Restore">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                </button>
                            </form>
                            <form action="{{ route('products.force-delete', $product->id) }}" method="POST" onsubmit="return confirm('WARNING: This will permanently delete the product from the database. This action cannot be undone. Continue?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Delete Permanently">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-5"><i class="bi bi-check2-circle fs-1 d-block mb-3 text-success"></i>Archived inventory is empty.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Trashed Items Recovery';
</script>
@endsection
