<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\Product;
use App\Models\Payment;
use App\Models\Ledger;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Shop::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('mobile', 'like', '%' . $request->search . '%');
        }

        $shops = $query->latest()->paginate(10);
        return view('shops.index', compact('shops'));
    }

    public function create()
    {
        return view('shops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|min:10',
            'balance' => 'nullable|numeric',
            'address' => 'nullable|string'
        ]);

        Shop::create($request->all());

        return redirect()->route('shops.index')->with('success', 'Shop registered successfully');
    }

    public function show(Shop $shop)
    {
        // Load products and payments
        $shop->load(['products' => function($q) {
            $q->orderBy('product_shop.supplied_at', 'desc');
        }, 'payments' => function($q) {
            $q->orderBy('payment_date', 'desc');
        }]);

        $allProducts = Product::all();

        return view('shops.show', compact('shop', 'allProducts'));
    }

    public function recordPayment(Request $request, Shop $shop)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:paid,added',
            'payment_date' => 'required|date'
        ]);

        $amount = $request->amount;
        $type = $request->type;

        if ($type == 'paid') {
            $shop->decrement('balance', $amount);
        } else {
            $shop->increment('balance', $amount);
        }

        $shop->payments()->create([
            'amount' => $amount,
            'type' => $type,
            'payment_date' => $request->payment_date,
            'running_balance' => $shop->balance
        ]);

        return back()->with('success', 'Payment recorded successfully');
    }

    public function edit(Shop $shop)
    {
        return view('shops.edit', compact('shop'));
    }

    public function update(Request $request, Shop $shop)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|min:10',
            'balance' => 'nullable|numeric',
            'address' => 'nullable|string'
        ]);

        $shop->update($request->all());

        return redirect()->route('shops.index')->with('success', 'Shop details updated successfully');
    }

    public function destroy(Shop $shop)
    {
        $shop->delete();
        return redirect()->route('shops.index')->with('success', 'Shop removed successfully');
    }


    public function assignProduct(Request $request, Shop $shop)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'new_bill' => 'required|numeric|min:0'
        ]);

        $productId = $request->product_id;
        $newBill = $request->new_bill;
        $product = Product::find($productId);

        $previousTotalBalance = $shop->balance;

        $shop->products()->attach($productId, [
            'previous_bill' => $previousTotalBalance,
            'new_bill' => $newBill,
            'total_amount' => $previousTotalBalance + $newBill,
            'supplied_at' => now()
        ]);

        $shop->increment('balance', $newBill);

        // Add to Ledger
        Ledger::create([
            'type' => 'shop',
            'reference_id' => $shop->id,
            'transaction_type' => 'debit',
            'amount' => $newBill,
            'date' => now(),
            'note' => 'Stock assigned: ' . $product->name,
            'running_balance' => $shop->balance
        ]);

        return back()->with('success', 'Product supplied and balance updated');
    }
}
