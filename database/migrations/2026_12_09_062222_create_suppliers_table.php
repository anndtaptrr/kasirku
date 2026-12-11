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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); //Nama pemasok
            $table->string('phone', 20)->nullable(); //Nomor telepon
            $table->string('email')->nullable(); //Email pemasok
            $table->text('address')->nullable(); //Alamat Pemasok

            $table->string('company_name')->nullable(); //Nama perusahaan

            $table->boolean('is_active')->default(true); //Status pemasok

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
