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
        Schema::create('logistik_pusat', function (Blueprint $table) {
            $table->id('id_stok_pusat');
            $table->unsignedBigInteger('masterlogistik_id_barang');
            $table->integer('stok_barang_pusat');
            $table->date('tanggal_masuk');
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->foreign('masterlogistik_id_barang')->references('id_barang')->on('master_logistik')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logistik_pusat');
    }
};
