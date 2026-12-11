<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_number')->unique(); // nomor pengeluaran otomatis
            $table->string('category'); // kategori pengeluaran
            $table->string('description'); // keterangan pengeluaran
            $table->decimal('amount', 15, 2); // nominal pengeluaran
            $table->date('expense_date'); // tanggal pengeluaran
            $table->string('notes')->nullable(); // catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
