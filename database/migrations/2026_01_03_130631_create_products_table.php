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
            $table->string('kode_barang')->unique(); // Untuk scan barcode (opsional)
            $table->string('nama_barang');           // Misal: Beras Pandan Wangi 5kg
            $table->string('kategori');              // Misal: Makanan Pokok, Minuman, Kebersihan
            $table->integer('harga_beli');           // Untuk hitung untung rugi
            $table->integer('harga_jual');           // Harga ke konsumen
            $table->integer('stok');                 // Jumlah stok tersedia
            $table->string('satuan');                // Misal: pcs, kg, liter, dus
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
