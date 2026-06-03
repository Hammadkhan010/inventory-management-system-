@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Ledger & Transactions</h1>
        <a href="{{ route('ledgers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Add Payment / Manual Entry
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('ledgers.index') }}" method="GET" class="form-row align-items-end">
                <div class="col-md-2 mb-3">
                    <label>Type</label>
                    <select name="type" class="form-control">
                        <option value="">All</option>
                        <option value="shop" {{ request('type') == 'shop' ? 'selected' : '' }}>Shop</option>
                        <option value="supplier" {{ request('type') == 'supplier' ? 'selected' : '' }}>Supplier</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Search (Note)</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search notes...">
                </div>
                <div class="col-md-2 mb-3">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <button type="submit" class="btn btn-primary btn-block">Filter</button>
                    <a href="{{ route('ledgers.index') }}" class="btn btn-secondary btn-block">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Type</th>
                            <th>Entry Type</th>
                            <th>Amount</th>
                            <th>Running Balance</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ledgers as $ledger)
                            <tr>
                                <td>{{ $ledger->date->format('Y-m-d') }}</td>
                                <td>
                                    @if($ledger->type == 'shop')
                                        <a href="{{ route('ledgers.shop', $ledger->reference_id) }}">
                                            <span class="badge badge-info">Shop</span> {{ $ledger->reference_name }}
                                        </a>
                                    @else
                                        <a href="{{ route('ledgers.supplier', $ledger->reference_id) }}">
                                            <span class="badge badge-warning text-dark">Supplier</span> {{ $ledger->reference_name }}
                                        </a>
                                    @endif
                                </td>
                                <td>{{ ucfirst($ledger->type) }}</td>
                                <td>
                                    <span class="badge badge-{{ $ledger->transaction_type == 'debit' ? 'danger' : 'success' }}">
                                        {{ strtoupper($ledger->transaction_type) }}
                                    </span>
                                </td>
                                <td class="font-weight-bold text-{{ $ledger->transaction_type == 'debit' ? 'danger' : 'success' }}">
                                    {{ number_format($ledger->amount, 2) }}
                                </td>
                                <td>{{ number_format($ledger->running_balance, 2) }}</td>
                                <td class="small">{{ $ledger->note }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No transactions found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $ledgers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
