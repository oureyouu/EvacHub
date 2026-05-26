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
        Schema::create('master_logistik', function (Blueprint $table) {
            $table->id('id_barang');
            $table->string('nama_barang', 255);
            $table->enum('kategori_barang', ['sandang', 'pangan', 'lainnya']);
            $table->string('satuan_barang', 50);
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_logistik');
    }
};
