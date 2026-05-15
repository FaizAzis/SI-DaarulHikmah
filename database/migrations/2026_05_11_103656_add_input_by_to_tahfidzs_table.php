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
        Schema::table('tahfidz', function (Blueprint $table) {
            // Tambahkan kolom input_by sebagai foreign key
            $table->foreignId('input_by')->nullable()->after('catatan')->constrained('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('tahfidz', function (Blueprint $table) {
            // Hapus foreign key dan kolomnya jika migrasi di-rollback
            $table->dropForeign(['input_by']);
            $table->dropColumn('input_by');
        });
    }
};
