<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Produk yang muncul di client = aktif & published
        $productsActive = Product::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            })
            ->count();

        // Orders & Users
        $ordersTotal   = Order::count();
        $ordersPending = Order::where('status', 'pending')->count();
        $usersTotal    = User::where('role', 'user')->count();

        // Revenue (lebih akurat dari tabel payments yang status paid)
        $revenuePaid = Payment::where('status', 'paid')->sum('amount');

        // Recent Orders (terbaru 8)
        $recentOrders = Order::with('user')
            ->latest()
            ->take(8)
            ->get(['id','order_code','user_id','grand_total','status','payment_status','created_at']);

        // (Opsional) ringkasan harian hari ini
        $today = Carbon::today();
        $todayRevenue = Payment::where('status','paid')
            ->whereDate('paid_at', $today)
            ->sum('amount');

        return view('admin.dashboard', [
            'metrics' => [
                'productsActive' => $productsActive,
                'ordersTotal'    => $ordersTotal,
                'ordersPending'  => $ordersPending,
                'usersTotal'     => $usersTotal,
                'revenuePaid'    => $revenuePaid,
                'todayRevenue'   => $todayRevenue,
            ],
            'recentOrders' => $recentOrders,
        ]);
    }
}