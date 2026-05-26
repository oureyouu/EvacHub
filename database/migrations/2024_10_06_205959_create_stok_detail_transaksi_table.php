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
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->unsignedBigInteger('transaksilogistik_id_transaksi');
            $table->unsignedBigInteger('masterlogistik_id_barang');
            $table->integer('kuantitas_distribusi');
            $table->primary(['transaksilogistik_id_transaksi', 'masterlogistik_id_barang']);
            $table->foreign('transaksilogistik_id_transaksi')->references('id_transaksi')->on('transaksi_logistik')->onDelete('cascade');
            $table->foreign('masterlogistik_id_barang')->references('id_barang')->on('master_logistik')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};
