<?php

namespace App\Http\Controllers;

use App\Models\CustomerMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StaffMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Staff confirms / rejects customer buy orders.
 */
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $allowed = ['pending', 'pay_ready', 'confirmed', 'rejected', ''];
        if (! in_array($status, $allowed, true)) {
            $status = 'pay_ready';
        }

        $orders = Order::query()
            ->when($status !== '', fn ($q) => $q->where('Status', $status))
            ->latest()
            ->get();

        $pendingCount = Order::where('Status', 'pending')->count();
        $payReadyCount = Order::where('Status', 'pay_ready')->count();

        return view('orders.index', compact('orders', 'status', 'pendingCount', 'payReadyCount'));
    }

    public function confirm(Order $order)
    {
        // Prefer pay_ready; still allow pending for testing flexibility
        if (! $order->isOpen()) {
            return back()->withErrors(['order' => 'This order is already '.$order->payLabel().'.']);
        }

        if ($order->isPending()) {
            return back()->withErrors([
                'order' => 'Customer has not clicked Pay yet (Not ready pay). Wait until Pay ready.',
            ]);
        }

        $staff = Auth::user()->name;

        DB::transaction(function () use ($order, $staff) {
            $locked = Order::where('ID', $order->ID)->lockForUpdate()->first();
            if (! $locked || $locked->Status !== 'pay_ready') {
                throw new \RuntimeException('Order is not Pay ready.');
            }

            Sale::create([
                'ProductName' => $locked->ProductName,
                'Qty' => $locked->Qty,
                'Price' => $locked->Price,
                'TotalPrice' => $locked->TotalPrice,
                'SoldByName' => 'Customer: '.$locked->CustomerName.' (confirmed by '.$staff.')',
            ]);

            $locked->update([
                'Status' => 'confirmed',
                'ConfirmedByName' => $staff,
                'ConfirmedAt' => now(),
            ]);

            if ($locked->CustomerUserID) {
                CustomerMessage::notify(
                    (int) $locked->CustomerUserID,
                    'Payment confirmed — Invoice '.$locked->InvoiceNo,
                    'Good news! Your payment for invoice '.$locked->InvoiceNo
                        .' ('.$locked->Qty.' × '.$locked->ProductName
                        .' = $'.number_format((float) $locked->TotalPrice, 2).')'
                        .' was confirmed by '.$staff.'. Thank you for shopping at Dream Shop!',
                    $locked->ID
                );
            }

            StaffMessage::notify(
                'Confirmed — '.$locked->InvoiceNo,
                "Order confirmed by {$staff}.\n"
                    ."Invoice: {$locked->InvoiceNo}\n"
                    ."Customer: {$locked->CustomerName}\n"
                    .'Total: $'.number_format((float) $locked->TotalPrice, 2)."\n"
                    .'Pay status: Confirmed',
                $locked->ID,
                'Confirmed'
            );
        });

        return back()->with('success', 'Order '.$order->InvoiceNo.' confirmed. Customer was notified.');
    }

    public function reject(Request $request, Order $order)
    {
        if (! $order->isOpen()) {
            return back()->withErrors(['order' => 'This order is already '.$order->payLabel().'.']);
        }

        $validated = $request->validate([
            'StaffNote' => 'nullable|string|max:500',
        ]);

        $staff = Auth::user()->name;
        $note = $validated['StaffNote'] ?? 'Payment not verified.';

        DB::transaction(function () use ($order, $staff, $note) {
            $locked = Order::where('ID', $order->ID)->lockForUpdate()->first();
            if (! $locked || ! in_array($locked->Status, ['pending', 'pay_ready'], true)) {
                throw new \RuntimeException('Order is no longer open.');
            }

            if ($locked->ProductID) {
                $product = Product::where('ID', $locked->ProductID)->lockForUpdate()->first();
                if ($product) {
                    $product->increment('Qty', (int) $locked->Qty);
                }
            }

            $locked->update([
                'Status' => 'rejected',
                'ConfirmedByName' => $staff,
                'ConfirmedAt' => now(),
                'StaffNote' => $note,
            ]);

            if ($locked->CustomerUserID) {
                CustomerMessage::notify(
                    (int) $locked->CustomerUserID,
                    'Order not confirmed — Invoice '.$locked->InvoiceNo,
                    'Your order '.$locked->InvoiceNo.' ('.$locked->Qty.' × '.$locked->ProductName
                        .') was not confirmed. Reason: '.$note
                        .' Please contact support or place a new order.',
                    $locked->ID
                );
            }

            StaffMessage::notify(
                'Rejected — '.$locked->InvoiceNo,
                "Order rejected by {$staff}.\n"
                    ."Invoice: {$locked->InvoiceNo}\n"
                    ."Customer: {$locked->CustomerName}\n"
                    ."Reason: {$note}\n"
                    .'Pay status: Rejected',
                $locked->ID,
                'Rejected'
            );
        });

        return back()->with('success', 'Order '.$order->InvoiceNo.' rejected. Stock restored. Customer was notified.');
    }
}
