<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id') //Relasi ke kategori
                  -> constrained('categories')
                  ->restrictOnDelete();
            $table->string('sku')->unique(); //Kode unik produk

            $table->string('barcode')->nullable()->unique(); //Kode barcode produk
                $table->string('name');
                $table->text('description')->nullable();

                $table->decimal('purchase_price', 12, 2); //Harga beli
                $table->decimal('selling_price', 12, 2); //Harga jual

                $table->integer('stock')->default(0); //Stok tersedia
                $table->integer('minimum_stock')->default(5); //Batas minimum stok

                $table->string('unit')->default('pcs'); //Satuan produk
                $table->string('image')->nullable(); 

                $table->boolean('is_active')->default(true); //Status produk aktif

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
