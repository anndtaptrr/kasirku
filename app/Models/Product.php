<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sku',
        'barcode',
        'name',
        'description',
        'purchase_price',
        'selling_price',
        'stock',
        'minimum_stock',
        'unit',
        'image',
        'is_active',
    ];

    public function category(): BelongsTo //Produk dimiliki satu kategori
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails(): HasMany //Produk bisa muncul di banyak detail transaksi
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function stockMovements(): HasMany //Produk bisa memiliki banyak catatan perubahan stok
    {
        return $this->hasMany(StockMovement::class);
    }
}
