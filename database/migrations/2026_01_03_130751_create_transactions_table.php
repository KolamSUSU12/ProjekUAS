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
            // Disambungkan ke tabel customer (bisa null jika pembeli umum/lewat)
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            // Disambungkan ke tabel user (kasir yang melayani)
            $table->foreignId('user_id')->constrained('users');
            $table->string('no_faktur'); // Kode unik struk, misal: INV-2023001
            $table->dateTime('tgl_transaksi');
            $table->decimal('total_bayar', 12, 0); // Total uang yang harus dibayar
            $table->decimal('uang_diterima', 12, 0); // Uang tunai dari pembeli
            $table->decimal('kembalian', 12, 0);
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
