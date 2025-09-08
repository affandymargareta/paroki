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
        Schema::create('prasaranas', function (Blueprint $table) {
            $table->id();
            $table->text('nama_lengkap')->nullable();// Nama Lengkap
            $table->text('no_telepon')->nullable(); // No Telpon / No Handphone
            $table->text('sarana_prasarana')->nullable(); // Sarana Prasarana (Dekorasi atau Peralatan)
            $table->date('tanggal_mulai')->nullable(); // Tanggal Mulai
            $table->date('tanggal_akhir')->nullable();// Tanggal Akhir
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
        Schema::dropIfExists('prasaranas');
    }
};
