@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('ledgers.index') }}">Ledgers</a></li>
                    <li class="breadcrumb-item active">{{ $shop->name }}</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">Shop Ledger: {{ $shop->name }}</h1>
        </div>
        <div class="text-right">
            <h5 class="text-muted mb-0">Current Balance</h5>
            <h2 class="text-{{ $shop->balance > 0 ? 'danger' : 'success' }} font-weight-bold">
                {{ number_format($shop->balance, 2) }}
            </h2>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Contact</div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">{{ $shop->mobile ?? 'N/A' }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-phone fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-9 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Address</div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">{{ $shop->address ?? 'N/A' }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-map-marker-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Transaction History</h6>
            <a href="{{ route('ledgers.create', ['type' => 'shop', 'reference_id' => $shop->id]) }}" class="btn btn-sm btn-primary">
                Record Payment
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Date</th>
                            <th>Entry Type</th>
                            <th>Note</th>
                            <th class="text-right">Debit (+)</th>
                            <th class="text-right">Credit (-)</th>
                            <th class="text-right">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $running = 0; @endphp
                        @forelse($ledgers as $ledger)
                            <tr>
                                <td>{{ $ledger->date->format('Y-m-d') }}</td>
                                <td>
                                    <span class="badge badge-{{ $ledger->transaction_type == 'debit' ? 'danger' : 'success' }}">
                                        {{ strtoupper($ledger->transaction_type) }}
                                    </span>
                                </td>
                                <td>{{ $ledger->note }}</td>
                                <td class="text-right text-danger">
                                    {{ $ledger->transaction_type == 'debit' ? number_format($ledger->amount, 2) : '-' }}
                                </td>
                                <td class="text-right text-success">
                                    {{ $ledger->transaction_type == 'credit' ? number_format($ledger->amount, 2) : '-' }}
                                </td>
                                <td class="text-right font-weight-bold">
                                    {{ number_format($ledger->running_balance, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No transactions found</td>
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
