@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Record New Transaction / Payment</h6>
                    <a href="{{ route('ledgers.index') }}" class="btn btn-sm btn-secondary">Back to Ledger</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('ledgers.store') }}" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label>Account Type</label>
                            <div class="input-group">
                                <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                    <label class="btn btn-outline-info active flex-fill">
                                        <input type="radio" name="type" id="type_shop" value="shop" checked> Shop / Distributor
                                    </label>
                                    <label class="btn btn-outline-warning flex-fill text-dark">
                                        <input type="radio" name="type" id="type_supplier" value="supplier"> Supplier
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div id="shop_select_div" class="form-group">
                            <label for="shop_id">Select Shop</label>
                            <select name="reference_id_shop" id="shop_id" class="form-control select2">
                                <option value="">-- Select Shop --</option>
                                @foreach($shops as $shop)
                                    <option value="{{ $shop->id }}">{{ $shop->name }} (Balance: {{ number_format($shop->balance, 2) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="supplier_select_div" class="form-group d-none">
                            <label for="supplier_id">Select Supplier</label>
                            <select name="reference_id_supplier" id="supplier_id" class="form-control select2" disabled>
                                <option value="">-- Select Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }} (Balance: {{ number_format($supplier->balance, 2) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <input type="hidden" name="reference_id" id="final_reference_id">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="transaction_type">Transaction Type</label>
                                    <select name="transaction_type" id="transaction_type" class="form-control" required>
                                        <option value="credit">CREDIT (Payment Received / Liability Increase)</option>
                                        <option value="debit">DEBIT (Stock Sent / Payment Made)</option>
                                    </select>
                                    <small class="form-text text-muted" id="type_hint">
                                        Shops: CREDIT decreases balance, DEBIT increases balance.
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">Amount</label>
                                    <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">Date</label>
                                    <input type="date" name="date" id="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="note">Note</label>
                                    <input type="text" name="note" id="note" class="form-control" placeholder="Optional notes...">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary btn-block btn-lg" onclick="updateReferenceId()">Save Transaction</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="alert alert-info shadow">
                <h5><i class="fas fa-info-circle mr-2"></i> Logic Helper</h5>
                <hr>
                <div class="row">
                    <div class="col-md-6 border-right">
                        <strong>For Shops (Receivables):</strong>
                        <ul>
                            <li><strong>DEBIT:</strong> They took more stock (Balance ↑)</li>
                            <li><strong>CREDIT:</strong> They made a payment (Balance ↓)</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <strong>For Suppliers (Payables):</strong>
                        <ul>
                            <li><strong>CREDIT:</strong> We bought stock (Balance ↑)</li>
                            <li><strong>DEBIT:</strong> We made a payment (Balance ↓)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function updateReferenceId() {
        const type = document.querySelector('input[name="type"]:checked').value;
        if (type === 'shop') {
            document.getElementById('final_reference_id').value = document.getElementById('shop_id').value;
        } else {
            document.getElementById('final_reference_id').value = document.getElementById('supplier_id').value;
        }
    }

    document.querySelectorAll('input[name="type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const shopDiv = document.getElementById('shop_select_div');
            const supplierDiv = document.getElementById('supplier_select_div');
            const shopSelect = document.getElementById('shop_id');
            const supplierSelect = document.getElementById('supplier_id');
            const hint = document.getElementById('type_hint');

            if (this.value === 'shop') {
                shopDiv.classList.remove('d-none');
                supplierDiv.classList.add('d-none');
                shopSelect.disabled = false;
                supplierSelect.disabled = true;
                hint.innerText = "Shops: CREDIT decreases balance, DEBIT increases balance.";
            } else {
                shopDiv.classList.add('d-none');
                supplierDiv.classList.remove('d-none');
                shopSelect.disabled = true;
                supplierSelect.disabled = false;
                hint.innerText = "Suppliers: CREDIT increases balance, DEBIT decreases balance.";
            }
        });
    });
</script>
@endpush
