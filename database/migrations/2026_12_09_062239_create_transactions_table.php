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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); //Nomor invoice unik
            $table->foreignId('user_id') //Kasir yang melayani
                  ->constrained('users')
                  ->restrictOnDelete(); //Memastikan akun kasir tidak bisa dihapus jika masih memiliki riwayat transaksi

            $table->decimal('subtotal', 12, 2); //Total sebelum diskon dan pajak
            $table->decimal('discount', 12, 2)->default(0); //Potongan harga
            $table->decimal('tax', 12, 2)->default(0); //Pajak
            $table->decimal('total', 12, 2); //Total pembayaran

            $table->decimal('paid_amount', 12, 2); //Uang yang dibayarkan
            $table->decimal('change_amount', 12, 2)->default(0); //Uang kembalian

            $table->enum('payment_method', [
                'cash',
                'transfer',
                'qris'
            ]); //Metode pembayaran

            $table->enum('status', [
                'completed',
                'cancelled'
            ])->default('completed'); //Status transaksi

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
