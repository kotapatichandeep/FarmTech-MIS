<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('product')->latest()->paginate(10);
        $products = Product::all();
        return view('sales.index', compact('sales', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'sale_price' => 'required|numeric',
            'sale_date' => 'required|date',
        ]);

        $validated['total_amount'] = $validated['quantity'] * $validated['sale_price'];

        Sale::create($validated);
        return redirect()->route(auth()->user()->role . '.sales.index')->with('success', 'Sale recorded successfully.');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return redirect()->route(auth()->user()->role . '.sales.index')->with('success', 'Sale record deleted.');
    }
}
