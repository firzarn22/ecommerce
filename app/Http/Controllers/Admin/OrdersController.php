<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q'));
        $paymentStatus = $request->get('payment_status');
        $orderStatus = $request->get('status');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $orders = Order::query()
            ->with(['user', 'items'])
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('order_code', 'like', "%{$q}%")
                        ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%")
                                ->orWhere('email', 'like', "%{$q}%"));
                });
            })
            ->when(in_array($paymentStatus, ['pending', 'paid', 'failed', 'refunded']), fn($qq) => $qq->where('payment_status', $paymentStatus))
            ->when(in_array($orderStatus, ['pending', 'processing', 'shipped', 'delivered', 'cancelled']), fn($qq) => $qq->where('status', $orderStatus))
            ->when($dateFrom, fn($qq) => $qq->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn($qq) => $qq->whereDate('created_at', '<=', $dateTo))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'q', 'paymentStatus', 'orderStatus', 'dateFrom', 'dateTo'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payment']);
        return view('admin.orders.show', compact('order'));
    }

    // AJAX update status
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'nullable|in:unpaid,paid,failed,refunded',
            'status' => 'nullable|in:pending,processing,shipped,delivered,cancelled',
            // 'received'       => 'nullable|in:0,1',
        ]);

        $dirty = [];

        if (array_key_exists('payment_status', $validated)) {
            $order->payment_status = $validated['payment_status'];
            if ($validated['payment_status'] === 'paid' && is_null($order->paid_at)) {
                $order->paid_at = now();
            }
            $dirty[] = 'payment_status';
        }

        if (array_key_exists('status', $validated)) {
            $order->status = $validated['status'];
            $dirty[] = 'status';
        }

        // if (array_key_exists('received', $validated)) {
        //     $order->received = (bool) $validated['received'];
        //     $dirty[] = 'received';
        // }

        if (empty($dirty)) {
            return response()->json(['ok' => false, 'message' => 'No changes submitted.'], 422);
        }

        $order->save();

        if ($order->payment) {
            $map = ['unpaid' => 'pending', 'paid' => 'paid', 'failed' => 'failed', 'refunded' => 'refunded'];
            $target = $map[$order->payment_status] ?? null;
            if ($target) {
                $order->payment->update([
                    'status' => $target,
                    'paid_at' => $target === 'paid' ? now() : $order->payment->paid_at,
                ]);
            }
        }

        return response()->json([
            'ok' => true,
            'message' => 'Order updated.',
            'data' => [
                'id' => $order->id,
                'payment_status' => $order->payment_status,
                'status' => $order->status,
                'received' => (bool) $order->received,
                'paid_at' => $order->paid_at?->format('Y-m-d H:i:s'),
            ],
        ]);
    }
}