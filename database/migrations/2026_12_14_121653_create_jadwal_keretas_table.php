<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_keretas', function (Blueprint $table) {
            $table->id();
            $table->string('id_jadwal')->unique();
            $table->string('gambar')->nullable();
            $table->string('nama_kereta');
            $table->string('stasiun_awal');
            $table->string('stasiun_tujuan');
            $table->dateTime('waktu_keberangkatan');
            $table->dateTime('waktu_kedatangan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_keretas');
    }
};