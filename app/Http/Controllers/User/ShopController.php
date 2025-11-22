<?php

namespace App\Http\Controllers\User;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ShopController extends Controller
{
    /**
     * Show shop home: list categories + some products (featured/new).
     */
    public function index()
    {
        // ambil kategori aktif
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        // ambil produk terbaru / featured
        $products = Product::where('is_active', true)
            ->latest()
            ->take(12)
            ->get();

        return view('users.shop.index', compact('categories','products'));
    }

    /**
     * Show products for one category.
     * $category is slug from route.
     */
    public function category($category)
    {
        // cari category by slug
        $cat = Category::where('slug', $category)->firstOrFail();

        // ambil produk kategori ini, paginate
        $products = Product::where('category_id', $cat->id)
            ->where('is_active', true)
            ->latest()
            ->paginate(18);

        // pass simple array-ish to keep view compatible with your current blade (you used $cat['name'] etc)
        return view('users.shop.show', [
            'cat' => $cat,
            'products' => $products
        ]);
    }

}
