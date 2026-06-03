<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ledger;
use App\Models\Shop;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class LedgerController extends Controller
{
    public function index(Request $request)
    {
        $query = Ledger::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                // This is a bit tricky since reference_id is polymorphic-like but not using standard Laravel polymorphism
                // For simplicity in this demo, we'll search by note or filter by specifically selected shop/supplier
                $q->where('note', 'like', "%$search%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $ledgers = $query->latest()->paginate(20);

        return view('ledgers.index', compact('ledgers'));
    }

    public function create()
    {
        $shops = Shop::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        return view('ledgers.create', compact('shops', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:shop,supplier',
            'reference_id' => 'required',
            'transaction_type' => 'required|in:debit,credit',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'note' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request) {
            $type = $request->type;
            $refId = $request->reference_id;
            $amount = $request->amount;
            $transType = $request->transaction_type;

            if ($type === 'shop') {
                $account = Shop::findOrFail($refId);
                // For Shops: DEBIT increases balance (they owe us more), CREDIT decreases balance (payment received)
                if ($transType === 'debit') {
                    $account->increment('balance', $amount);
                } else {
                    $account->decrement('balance', $amount);
                }
            } else {
                $account = Supplier::findOrFail($refId);
                // For Suppliers: CREDIT increases balance (we owe them more), DEBIT decreases balance (we paid them)
                if ($transType === 'credit') {
                    $account->increment('balance', $amount);
                } else {
                    $account->decrement('balance', $amount);
                }
            }

            Ledger::create([
                'type' => $type,
                'reference_id' => $refId,
                'transaction_type' => $transType,
                'amount' => $amount,
                'date' => $request->date,
                'note' => $request->note,
                'running_balance' => $account->balance
            ]);
        });

        return redirect()->route('ledgers.index')->with('success', 'Transaction recorded successfully');
    }

    public function shopLedger(Shop $shop)
    {
        $ledgers = $shop->ledgers()->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(20);
        return view('ledgers.shop', compact('shop', 'ledgers'));
    }

    public function supplierLedger(Supplier $supplier)
    {
        $ledgers = $supplier->ledgers()->orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(20);
        return view('ledgers.supplier', compact('supplier', 'ledgers'));
    }
}
