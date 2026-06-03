@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Form Card -->
    <div class="col-lg-4 mb-4">
        <div class="card p-4 h-100 border-0 shadow-sm">
            <h5 class="mb-4 fw-bold"><i class="bi bi-arrow-left-right text-primary me-2"></i> Record Movement</h5>
            
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 mb-4">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('reports.store') }}" method="POST">
                @csrf
                <div class="form-floating mb-3">
                    <select name="product_id" id="product_id" class="form-select" required>
                        <option value="">-- Choose a Product --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} (Current: {{ $product->quantity }})
                            </option>
                        @endforeach
                    </select>
                    <label for="product_id">Select Product</label>
                </div>

                <div class="form-floating mb-3">
                    <select name="type" id="type" class="form-select" required>
                        <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stock IN (+)</option>
                        <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stock OUT (-)</option>
                    </select>
                    <label for="type">Movement Type</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="number" name="quantity" id="quantity" class="form-control" min="1" placeholder="Quantity" required value="{{ old('quantity') }}">
                    <label for="quantity">Quantity</label>
                </div>

                <div class="form-floating mb-4">
                    <textarea name="notes" id="notes" class="form-control" placeholder="Optional notes" style="height: 100px">{{ old('notes') }}</textarea>
                    <label for="notes">Remarks / Notes</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i> Submit Transaction
                </button>
            </form>
        </div>
    </div>
    
    <!-- Logs Card -->
    <div class="col-lg-8 mb-4">
        <div class="card p-4 h-100 border-0 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history text-primary me-2"></i> Transaction Logs</h5>
                <a href="{{ route('reports.export') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center">
                    <i class="bi bi-download me-2"></i> Export Report
                </a>
            </div>
            
            <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                <table class="table table-custom table-hover align-middle">
                    <thead class="bg-light sticky-top" style="z-index: 10;">
                        <tr>
                            <th>Date / Time</th>
                            <th>Product Details</th>
                            <th class="text-center">Action/Type</th>
                            <th class="text-end">Qty Changed</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $log->created_at->format('M d, Y') }}</div>
                                <small class="text-muted"><i class="bi bi-clock"></i> {{ $log->created_at->format('h:i A') }}</small>
                            </td>
                            <td class="fw-bold text-dark">{{ $log->product->name ?? 'Deleted Product' }}</td>
                            <td class="text-center">
                                @if($log->type === 'in')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success fw-bold px-3 py-2"><i class="bi bi-arrow-down-left me-1"></i> IN</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger fw-bold px-3 py-2"><i class="bi bi-arrow-up-right me-1"></i> OUT</span>
                                @endif
                            </td>
                            <td class="text-end fs-5">
                                @if($log->type === 'in')
                                    <span class="text-success fw-bold">+{{ $log->quantity }}</span>
                                @else
                                    <span class="text-danger fw-bold">-{{ $log->quantity }}</span>
                                @endif
                            </td>
                            <td class="text-muted"><small>{{ $log->notes ?? '-' }}</small></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-clipboard-x fs-1 d-block mb-3"></i>No transactions logged yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Stock Management & Reports';
</script>
@endsection
