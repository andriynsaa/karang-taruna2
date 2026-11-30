<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $table = 'activities';

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'tanggal',
        'lokasi',
        'gambar',
        'galeri',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'galeri' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
