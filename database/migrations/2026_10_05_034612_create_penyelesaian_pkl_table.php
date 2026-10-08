<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyelesaian_pkl', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('peserta_id');
            $table->date('tanggal_selesai');
            $table->text('catatan')->nullable();
            $table->string('nomor_surat', 100)->nullable();
            $table->string('file_penilaian_kampus')->nullable();
            $table->timestamps();

            $table->foreign('peserta_id')->references('id')->on('peserta')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyelesaian_pkl');
    }
};