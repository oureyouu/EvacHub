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
        Schema::create('user', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama_user', 255);
            $table->string('email_user', 255)->unique();
            $table->string('nomortelepon_user', 15);
            $table->text('alamat_user');
            $table->string('nik_user', 16);
            $table->date('tanggal_lahir_user');
            $table->string('password_user', 255);
            $table->enum('jenis_kelamin_user', ['Pria', 'Wanita']);
            $table->enum('status_pengajuan', ['diproses', 'diterima', 'ditolak'])->nullable();
            $table->unsignedBigInteger('admin_id_admin');
            $table->text('catatan_admin')->nullable();
            $table->date('tanggal_verifikasi')->nullable();
            $table->unsignedBigInteger('camp_id_camp')->nullable();
            $table->foreign('admin_id_admin')->references('id_admin')->on('admin')->onDelete('cascade');
            $table->foreign('camp_id_camp')->references('id_camp')->on('camps')->onDelete('cascade');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
