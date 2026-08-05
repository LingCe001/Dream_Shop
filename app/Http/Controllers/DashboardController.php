<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Shop page: products with photos + search.
     * Sales role has no Shop — redirect to Sale.
     */
    public function index(Request $request)
    {
        if ($request->user()->isSales()) {
            return redirect()->route('sale.index');
        }

        $search = $request->string('q')->trim()->toString();
        $categoryId = $request->integer('category') ?: null;

        $products = Product::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('Name', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('Category', $categoryId);
            })
            ->orderBy('Name')
            ->get();

        $categories = Category::orderBy('Name')->get();

        return view('dashboard', compact('products', 'categories', 'search', 'categoryId'));
    }
}
