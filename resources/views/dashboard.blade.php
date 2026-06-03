@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Company Info Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-left: 4px solid var(--primary-color) !important;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center bg-white rounded">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark">Inventra Solutions</h4>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-geo-alt-fill me-1"></i> Warehouse 12, Industrial Area, NY
                            <span class="mx-2 text-primary opacity-50">|</span>
                            <i class="bi bi-envelope-fill me-1"></i> support@inventra.com
                            <span class="mx-2 text-primary opacity-50">|</span>
                            <i class="bi bi-telephone-fill me-1"></i> +1 234 567 890
                        </p>
                    </div>
                    <i class="bi bi-box-seam fs-1 text-primary opacity-25"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Quick Actions & Finance Summary -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-0 shadow-sm transition-hover" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-white-50 mb-1 fw-bold">TOTAL RECEIVABLE</p>
                                    <h3 class="fw-bold mb-0">${{ number_format($totalReceivable, 2) }}</h3>
                                    <small class="text-white-50">From Shops / Distributors</small>
                                </div>
                                <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                    <i class="bi bi-wallet2 fs-3 text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 border-0 shadow-sm transition-hover" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-white-50 mb-1 fw-bold">TOTAL PAYABLE</p>
                                    <h3 class="fw-bold mb-0">${{ number_format($totalPayable, 2) }}</h3>
                                    <small class="text-white-50">To Suppliers</small>
                                </div>
                                <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                    <i class="bi bi-cart-check fs-3 text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-dark"><i class="bi bi-lightning-fill text-primary me-2"></i>Quick Actions</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('products.create') }}" class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center">
                                <i class="bi bi-plus-circle mb-1 fs-4"></i>
                                <span class="small">Add Product</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('suppliers.create') }}" class="btn btn-outline-success w-100 py-3 d-flex flex-column align-items-center">
                                <i class="bi bi-person-plus mb-1 fs-4"></i>
                                <span class="small">Add Supplier</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('ledgers.create') }}" class="btn btn-outline-info w-100 py-3 d-flex flex-column align-items-center">
                                <i class="bi bi-cash-stack mb-1 fs-4"></i>
                                <span class="small">New Payment</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('reports') }}" class="btn btn-outline-warning w-100 py-3 d-flex flex-column align-items-center">
                                <i class="bi bi-clipboard-pulse mb-1 fs-4"></i>
                                <span class="small">Stock In/Out</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Stat Cards -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 border-0 shadow-sm border-start border-primary border-4 p-3 transition-hover">
                <div class="text-muted small fw-bold text-uppercase">Products</div>
                <div class="h4 fw-bold mb-0 text-dark">{{ $totalProducts }}</div>
                <div class="text-primary mt-2"><i class="bi bi-box-seam me-1"></i> Total Varieties</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 border-0 shadow-sm border-start border-success border-4 p-3 transition-hover">
                <div class="text-muted small fw-bold text-uppercase">Total Stock</div>
                <div class="h4 fw-bold mb-0 text-dark">{{ number_format($totalStock) }}</div>
                <div class="text-success mt-2"><i class="bi bi-stack me-1"></i> Units in Hand</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 border-0 shadow-sm border-start border-danger border-4 p-3 transition-hover">
                <div class="text-muted small fw-bold text-uppercase">Low Stock</div>
                <div class="h4 fw-bold mb-0 text-danger">{{ $lowStockCount }}</div>
                <div class="text-danger mt-2"><i class="bi bi-exclamation-triangle me-1"></i> Needs Restock</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 border-0 shadow-sm border-start border-info border-4 p-3 transition-hover">
                <div class="text-muted small fw-bold text-uppercase">Suppliers</div>
                <div class="h4 fw-bold mb-0 text-dark">{{ $totalSuppliers }}</div>
                <div class="text-info mt-2"><i class="bi bi-truck me-1"></i> Active Sources</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 border-0 shadow-sm border-start border-warning border-4 p-3 transition-hover">
                <div class="text-muted small fw-bold text-uppercase">Distributors</div>
                <div class="h4 fw-bold mb-0 text-dark">{{ $totalShops }}</div>
                <div class="text-warning mt-2"><i class="bi bi-shop me-1"></i> Outlet Shops</div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 border-0 shadow-sm border-start border-secondary border-4 p-3 transition-hover">
                <div class="text-muted small fw-bold text-uppercase">Transactions</div>
                <div class="h4 fw-bold mb-0 text-dark">{{ $totalTransactions }}</div>
                <div class="text-secondary mt-2"><i class="bi bi-journal-text me-1"></i> Ledger Entries</div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-dark"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Stock Overview (Top 10 Products)</h6>
                </div>
                <div class="card-body">
                    <canvas id="stockBarChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-dark"><i class="bi bi-graph-up text-success me-2"></i>Monthly Financials (Debit vs Credit)</h6>
                </div>
                <div class="card-body">
                    <canvas id="financeLineChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Transactions -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-dark"><i class="bi bi-clock-history text-primary me-2"></i>Recent Transactions</h6>
                    <a href="{{ route('ledgers.index') }}" class="btn btn-sm btn-light border">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3 text-muted small fw-bold">DATE</th>
                                    <th class="py-3 text-muted small fw-bold">ACCOUNT</th>
                                    <th class="py-3 text-muted small fw-bold text-center">TYPE</th>
                                    <th class="py-3 text-muted small fw-bold text-end px-4">AMOUNT</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransactions as $tx)
                                <tr class="border-bottom">
                                    <td class="px-4 py-3 small text-muted">{{ $tx->date->format('M d, Y') }}</td>
                                    <td class="py-3">
                                        <div class="fw-bold text-dark">{{ $tx->reference_name }}</div>
                                        <div class="small text-muted">{{ ucfirst($tx->type) }} Account</div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge rounded-pill bg-{{ $tx->transaction_type == 'debit' ? 'danger' : 'success' }} opacity-75">
                                            {{ strtoupper($tx->transaction_type) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-end px-4 fw-bold text-{{ $tx->transaction_type == 'debit' ? 'danger' : 'success' }}">
                                        ${{ number_format($tx->amount, 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">No transactions registered yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-danger"><i class="bi bi-exclamation-circle-fill me-2"></i>Critical Stock Items</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($lowStockProducts as $lp)
                        <div class="list-group-item p-3 border-0 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="mb-0 fw-bold text-dark">{{ $lp->name }}</h6>
                                <span class="badge bg-danger">Qty: {{ $lp->quantity }}</span>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-muted">{{ $lp->category->name ?? 'General' }}</span>
                                <span class="text-muted">Min: {{ $lp->minimum_stock }}</span>
                            </div>
                            <div class="progress mt-2" style="height: 6px;">
                                @php 
                                    $percent = ($lp->quantity / max(1, $lp->minimum_stock)) * 100;
                                    $percent = min($percent, 100);
                                @endphp
                                <div class="progress-bar bg-danger" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                            <span class="text-muted small">All stock levels are optimal.</span>
                        </div>
                        @endforelse
                    </div>
                </div>
                @if($lowStockCount > 10)
                <div class="card-footer bg-white text-center border-0 py-3">
                    <a href="{{ route('reports') }}" class="small fw-bold text-primary text-decoration-none">View All {{ $lowStockCount }} Alerts →</a>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>

<style>
    .transition-hover:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
    }
    .bg-white-10 {
        background: rgba(255,255,255,0.1);
    }
</style>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Executive Dashboard';

    // Stock Bar Chart
    const ctxStock = document.getElementById('stockBarChart').getContext('2d');
    new Chart(ctxStock, {
        type: 'bar',
        data: {
            labels: @json($stockOverviewData['labels']),
            datasets: [{
                label: 'Units in Hand',
                data: @json($stockOverviewData['values']),
                backgroundColor: 'rgba(79, 70, 229, 0.7)',
                borderColor: 'rgb(79, 70, 229)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { display: false } }
            }
        }
    });

    // Finance Line Chart
    const ctxFinance = document.getElementById('financeLineChart').getContext('2d');
    new Chart(ctxFinance, {
        type: 'line',
        data: {
            labels: @json($transactionChartData['labels']),
            datasets: [
                {
                    label: 'Debit (Purchases)',
                    data: @json($transactionChartData['debit']),
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Credit (Payments)',
                    data: @json($transactionChartData['credit']),
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endsection
