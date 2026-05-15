<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // database/migrations/xxxx_xx_xx_xxxxxx_create_tahfidz_table.php
    public function up()
    {
        Schema::create('tahfidz', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santris_id')->constrained('santris')->onDelete('cascade');
            $table->foreignId('surah_id')->constrained('surah'); // Mengambil ID dari tabel surah
            $table->date('tanggal');
            $table->integer('ayat_mulai');
            $table->integer('ayat_akhir');
            $table->enum('predikat', ['A', 'B', 'C', 'D']);
            $table->enum('tipe_setoran', ['ziyadah', 'murojaah']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tahfidzs');
    }
};
