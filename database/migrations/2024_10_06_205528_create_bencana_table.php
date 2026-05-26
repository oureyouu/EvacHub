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
        
        Schema::create('bencana', function (Blueprint $table) {
            $table->id('id_bencana');
            $table->string('nama_bencana', 255);
            $table->string('lokasi', 255);
            $table->decimal('magnitudo', 5, 2);
            $table->decimal('kedalaman', 5, 2)->nullable();
            $table->decimal('ketinggian', 5, 2)->nullable();
            $table->enum('status', ['aktif', 'selesai']);
            $table->date('tanggal_terjadi');
            $table->text('deskripsi');
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bencana');
    }
};
