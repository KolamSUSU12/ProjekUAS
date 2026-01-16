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
            // Kunci ke tabel transaksi utama
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            // Kunci ke tabel produk
            $table->foreignId('product_id')->constrained('products');
            $table->integer('jumlah_beli'); // Berapa pcs/kg yang dibeli
            $table->decimal('harga_saat_itu', 12, 0); // Harga saat transaksi (penting jika harga barang naik turun)
            $table->decimal('subtotal', 12, 0); // jumlah_beli * harga_saat_itu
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
