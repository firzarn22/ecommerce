<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart.items', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Your cart is empty.');
        }

        // compute totals
        $itemsTotal = 0;
        foreach ($cart as $it) {
            $itemsTotal += $it['price'] * $it['qty'];
        }

        // shipping placeholder
        $shipping = match ($request->shipping_method) {
            'standard' => 20000,
            'express' => 40000,
            default => 0,
        };
        $grand = $itemsTotal + $shipping;

        return view('users.checkout.index', compact('cart', 'itemsTotal', 'shipping', 'grand'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal' => 'required|string',
            'payment_method' => 'required|string',
            'shipping_method' => 'required|string',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ]);

        $cart = $request->session()->get('cart.items', []);
        if (empty($cart)) {
            return back()->with('warning', 'Cart is empty.');
        }

        try {
            $order = DB::transaction(function () use ($request, $cart) {
                // compute totals
                $itemsTotal = array_reduce($cart, fn($s, $it) => $s + ($it['price'] * $it['qty']), 0);
                // $shipping = 20000;
                // $grand = $itemsTotal + $shipping;

                // shipping placeholder
                $shipping = match ($request->shipping_method) {
                    'standard' => 20000,
                    'express' => 40000,
                    default => 0,
                };
                $grand = $itemsTotal + $shipping;

                // check stock for each item (fail early)
                foreach ($cart as $it) {
                    $prod = Product::lockForUpdate()->find($it['id']); // lock row for safety
                    if (!$prod) {
                        throw new \Exception("Product not found: {$it['name']}");
                    }
                    if ($prod->stock < $it['qty']) {
                        throw new \Exception("Not enough stock for product: {$prod->name}");
                    }
                }

                // create order
                $order = Order::create([
                    'order_code' => 'ORD-' . date('Ymd') . '-' . Str::upper(Str::random(6)),
                    'user_id' => Auth::id(),
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'items_total' => $itemsTotal,
                    'shipping_cost' => $shipping,
                    'grand_total' => $grand,
                    'payment_method' => $request->payment_method,
                    'shipping_name' => $request->fullname,
                    'shipping_phone' => $request->phone,
                    'shipping_address' => $request->address,
                    'shipping_city' => $request->city,
                    'shipping_postal' => $request->postal,
                ]);

                // order items + decrement stock
                foreach ($cart as $it) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $it['id'],
                        'product_name' => $it['name'],
                        'unit_price' => $it['price'],
                        'quantity' => $it['qty'],
                        'subtotal' => $it['price'] * $it['qty'],
                    ]);

                    Product::where('id', $it['id'])->decrement('stock', $it['qty']);
                }

                // handle upload proof (if any)
                $proofPath = 'images/placeholder.png';
                if ($request->hasFile('payment_proof')) {
                    $proofPath = $request->file('payment_proof')->store('payments', 'public'); // stored to storage/app/public/payments/...
                }

                // create payment record
                Payment::create([
                    'order_id' => $order->id,
                    'provider' => 'manual',
                    'method' => $request->payment_method,
                    'amount' => $order->grand_total,
                    'status' => 'pending',
                    'proof_path' => $proofPath,
                ]);

                return $order;
            }); // end transaction

            // clear cart
            $request->session()->forget('cart.items');

            return redirect()->route('account.profile')->with('success', 'Order placed successfully. Check Activity for details.');
        } catch (\Throwable $e) {
            Log::error('Checkout error: ' . $e->getMessage());
            return back()->with('error', 'Failed to place order: ' . $e->getMessage());
        }
    }

}