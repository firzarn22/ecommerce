<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'unit_price',
        'quantity',
        'subtotal',
    ];

    // 🔹 Relasi ke order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // 🔹 Relasi ke produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 🔹 Harga format rupiah
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
}