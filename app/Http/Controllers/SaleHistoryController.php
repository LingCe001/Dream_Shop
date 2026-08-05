<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleHistoryController extends Controller
{
    /**
     * Sale history — all roles can view.
     */
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->toString();

        $sales = Sale::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('ProductName', 'like', "%{$search}%")
                    ->orWhere('SoldByName', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        $totalRevenue = $sales->sum('TotalPrice');
        $totalQty = $sales->sum('Qty');

        return view('sale.history', compact('sales', 'search', 'totalRevenue', 'totalQty'));
    }
}
