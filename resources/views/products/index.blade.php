@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam text-primary me-2"></i> Inventory Products</h5>
        
        <div class="d-flex gap-2">
            <a href="{{ route('products.trash') }}" class="btn btn-outline-danger d-flex align-items-center shadow-sm">
                <i class="bi bi-trash3 me-2"></i> View Archive
            </a>
            <a href="{{ route('products.export') }}" class="btn btn-outline-secondary d-flex align-items-center shadow-sm">
                <i class="bi bi-download me-2"></i> Export CSV
            </a>
            <button class="btn btn-outline-primary d-flex align-items-center shadow-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload me-2"></i> Import CSV
            </button>
            <a href="{{ route('products.create') }}" class="btn btn-primary d-flex align-items-center shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Add Product
            </a>
        </div>
    </div>

    <!-- Search and Filter Form -->
    <div class="bg-light p-3 rounded-3 mb-4 border shadow-sm">
        <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold text-muted small">Search Name or SKU</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Type here..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-muted small">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-muted small">Supplier</label>
                <select name="supplier_id" class="form-select">
                    <option value="">All Suppliers</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ request('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold">Filter</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>


    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th width="100">SKU</th>
                    <th>Product Details</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Unit Price</th>
                    <th>Stock Qty</th>
                    <th width="120" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td><span class="badge bg-light text-dark border font-monospace shadow-sm">{{ $product->sku }}</span></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="product-img me-3" style="width: 50px; height: 50px; border-radius: 10px; overflow: hidden; background: #f8f9fa; display: flex; align-items: center; justify-content: center; border: 1px solid #eee;">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="bi bi-image text-muted opacity-50"></i>
                                @endif
                            </div>
                            <div class="fw-bold text-dark">{{ $product->name }}</div>
                        </div>
                    </td>
                    <td><div class="text-secondary"><i class="bi bi-tag opacity-50 me-1"></i>{{ $product->category->name ?? '-' }}</div></td>
                    <td><div class="text-secondary"><i class="bi bi-truck opacity-50 me-1"></i>{{ $product->supplier->name ?? '-' }}</div></td>
                    <td class="fw-bold">${{ number_format($product->price, 2) }}</td>
                    <td>
                        @if($product->quantity < 10)
                            <span class="badge bg-danger rounded-pill px-3"><i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $product->quantity }} Low</span>
                        @else
                            <span class="badge bg-success rounded-pill px-3">{{ $product->quantity }} In Stock</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-light text-info shadow-sm" title="View Profile">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-light text-primary shadow-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="delete-form">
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
                    <td colspan="7" class="text-center text-muted py-5"><i class="bi bi-inbox fs-1 d-block mb-3"></i>No products found in DB.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4 d-flex justify-content-center">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold" id="importModalLabel">Import Products from CSV</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body py-4">
                    <p class="text-muted small mb-4">Please upload a .csv file. The column order should match: <br><strong>ID, Name, SKU, Category, Supplier, Price, Quantity</strong></p>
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
    document.getElementById('page-title').innerText = 'Products Database';
</script>
@endsection
