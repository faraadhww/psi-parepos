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
            // Menambahkan kolom rejection_reason (teks untuk alasan penolakan)
            $table->text('rejection_reason')->nullable()->after('reviewer_id'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // Hapus kolom rejection_reason
            $table->dropColumn('rejection_reason');
        });
    }
};