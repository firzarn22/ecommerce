<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'provider',
        'method',
        'amount',
        'status',
        'proof_path',
        // 'transaction_id',
        // 'payload',
        'paid_at',
    ];

    // protected $casts = [
    //     'payload' => 'array',
    //     'paid_at' => 'datetime',
    // ];

    // 🔹 Relasi ke order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // 🔹 Format jumlah pembayaran
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}