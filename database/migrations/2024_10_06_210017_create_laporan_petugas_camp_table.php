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
        Schema::create('laporan_petugas_camp', function (Blueprint $table) {
            $table->id('laporan_id');
            $table->unsignedBigInteger('camp_camp_id');
            $table->unsignedBigInteger('user_user_id');
            $table->unsignedBigInteger('bencana_id_bencana');
            $table->date('tanggal_laporan');
            $table->string('judul', 255);
            $table->text('gambar_laporan')->nullable();
            $table->text('isi_laporan');
            $table->foreign('camp_camp_id')->references('id_camp')->on('camps')->onDelete('cascade');
            $table->foreign('user_user_id')->references('id_user')->on('user')->onDelete('cascade');
            $table->foreign('bencana_id_bencana')->references('id_bencana')->on('bencana')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_petugas_camp');
    }
};
