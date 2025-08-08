<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;
use Illuminate\Support\Facades\Cache;

class Galeri extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'galeri';
    
    protected $fillable = [
        'title',
        'image_path',
        'keterangan'
    ];

    protected $appends = [
        'image_url',
        'thumbnail_url'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Boot function untuk menangani events
     */
    protected static function boot()
    {
        parent::boot();

        // Ketika data ditambah/diubah/dihapus, hapus cache
        static::created(function () {
            Cache::flush();
        });

        static::updated(function () {
            Cache::flush();
        });

        static::deleted(function () {
            Cache::flush();
        });
    }

    public function getImageUrlAttribute()
    {
        return Cache::remember('galeri_image_url_' . $this->id, 3600, function () {
            return asset('storage/' . $this->image_path);
        });
    }

    public function getThumbnailUrlAttribute()
    {
        return Cache::remember('galeri_thumbnail_url_' . $this->id, 3600, function () {
            // Jika tidak ada thumbnail khusus, pakai image asli
            return asset('storage/' . $this->image_path);
        });
    }
} 