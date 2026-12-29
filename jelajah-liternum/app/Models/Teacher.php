<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Teacher extends Model
{
    protected $fillable = [
        'name',
        'school',
        'bonus_points',
        'questions_per_level',
        'last_login_at',
    ];

    protected function casts(): array
    {
        return [
            'last_login_at' => 'datetime',
            'bonus_points' => 'integer',
            'questions_per_level' => 'integer',
        ];
    }

    public function scores(): HasMany
    {
        return $this->hasMany(GameScore::class)->latest();
    }

    public function readMaterials(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'teacher_material_reads')->withTimestamps();
    }

    public function customQuestions(): HasMany
    {
        return $this->hasMany(Question::class)->where('is_custom', true);
    }

    public function claimedMissionKeys(): array
    {
        return DB::table('teacher_mission_claims')
            ->where('teacher_id', $this->id)
            ->pluck('mission_key')
            ->all();
    }

    public function totalPoints(): int
    {
        return (int) $this->scores()->sum('points') + (int) $this->bonus_points;
    }

    public function unlockedLevel(string $subject): int
    {
        $maxPassed = (int) $this->scores()
            ->where('is_mixed', false)
            ->where('subject', $subject)
            ->where('passed', true)
            ->max('level');

        return min(3, max(1, $maxPassed + 1));
    }

    public function passedLevelsCount(): int
    {
        $count = 0;
        foreach (array_keys(config('liternum.subjects')) as $subject) {
            $passed = $this->scores()
                ->where('is_mixed', false)
                ->where('subject', $subject)
                ->where('passed', true)
                ->distinct('level')
                ->count('level');
            $count += $passed;
        }
        return $count;
    }

    public function missionStats(): array
    {
        $scores = $this->scores()->get(['subject', 'is_mixed', 'passed']);
        return [
            'total_games' => $scores->count(),
            'passed_games' => $scores->where('is_mixed', false)->where('passed', true)->count(),
            'mixed_games' => $scores->where('is_mixed', true)->count(),
            'read_materi_count' => $this->readMaterials()->count(),
            'custom_questions_count' => Question::where('is_custom', true)->count(),
            'subjects_played_count' => $scores->where('is_mixed', false)->pluck('subject')->unique()->count(),
        ];
    }
}
