<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'status',
        'payment_status',
        'items_total',
        'shipping_cost',
        'grand_total',
        'payment_method',
        'paid_at',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal',
        'shipping_courier',
        'shipping_tracking_no',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    // 🔹 Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 Relasi ke item pesanan
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // 🔹 Relasi ke pembayaran
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // 🔹 Total format rupiah
    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->grand_total, 0, ',', '.');
    }

    // 🔹 Generate kode order otomatis
    protected static function booted()
    {
        static::creating(function ($order) {
            $order->order_code = 'ORD-' . now()->format('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        });
    }
}