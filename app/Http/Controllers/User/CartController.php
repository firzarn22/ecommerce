<?php

namespace App\Http\Controllers\User;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    protected $sessionKey = 'cart.items';

    // tampilkan cart
    public function index(Request $request)
    {
        $items = $request->session()->get($this->sessionKey, []);
        // convert to collection for convenience
        $items = collect($items);
        // total
        $itemsTotal = $items->sum(fn($i) => $i['price'] * $i['qty']);
        $shipping = 0; // contoh
        $grand = $itemsTotal + $shipping;

        return view('users.cart.index', compact('items','itemsTotal','shipping','grand'));
    }

        // tambah ke cart
    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $qty = $data['qty'] ?? 1;

        $cart = $request->session()->get($this->sessionKey, []);

        // kunci berdasarkan product id
        $key = (string)$product->id;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
        } else {
            $cart[$key] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (int) $product->price,
                'image' => $product->image_path ? 'storage/' . $product->image_path : null,
                'qty' => $qty,
            ];
        }

        $request->session()->put($this->sessionKey, $cart);

        // jika request AJAX / fetch -> return json
        if ($request->wantsJson()) {
            return response()->json(['ok'=>true,'message'=>'Product added to cart','cart_count'=>count($cart)]);
        }

        return back()->with('success','Product added to cart.');
    }

    // update quantities (expects items => ['product_id'=>qty,...] or single product_id & qty)
    public function update(Request $request)
    {
        $request->validate([
            'items' => 'nullable|array',
            'items.*' => 'integer|min:0',
            'product_id' => 'nullable|integer|exists:products,id',
            'qty' => 'nullable|integer|min:0',
        ]);

        $cart = $request->session()->get($this->sessionKey, []);

        // if items array provided (bulk update)
        if ($request->filled('items') && is_array($request->items)) {
            foreach ($request->items as $id => $qty) {
                $key = (string)$id;
                if (isset($cart[$key])) {
                    if ((int)$qty <= 0) {
                        unset($cart[$key]);
                    } else {
                        $cart[$key]['qty'] = (int)$qty;
                    }
                }
            }
        }

        // single update
        if ($request->filled('product_id') && $request->filled('qty')) {
            $key = (string)$request->product_id;
            if (isset($cart[$key])) {
                if ((int)$request->qty <= 0) {
                    unset($cart[$key]);
                } else {
                    $cart[$key]['qty'] = (int)$request->qty;
                }
            }
        }

        $request->session()->put($this->sessionKey, $cart);

        if ($request->wantsJson()) {
            return response()->json(['ok'=>true,'message'=>'Cart updated.']);
        }

        return back()->with('success','Cart updated.');
    }

    // remove item (product_id)
    public function remove(Request $request)
    {
        $data = $request->validate(['product_id' => 'required|integer']);
        $cart = $request->session()->get($this->sessionKey, []);
        $key = (string)$data['product_id'];
        if (isset($cart[$key])) {
            unset($cart[$key]);
            $request->session()->put($this->sessionKey, $cart);
        }
        if ($request->wantsJson()) {
            return response()->json(['ok'=>true,'message'=>'Item removed.']);
        }
        return back()->with('success','Item removed.');
    }

    // clear cart
    public function clear(Request $request)
    {
        $request->session()->forget($this->sessionKey);
        if ($request->wantsJson()) {
            return response()->json(['ok'=>true,'message'=>'Cart cleared.']);
        }
        return back()->with('success','Cart cleared.');
    }
}