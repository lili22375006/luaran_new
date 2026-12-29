<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'code',
        'subject',
        'level',
        'title',
        'summary',
        'points',
        'example',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'array',
            'level' => 'integer',
        ];
    }
}
