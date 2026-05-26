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
        Schema::create('camps', function (Blueprint $table) {
            $table->id('id_camp');
            $table->string('nama_camp', 255);
            $table->string('lokasi', 255);
            $table->enum('status_camp', ['tersedia', 'penuh']);
            $table->integer('kapasitas');
            $table->unsignedBigInteger('bencana_id_bencana');
            $table->foreign('bencana_id_bencana')->references('id_bencana')->on('bencana')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camps');
    }
};
