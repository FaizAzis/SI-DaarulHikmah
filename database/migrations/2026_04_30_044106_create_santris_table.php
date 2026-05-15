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
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->string('namaLengkap');
            $table->string('kelas'); // Misal: 7-A, 8-B
            $table->integer('angkatan'); // Misal: 2024
            $table->string('nis')->unique();
            $table->enum('jenisKelamin', ['L', 'P']);
            $table->string('tempatLahir');
            $table->date('tanggalLahir');
            $table->text('alamat');
            $table->enum('statusSantri', ['aktif', 'tidak aktif'])->default('aktif');
            $table->year('tahunMasuk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santris');
    }
};
