<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Sale page — create a sale (admin, sales, manager).
     * Optional ?product_id= to pre-select a product from Shop.
     */
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->where('Qty', '>', 0)
            ->orderBy('Name')
            ->get();

        foreach ($products as $product) {
            if (! $product->Barcode) {
                $product->ensureBarcode();
            }
        }

        $recentSales = Sale::latest()->take(10)->get();
        $selectedProductId = $request->integer('product_id') ?: null;
        $selectedProduct = $selectedProductId
            ? $products->firstWhere('ID', $selectedProductId)
            : null;

        return view('sale.index', compact('products', 'recentSales', 'selectedProductId', 'selectedProduct'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:tblProduct,ID',
            'Qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['Qty'] > $product->Qty) {
            return back()
                ->withInput()
                ->withErrors(['Qty' => 'Not enough stock. Available: '.$product->Qty]);
        }

        DB::transaction(function () use ($product, $validated) {
            $qty = (int) $validated['Qty'];
            $price = $product->Price;
            $total = $price * $qty;

            Sale::create([
                'ProductName' => $product->Name,
                'Qty' => $qty,
                'Price' => $price,
                'TotalPrice' => $total,
                'SoldByName' => Auth::user()->name,
            ]);

            $product->decrement('Qty', $qty);
        });

        return redirect()->route('sale.index')
            ->with('success', 'Sale recorded successfully.');
    }
}
