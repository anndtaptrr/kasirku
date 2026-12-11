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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id') //Produk yang stoknya berubah
                  ->constrained('products') 
                  ->restrictOnDelete();

            $table->foreignId('supplier_id') //Pemasok jika berkaitan dengan stok masuk
                  ->nullable()
                  ->constrained('suppliers')
                  ->nullOnDelete();

            $table->foreignId('user_id') //Pengguna yang mencatat
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->enum('type', [
                'in',
                'out',
                'adjustment'
            ]); //Jenis perubahan stok

            $table->integer('quantity'); //Jumlah perubahan

            $table->integer('stock_before'); //Stok sebelum perubahan
            $table->integer('stock_after'); //Stok setelah perubahan

            $table->text('notes')->nullable(); //Keterangan

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
