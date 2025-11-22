<?php

namespace App\Http\Controllers\User;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // ambil beberapa kategori & produk featured untuk ditampilkan di home
        $categories = Category::where('is_active', true)
            ->orderBy('created_at','desc')
            ->take(8)
            ->get();

        // contoh: produk terbaru / featured (ubah query sesuai kolommu)
        $products = Product::where('is_active', true)
            ->latest()
            ->take(12)
            ->get();

        return view('users.home.index', compact('categories','products'));
    }
}