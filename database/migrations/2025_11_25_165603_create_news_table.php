<?php

// database/migrations/*_create_news_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(); // User yang mengunggah
            $table->string('title');
            $table->text('content');
            $table->string('category'); // Sederhana: Menyimpan nama kategori
            $table->string('main_image_path')->nullable(); // Path gambar utama
            $table->enum('status', ['Draft', 'Menunggu Review', 'Sedang Ditinjau', 'Diterbitkan', 'Ditolak'])->default('Menunggu Review');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};

