<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryYear extends Model
{
    protected $fillable = [
        'year',
        'photos',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'photos' => 'array',
        ];
    }
}
