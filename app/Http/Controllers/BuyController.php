<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CustomerMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\QrBank;
use App\Models\StaffMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Buy page — customers place orders that staff must confirm after payment.
 */
class BuyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->toString();
        $categoryId = $request->integer('category') ?: null;

        $products = Product::with('category')
            ->where('Qty', '>', 0)
            ->when($search !== '', fn ($q) => $q->where('Name', 'like', "%{$search}%"))
            ->when($categoryId, fn ($q) => $q->where('Category', $categoryId))
            ->orderBy('Name')
            ->get();

        $categories = Category::orderBy('Name')->get();

        $myOrders = Order::where('CustomerUserID', Auth::id())
            ->latest()
            ->take(15)
            ->get();

        return view('buy.index', compact('products', 'categories', 'search', 'categoryId', 'myOrders'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        if ($product->Qty < 1) {
            return redirect()->route('buy.index')
                ->withErrors(['product' => 'This product is out of stock.']);
        }

        return view('buy.show', compact('product'));
    }

    /**
     * Place order (pending / not ready pay). Stock reserved until confirm/reject.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:tblProduct,ID',
            'Qty' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $qty = (int) $validated['Qty'];
        $order = null;

        try {
            DB::transaction(function () use ($validated, $qty, $user, &$order) {
                $locked = Product::where('ID', $validated['product_id'])->lockForUpdate()->first();

                if (! $locked || $qty > $locked->Qty) {
                    throw new \RuntimeException('Not enough stock. Available: '.($locked->Qty ?? 0));
                }

                $price = $locked->Price;
                $total = $price * $qty;

                $order = Order::create([
                    'InvoiceNo' => Order::generateInvoiceNo(),
                    'ProductID' => $locked->ID,
                    'ProductName' => $locked->Name,
                    'Qty' => $qty,
                    'Price' => $price,
                    'TotalPrice' => $total,
                    'CustomerUserID' => $user->ID,
                    'CustomerName' => $user->name,
                    'Status' => 'pending', // Not ready pay
                ]);

                $locked->decrement('Qty', $qty);

                // Message to customer
                CustomerMessage::notify(
                    (int) $user->ID,
                    'Invoice '.$order->InvoiceNo.' — Not ready pay',
                    "Your order is created. Status: Not ready pay.\n"
                        ."Product: {$order->ProductName}\n"
                        ."Qty: {$order->Qty}\n"
                        .'Total: $'.number_format((float) $order->TotalPrice, 2)."\n"
                        ."1) Open invoice and scan bank QR to pay\n"
                        ."2) Click the Pay button when you are ready\n"
                        .'3) Wait for sales / admin / manager to confirm',
                    $order->ID
                );

                // Message to sales / manager / admin
                StaffMessage::notify(
                    'New order — Not ready pay · '.$order->InvoiceNo,
                    "Customer: {$order->CustomerName}\n"
                        ."Invoice: {$order->InvoiceNo}\n"
                        ."Product: {$order->ProductName}\n"
                        ."Qty: {$order->Qty}\n"
                        .'Total: $'.number_format((float) $order->TotalPrice, 2)."\n"
                        ."Pay status: Not ready pay\n"
                        .'Customer has not clicked Pay yet.',
                    $order->ID,
                    'Not ready pay'
                );
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['Qty' => $e->getMessage()]);
        }

        return redirect()->route('buy.invoice', $order)
            ->with('success', 'Order placed (Not ready pay). Scan QR, then click Pay when ready.');
    }

    /**
     * Customer invoice with bank QR + Pay button.
     */
    public function invoice(Order $order)
    {
        if ((int) $order->CustomerUserID !== (int) Auth::id()) {
            abort(403, 'This invoice is not yours.');
        }

        $qrBanks = QrBank::where('IsActive', true)->latest()->get();

        return view('buy.invoice', compact('order', 'qrBanks'));
    }

    /**
     * Customer clicks Pay → status becomes Pay ready, notify staff.
     * (Testing: no real bank API — button marks payment ready.)
     */
    public function markPayReady(Order $order)
    {
        if ((int) $order->CustomerUserID !== (int) Auth::id()) {
            abort(403, 'This invoice is not yours.');
        }

        if (! $order->isPending()) {
            return redirect()->route('buy.invoice', $order)
                ->withErrors(['order' => 'This order is already: '.$order->payLabel()]);
        }

        try {
            DB::transaction(function () use ($order) {
                $locked = Order::where('ID', $order->ID)->lockForUpdate()->first();
                if (! $locked || $locked->Status !== 'pending') {
                    throw new \RuntimeException('Order is no longer waiting for pay.');
                }

                $locked->update(['Status' => 'pay_ready']);

                CustomerMessage::notify(
                    (int) $locked->CustomerUserID,
                    'Pay ready — Invoice '.$locked->InvoiceNo,
                    "You marked this order as Pay ready.\n"
                        ."Invoice: {$locked->InvoiceNo}\n"
                        ."Product: {$locked->ProductName}\n"
                        .'Total: $'.number_format((float) $locked->TotalPrice, 2)."\n"
                        .'Sales / admin / manager will confirm your payment soon.',
                    $locked->ID
                );

                StaffMessage::notify(
                    'Pay ready — '.$locked->InvoiceNo.' · '.$locked->CustomerName,
                    "Customer marked payment as ready!\n"
                        ."Customer: {$locked->CustomerName}\n"
                        ."Invoice: {$locked->InvoiceNo}\n"
                        ."Product: {$locked->ProductName}\n"
                        ."Qty: {$locked->Qty}\n"
                        .'Total: $'.number_format((float) $locked->TotalPrice, 2)."\n"
                        ."Pay status: Pay ready\n"
                        .'Please open Customer Orders and Confirm paid (or Reject).',
                    $locked->ID,
                    'Pay ready'
                );
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('buy.invoice', $order)
                ->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('buy.invoice', $order)
            ->with('success', 'Pay ready! Message sent to sales / admin / manager.');
    }
}
