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
    Schema::create('tb_barang', function (Blueprint $table) {
        $table->date('tanggal')->nullable();
        $table->string('kode_pengadaan', 30)->nullable();
        $table->string('nama_barang', 100)->nullable();
        $table->string('kode_barang', 30)->primary();
        $table->string('merk', 50)->nullable();
        $table->string('bahan', 100)->nullable();
        $table->string('asal', 100)->nullable();
        $table->integer('banyak_barang')->nullable();
        $table->decimal('harga_satuan', 15, 2)->nullable();
        $table->decimal('nilai_kontrak', 15, 2)->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
