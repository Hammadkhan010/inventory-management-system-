<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockLog;
use App\Models\Shop;
use App\Models\Ledger;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Basic Counts
        $totalProducts = Product::count();
        $totalStock = Product::sum('quantity');
        $totalSuppliers = Supplier::count();
        $totalShops = Shop::count();
        $totalTransactions = Ledger::count();
        $totalCategories = Category::count();

        // 2. Financial Stats
        $totalReceivable = Shop::sum('balance');
        $totalPayable = Supplier::sum('balance');
        $todaysSales = Ledger::where('type', 'shop')
                            ->where('transaction_type', 'debit')
                            ->whereDate('date', now())
                            ->sum('amount');

        // 3. Alerts & Tables
        $lowStockProducts = Product::whereColumn('quantity', '<', 'minimum_stock')
                                    ->with('category')
                                    ->limit(10)
                                    ->get();
        $lowStockCount = Product::whereColumn('quantity', '<', 'minimum_stock')->count();
        
        $recentTransactions = Ledger::latest()->limit(10)->get();

        // 4. Chart Data: Stock Overview (Top 10 Products by Quantity)
        $stockOverview = Product::orderBy('quantity', 'desc')->limit(10)->get(['name', 'quantity']);
        $stockOverviewData = [
            'labels' => $stockOverview->pluck('name'),
            'values' => $stockOverview->pluck('quantity')
        ];

        // 5. Chart Data: Monthly Transactions (Last 6 Months)
        $monthlyTransactions = Ledger::select(
            DB::raw('SUM(CASE WHEN transaction_type = "debit" THEN amount ELSE 0 END) as debit'),
            DB::raw('SUM(CASE WHEN transaction_type = "credit" THEN amount ELSE 0 END) as credit'),
            DB::raw("DATE_FORMAT(date, '%M %Y') as month"),
            DB::raw("DATE_FORMAT(date, '%Y-%m') as month_key")
        )
        ->groupBy('month_key', 'month')
        ->orderBy('month_key', 'desc')
        ->limit(6)
        ->get()
        ->reverse();

        $transactionChartData = [
            'labels' => $monthlyTransactions->pluck('month'),
            'debit' => $monthlyTransactions->pluck('debit'),
            'credit' => $monthlyTransactions->pluck('credit')
        ];

        return view('dashboard', compact(
            'totalProducts', 
            'totalStock',
            'totalSuppliers',
            'totalShops',
            'totalTransactions',
            'totalCategories',
            'totalReceivable',
            'totalPayable',
            'todaysSales',
            'lowStockProducts',
            'lowStockCount',
            'recentTransactions',
            'stockOverviewData',
            'transactionChartData'
        ));
    }
}
