<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'subtotal',
        'discount',
        'tax',
        'total',
        'paid_amount',
        'change_amount',
        'payment_method',
        'status',
        'notes',
    ];

    public function user(): BelongsTo //Satu transaksi dimiliki oleh satu user (kasir)
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany //Satu transaksi bisa memiliki banyak detail produk
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
