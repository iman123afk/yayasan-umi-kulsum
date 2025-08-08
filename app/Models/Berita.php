<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Berita extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'beritas';
    
    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'gambar'
    ];

    /**
     * Get the route key name for Laravel.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
} 