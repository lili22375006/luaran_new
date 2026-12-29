<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameScore extends Model
{
    protected $fillable = [
        'teacher_id',
        'subject',
        'level',
        'is_mixed',
        'correct_count',
        'wrong_count',
        'total_questions',
        'percentage',
        'points',
        'best_combo',
        'duration_sec',
        'passed',
        'answers',
    ];

    protected function casts(): array
    {
        return [
            'is_mixed' => 'boolean',
            'passed' => 'boolean',
            'answers' => 'array',
            'level' => 'integer',
            'correct_count' => 'integer',
            'wrong_count' => 'integer',
            'total_questions' => 'integer',
            'percentage' => 'integer',
            'points' => 'integer',
            'best_combo' => 'integer',
            'duration_sec' => 'integer',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
