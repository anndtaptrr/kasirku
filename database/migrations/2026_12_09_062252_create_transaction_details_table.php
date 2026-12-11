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
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id') //Relasi ke transaksi
                  ->constrained('transactions')
                  ->cascadeOnDelete();

            $table->foreignId('product_id') //Produk yang dibeli
                  ->constrained('products')
                  ->restrictOnDelete();

            $table->integer('quantity'); //Jumlah produk

            $table->decimal('purchase_price', 12, 2); //Harga modal saat transaksi
            $table->decimal('selling_price', 12, 2); //Harga jual saat transaksi

            $table->decimal('discount', 12, 2)->default(0); //Diskon produk
            $table->decimal('subtotal', 12, 2); //Total harga produk

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
