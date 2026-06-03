@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Product Profile Sidebar -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4">
            <div class="text-center mb-4">
                <div class="mx-auto mb-3" style="width: 150px; height: 150px; border-radius: 20px; overflow: hidden; background: #f8f9fa; border: 1px solid #eee; display: flex; align-items: center; justify-content: center;">
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <i class="bi bi-box-seam fs-1 text-muted opacity-25"></i>
                    @endif
                </div>
                <h4 class="fw-bold mb-1">{{ $product->name }}</h4>
                <p class="text-primary fw-bold mb-0">{{ $product->sku }}</p>
                <span class="badge bg-light text-dark border shadow-sm mt-2">{{ $product->category->name ?? 'Uncategorized' }}</span>
            </div>
            
            <div class="border-top pt-3">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small fw-bold">UNIT PRICE</span>
                    <span class="fw-bold">${{ number_format($product->price, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small fw-bold">STOCK QTY</span>
                    @if($product->quantity < 10)
                        <span class="badge bg-danger rounded-pill">{{ $product->quantity }} Low</span>
                    @else
                        <span class="badge bg-success rounded-pill">{{ $product->quantity }} Units</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between mb-0">
                    <span class="text-muted small fw-bold">SUPPLIER</span>
                    <span class="text-secondary">{{ $product->supplier->name ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-primary flex-grow-1">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-light">
                   Back
                </a>
            </div>
        </div>
    </div>

    <!-- Distribution List -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-shop text-primary me-2"></i> Shop Distribution List</h5>
                <p class="text-muted small mb-0 mt-1">Below are the shops where this product has been supplied.</p>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Shop Name</th>
                                <th>Supply Date</th>
                                <th class="text-end">Previous Bill</th>
                                <th class="text-end">Latest Bill</th>
                                <th class="text-end">Cumulative</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->shops as $shop)
                            <tr>
                                <td class="fw-bold text-dark">
                                    <a href="{{ route('shops.show', $shop->id) }}" class="text-decoration-none d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-2" style="width:35px;height:35px;display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-shop text-primary"></i>
                                        </div>
                                        {{ $shop->name }}
                                    </a>
                                </td>
                                <td><span class="text-muted small">{{ \Carbon\Carbon::parse($shop->pivot->supplied_at)->format('M d, Y') }}</span></td>
                                <td class="text-end text-muted">${{ number_format($shop->pivot->previous_bill, 2) }}</td>
                                <td class="text-end fw-bold text-primary">${{ number_format($shop->pivot->new_bill, 2) }}</td>
                                <td class="text-end fw-bold text-dark">${{ number_format($shop->pivot->total_amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    This product has not been distributed to any shops yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Product Profile & Logistics';
</script>
@endsection
