<?php

namespace App\Providers;

use App\Models\CustomerMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\StaffMessage;
use App\Models\StockMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layout.backend', function ($view) {
            $lowStockCount = 0;
            $lowStockProducts = collect();
            $pendingStockMessages = 0;
            $pendingOrdersCount = 0;
            $payReadyOrdersCount = 0;
            $unreadCustomerMessages = 0;
            $unreadStaffMessages = 0;

            if (Auth::check()) {
                $user = Auth::user();

                if ($user->hasLevel(['admin', 'manager'])) {
                    $lowStockProducts = Product::where('Qty', '<', 5)
                        ->orderBy('Qty')
                        ->orderBy('Name')
                        ->get(['ID', 'Name', 'Qty']);
                    $lowStockCount = $lowStockProducts->count();

                    if (Schema::hasTable('tblStockMessage')) {
                        $pendingStockMessages = StockMessage::where('Status', 'pending')->count();
                    }
                }

                if ($user->hasLevel(['admin', 'manager', 'sales']) && Schema::hasTable('tblOrder')) {
                    $pendingOrdersCount = Order::where('Status', 'pending')->count();
                    $payReadyOrdersCount = Order::where('Status', 'pay_ready')->count();
                    if (Schema::hasTable('tblStaffMessage')) {
                        $unreadStaffMessages = StaffMessage::where('IsRead', false)->count();
                    }
                }

                if ($user->isCustomer() && Schema::hasTable('tblCustomerMessage')) {
                    $unreadCustomerMessages = CustomerMessage::where('UserID', $user->ID)
                        ->where('IsRead', false)
                        ->count();
                }
            }

            $view->with([
                'lowStockCount' => $lowStockCount,
                'lowStockProducts' => $lowStockProducts,
                'pendingStockMessages' => $pendingStockMessages,
                'pendingOrdersCount' => $pendingOrdersCount,
                'payReadyOrdersCount' => $payReadyOrdersCount,
                'unreadCustomerMessages' => $unreadCustomerMessages,
                'unreadStaffMessages' => $unreadStaffMessages,
            ]);
        });
    }
}
