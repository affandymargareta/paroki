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
        Schema::create('intensi_misas', function (Blueprint $table) {
            $table->id();
            $table->text('nama_lengkap')->nullable(); // Nama lengkap
            $table->text('no_telepon')->nullable();// No Telpon / Handphone
            $table->text('gereja')->nullable();// Gereja (Intensi Misa, Misa Pernikahan, dll)
            $table->text('keterangan_intensi')->nullable(); // Keterangan Intensi
            $table->date('tanggal_mulai')->nullable(); // Tanggal Pembacaan Mulai
            $table->date('tanggal_akhir')->nullable(); // Tanggal Pembacaan Akhir
            $table->text('misa')->nullable(); // Jenis Misa
            $table->string('jumlah_donasi')->nullable(); // Jumlah Donasi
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
        Schema::dropIfExists('intensi_misas');
    }
};
