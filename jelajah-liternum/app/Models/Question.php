<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'code',
        'subject',
        'level',
        'topic',
        'question',
        'options',
        'correct_index',
        'steps',
        'is_custom',
        'teacher_id',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'steps' => 'array',
            'level' => 'integer',
            'correct_index' => 'integer',
            'is_custom' => 'boolean',
        ];
    }
}
