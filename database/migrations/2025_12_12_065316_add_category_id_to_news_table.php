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
            
            // 1. Tambahkan kolom category_id
            // unsignedBigInteger digunakan untuk menampung ID dari tabel lain.
            // nullable agar data 'news' yang sudah ada tidak error
            // after('category') agar kolom diletakkan setelah kolom 'category' (sesuai data yang Anda miliki)
            $table->unsignedBigInteger('category_id')->nullable()->after('category');
            
            // 2. (Opsional tapi Direkomendasikan) Tentukan sebagai Foreign Key
            // Asumsi: Anda memiliki tabel 'categories'
            // $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            
            // 1. Hapus Foreign Key sebelum menghapus kolom (jika Anda menggunakannya)
            // if (Schema::hasColumn('news', 'category_id')) {
            //     $table->dropForeign(['category_id']);
            // }
            
            // 2. Hapus kolom category_id
            $table->dropColumn('category_id');
        });
    }
};