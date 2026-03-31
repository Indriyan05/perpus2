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
        Schema::table('pengembalians', function (Blueprint $table) {
            // Hapus kolom lama
            $table->dropColumn(['nama_user', 'judul_buku']);
            
            // Tambah kolom baru dengan foreign key
            $table->foreignId('user_id')->after('id')->constrained('users')->onDelete('cascade');
            $table->foreignId('buku_id')->after('user_id')->constrained('bukus')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            // Kembalikan kolom lama
            $table->string('nama_user')->after('id');
            $table->string('judul_buku')->after('nama_user');
            
            // Hapus foreign key dan kolom baru
            $table->dropForeign(['user_id']);
            $table->dropForeign(['buku_id']);
            $table->dropColumn(['user_id', 'buku_id']);
        });
    }
};
