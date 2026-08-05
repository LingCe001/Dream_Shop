<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::latest('Date')->latest('ID')->get();
        $products = Product::with('category')->orderBy('Name')->get();

        return view('stock.index', compact('stocks', 'products'));
    }

    public function create()
    {
        $products = Product::orderBy('Name')->get();

        return view('stock.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'required|exists:tblProduct,ID|distinct',
            'Qty' => 'required|integer|min:1',
            'Date' => 'required|date',
        ], [
            'product_ids.required' => 'Select at least one product.',
            'product_ids.min' => 'Select at least one product.',
            'product_ids.*.exists' => 'One of the selected products is invalid.',
        ]);

        $addedBy = Auth::user()->name;
        $qty = (int) $validated['Qty'];
        $count = 0;

        DB::transaction(function () use ($validated, $addedBy, $qty, &$count) {
            foreach ($validated['product_ids'] as $productId) {
                $product = Product::lockForUpdate()->findOrFail($productId);

                Stock::create([
                    'ProductName' => $product->Name,
                    'Qty' => $qty,
                    'Date' => $validated['Date'],
                    'AddedByName' => $addedBy,
                ]);

                $product->increment('Qty', $qty);
                $count++;
            }
        });

        $msg = $count === 1
            ? 'Stock added successfully by '.$addedBy.'.'
            : $count.' products stocked (+'.$qty.' each) by '.$addedBy.'.';

        return redirect()->route('stock.index')->with('success', $msg);
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();

        return redirect()->route('stock.index')
            ->with('success', 'Stock record deleted.');
    }
}
