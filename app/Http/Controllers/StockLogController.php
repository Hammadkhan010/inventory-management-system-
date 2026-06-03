<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockLog;
use App\Models\Product;
use App\Models\Ledger;

class StockLogController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        $logs = StockLog::with('product')->latest()->get();
        return view('reports', compact('products', 'logs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->type === 'in') {
            $product->increment('quantity', $request->quantity);

            if ($product->supplier_id) {
                $totalCost = $product->price * $request->quantity;
                $supplier = $product->supplier;
                $supplier->increment('balance', $totalCost);

                Ledger::create([
                    'type' => 'supplier',
                    'reference_id' => $supplier->id,
                    'transaction_type' => 'credit',
                    'amount' => $totalCost,
                    'date' => now(),
                    'note' => 'Stock purchased: ' . $product->name . ' (Qty: ' . $request->quantity . ')',
                    'running_balance' => $supplier->balance
                ]);
            }
        } else {
            if ($product->quantity < $request->quantity) {
                return back()->withErrors(['quantity' => 'Insufficient stock (' . $product->quantity . ') for this operation.'])->withInput();
            }
            $product->decrement('quantity', $request->quantity);
        }

        StockLog::create([
            'product_id' => $request->product_id,
            'type' => $request->type,
            'quantity' => $request->quantity,
            'notes' => $request->notes,
        ]);

        return redirect()->route('reports')->with('success', 'Stock movement recorded successfully');
    }

    public function export()
    {
        $logs = StockLog::with('product')->latest()->get();
        $filename = "stock-movement-report-" . date('Y-m-d') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Date', 'Time', 'Product', 'Type', 'Quantity', 'Notes'];

        $callback = function() use($logs, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->format('Y-m-d'),
                    $log->created_at->format('H:i:s'),
                    $log->product->name ?? 'Deleted Product',
                    strtoupper($log->type),
                    $log->quantity,
                    $log->notes
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
