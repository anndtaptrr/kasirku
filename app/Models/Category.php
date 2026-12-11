<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
    ]; //Menentukan kolom mana yang boleh diisi melalui mass assignment

    public function products(): HasMany
    {
        return $this->hasMany(Product::class); //Menunjukkan model yang berhubungan dengan kategori
    }
}
