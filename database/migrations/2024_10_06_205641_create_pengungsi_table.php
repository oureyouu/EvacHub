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
        Schema::create('pengungsi', function (Blueprint $table) {
            $table->id('id_pengungsi');
            $table->string('nama_pengungsi', 255);
            $table->enum('jenis_kelamin_pengungsi', ['LAKI LAKI', 'PEREMPUAN']);
            $table->string('nik_pengungsi', 16);
            $table->integer('usia_pengungsi');
            $table->text('alamat_pengungsi');
            $table->enum('kondisi_kesehatan_pengungsi', ['sehat', 'sakit ringan', 'sakit berat']);
            $table->date('tanggal_mengungsi');
            $table->unsignedBigInteger('camp_id_camp')->nullable();
            $table->unsignedBigInteger('bencana_id_bencana')->nullable();
            $table->foreign('camp_id_camp')->references('id_camp')->on('camps')->onDelete('cascade');
            $table->foreign('bencana_id_bencana')->references('id_bencana')->on('bencana')->onDelete('cascade');
            
            // Hapus timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengungsi');
    }
};
