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
        Schema::create('stok_logistik_camp', function (Blueprint $table) {
            $table->unsignedBigInteger('camp_id_camp');
            $table->unsignedBigInteger('logistikpusat_id_stok_pusat');
            $table->integer('sisa_stok_camp');
            $table->primary(['camp_id_camp', 'logistikpusat_id_stok_pusat']);
            $table->foreign('camp_id_camp')->references('id_camp')->on('camps')->onDelete('cascade');
            $table->foreign('logistikpusat_id_stok_pusat')->references('id_stok_pusat')->on('logistik_pusat')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_logistik_camp');
    }
};
