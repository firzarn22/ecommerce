<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->latest()->paginate(10);
        return view('users.account.profile', compact('user', 'orders'));
    }

    public function showOrder(Request $request, $orderId)
    {
        $order = $request->user()->orders()->with('items.product')->findOrFail($orderId);
        return view('users.account.order', compact('order'));
    }
}