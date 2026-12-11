<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'company_name',
        'is_active',
    ];

    public function stockMovements(): HasMany //Satu supplies bisa memiliki banyak catatan stok masuk
    {
        return $this->hasMany(StockMovement::class);
    }
}
