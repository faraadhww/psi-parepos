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
        Schema::table('news', function (Blueprint $table) {
            // Menambahkan kolom reviewer_id sebagai foreign key yang bisa null
            // Foreign key ini merujuk ke tabel 'users' karena reviewer adalah User (Wartawan/Editor)
            $table->foreignId('reviewer_id')
                  ->nullable() // Memungkinkan kolom kosong (sebelum tugas diambil)
                  ->constrained('users') // Terikat ke tabel 'users'
                  ->after('user_id'); // Posisikan setelah kolom user_id
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // 1. Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['reviewer_id']);
            
            // 2. Hapus kolom
            $table->dropColumn('reviewer_id');
        });
    }
};