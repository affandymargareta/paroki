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
        Schema::create('gemas', function (Blueprint $table) {
            $table->id();
            $table->text('nama_lengkap')->nullable();// Nama lengkap
            $table->text('no_telepon')->nullable();// No Telpon / Handphone
            $table->text('iklan')->nullable();// Jenis Iklan
            $table->text('sample_gambar')->nullable()->nullable(); // Sample Gambar (file path)
            $table->text('keterangan')->nullable(); // Keterangan
            $table->date('tanggal_mulai')->nullable(); // Tanggal Mulai
            $table->date('tanggal_akhir')->nullable(); // Tanggal Akhir
            $table->string('jumlah_transfer')->nullable(); // Jumlah Transfer
            $table->text('bukti_transfer')->nullable(); // Bukti Transfer (file path)
            $table->text('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gemas');
    }
};
