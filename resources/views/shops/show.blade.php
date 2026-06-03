@extends('layouts.app')

@section('content')
<div class="row g-4 text-dark">
    <!-- Shop Information Sidebar -->
    <div class="col-md-4">
        <div class="card border-0 shadow-lg p-4">
            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-4 mx-auto mb-3" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-shop fs-1"></i>
                </div>
                <h4 class="fw-bold mb-1">{{ $shop->name }}</h4>
                <div class="fw-bold fs-4 text-primary mb-2">
                    ${{ number_format($shop->balance, 2) }}
                </div>
                <span class="badge bg-light text-dark border shadow-sm">Outstanding Balance</span>
            </div>
            
            <div class="border-top pt-3">
                <div class="mb-3">
                    <label class="text-muted small fw-bold d-block">MOBILE NUMBER</label>
                    <p class="mb-0 fw-bold"><i class="bi bi-phone me-2"></i>{{ $shop->mobile ?? 'N/A' }}</p>
                </div>
                <div class="mb-3">
                    <label class="text-muted small fw-bold d-block">BUSINESS ADDRESS</label>
                    <p class="mb-0 text-secondary small">{{ $shop->address ?? 'No address provided' }}</p>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top">
                <a href="{{ route('shops.edit', $shop->id) }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-pencil-square me-1"></i> Edit Shop Details
                </a>
            </div>
        </div>

        <!-- Quick Actions Card (New Supply) -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4">
                 <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle-fill text-primary me-2"></i> Supply New Stock</h6>
                <form action="{{ route('shops.assign', $shop->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Select Product</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Choose Product --</option>
                            @foreach($allProducts as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} (Qty: {{ $p->quantity }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">New Bill Amount ($)</label>
                        <input type="number" step="0.01" name="new_bill" class="form-control" placeholder="0.00" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 shadow-sm fw-bold">Confirm Supply</button>
                </form>
            </div>
        </div>

        <!-- Add Payment Form -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-wallet2 text-success me-2"></i> Record Payment</h6>
                <form action="{{ route('shops.payment', $shop->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Amount ($)</label>
                        <input type="number" step="0.01" name="amount" class="form-control border-success" placeholder="0.00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Payment Type</label>
                        <select name="type" class="form-select border-success" required>
                            <option value="paid">Paid (Reduces Balance)</option>
                            <option value="added">Added (Increases Balance)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Date</label>
                        <input type="date" name="payment_date" class="form-control border-success" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 shadow-sm fw-bold text-white">Record Transaction</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <!-- Nav Tabs -->
                <ul class="nav nav-tabs nav-fill bg-light border-0" id="shopTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold py-3" id="stock-tab" data-bs-toggle="tab" data-bs-target="#stockContent" type="button">
                            <i class="bi bi-box-seam me-2"></i> Stocks Supplied
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold py-3" id="payment-tab" data-bs-toggle="tab" data-bs-target="#paymentContent" type="button">
                            <i class="bi bi-cash-stack me-2"></i> Payment History
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-4">
                    <!-- Stocks Supplied Tab -->
                    <div class="tab-pane fade show active" id="stockContent">
                        <div class="table-responsive">
                            <table class="table table-custom table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Date</th>
                                        <th class="text-end">Prev. Bal</th>
                                        <th class="text-end text-danger">Stock Bill</th>
                                        <th class="text-end">Running Bal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($shop->products as $product)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $product->name }}</div>
                                            <div class="text-muted small">{{ $product->sku }}</div>
                                        </td>
                                        <td><span class="text-muted small">{{ \Carbon\Carbon::parse($product->pivot->supplied_at)->format('M d, Y') }}</span></td>
                                        <td class="text-end text-muted">${{ number_format($product->pivot->previous_bill, 2) }}</td>
                                        <td class="text-end fw-bold text-danger">+${{ number_format($product->pivot->new_bill, 2) }}</td>
                                        <td class="text-end fw-bold text-dark">
                                            ${{ number_format($product->pivot->total_amount, 2) }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">No stock supply records found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payment History Tab -->
                    <div class="tab-pane fade" id="paymentContent">
                        <div class="table-responsive">
                            <table class="table table-custom table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th class="text-end">Amount</th>
                                        <th class="text-end">Running Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($shop->payments as $payment)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</td>
                                        <td>
                                            @if($payment->type == 'paid')
                                                <span class="badge bg-success-subtle text-success border border-success px-3 rounded-pill">Paid</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger px-3 rounded-pill">Added Due</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold {{ $payment->type == 'paid' ? 'text-success' : 'text-danger' }}">
                                            {{ $payment->type == 'paid' ? '-' : '+' }}${{ number_format($payment->amount, 2) }}
                                        </td>
                                        <td class="text-end fw-bold text-dark">
                                            ${{ number_format($payment->running_balance, 2) }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No payment records found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Shop Financial Portfolio';
</script>
@endsection
