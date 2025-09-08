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
        Schema::create('ruang_rapats', function (Blueprint $table) {
            $table->id();
            $table->text('nama_lengkap')->nullable();
            $table->text('no_telepon')->nullable();
            $table->text('jabatan')->nullable();
            $table->text('ruang_rapat')->nullable();
            $table->date('check_in')->nullable();
            $table->time('time_check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->time('time_check_out')->nullable();
            $table->text('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ruang_rapats');
    }
};
