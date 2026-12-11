<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'purchase_price',
        'selling_price',
        'discount',
        'subtotal',
    ];

    public function transaction(): BelongsTo //Detail ini milik satu transaksi
    {
        return $this->belongsTo(Transaction::class); 
    }

    public function product(): BelongsTo // Detail ini mengacu pada satu produk
    {
        return $this->belongsTo(Product::class); 
    }
}
