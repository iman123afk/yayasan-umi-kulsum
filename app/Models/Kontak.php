<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $fillable = [
        'alamat',
        'telepon',
        'wa',
        'email',
        'jam_layanan',
        'maps_url',
    ];
}
   