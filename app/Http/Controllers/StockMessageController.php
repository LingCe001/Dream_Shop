<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockMessageController extends Controller
{
    /**
     * Admin / manager inbox of stock requests from sales.
     */
    public function index()
    {
        $messages = StockMessage::orderByRaw("CASE Status WHEN 'pending' THEN 0 WHEN 'read' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        return view('stock-messages.index', compact('messages'));
    }

    /**
     * Sales sends a "please add more stock" message for a product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:tblProduct,ID',
            'Message' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $user = Auth::user();

        $default = 'Please add more stock for "'.$product->Name.'" (current qty: '.$product->Qty.').';

        StockMessage::create([
            'ProductID' => $product->ID,
            'ProductName' => $product->Name,
            'CurrentQty' => $product->Qty,
            'Message' => trim((string) ($validated['Message'] ?? '')) !== ''
                ? $validated['Message']
                : $default,
            'FromUserID' => $user->ID,
            'FromUserName' => $user->name,
            'Status' => 'pending',
        ]);

        return back()->with('success', 'Message sent to manager/admin.');
    }

    public function markRead(StockMessage $stockMessage)
    {
        if ($stockMessage->Status === 'pending') {
            $stockMessage->update(['Status' => 'read']);
        }

        return back()->with('success', 'Message marked as read.');
    }

    public function markDone(StockMessage $stockMessage)
    {
        $stockMessage->update(['Status' => 'done']);

        return back()->with('success', 'Message marked as done.');
    }
}
