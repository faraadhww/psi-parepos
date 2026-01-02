<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'user_id',
        'reviewer_id', 
        'rejection_reason', 
        'title',
        'slug',
        'content',
        'category',
        'category_id',
        'main_image_path',
        'status',
        'published_at',
    ];

    // Mengubah string tanggal menjadi objek agar tidak error saat di-format di Blade
    protected $casts = [
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke User (Wartawan)
    public function user() 
    { 
        return $this->belongsTo(User::class, 'user_id'); 
    }

    // Relasi ke Reviewer (Editor)
    public function reviewer() 
    { 
        return $this->belongsTo(User::class, 'reviewer_id'); 
    }
}