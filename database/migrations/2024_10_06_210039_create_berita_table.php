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
        Schema::create('berita', function (Blueprint $table) {
            $table->id('berita_id_berita');
            $table->string('judul_berita', 255);
            $table->text('gambar');
            $table->text('konten_lengkap');
            $table->unsignedBigInteger('admin_id_admin');
            $table->foreign('admin_id_admin')->references('id_admin')->on('admin')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
