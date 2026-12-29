<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\GameScore;
use App\Models\Material;
use App\Models\Question;
use App\Models\Teacher;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');
        $passThreshold = AppSetting::getInt('pass_threshold', (int) config('liternum.pass_threshold', 70));

        $totalTeachers = Teacher::count();
        $totalSchools = Teacher::distinct('school')->count('school');
        $totalSessions = GameScore::count();
        $avgScore = $totalSessions > 0 ? (int) round((float) GameScore::avg('percentage')) : 0;
        $passedSessions = GameScore::where('passed', true)->count();
        $passRate = $totalSessions > 0 ? (int) round(($passedSessions / $totalSessions) * 100) : 0;

        $totalQuestions = Question::count();
        $customQuestions = Question::where('is_custom', true)->count();
        $totalMaterials = Material::count();

        // 3x3 Question distribution matrix
        $matrix = [];
        foreach ($subjects as $subId => $sub) {
            $row = ['subject' => $sub, 'levels' => [], 'total' => 0];
            foreach ($levels as $lvlId => $lvl) {
                $cnt = Question::where('subject', $subId)->where('level', $lvlId)->count();
                $row['levels'][$lvlId] = $cnt;
                $row['total'] += $cnt;
            }
            $matrix[] = $row;
        }

        // Subject performance stats
        $subjectStats = [];
        foreach ($subjects as $subId => $sub) {
            $q = GameScore::where('is_mixed', false)->where('subject', $subId);
            $cnt = $q->count();
            $avg = $cnt > 0 ? (int) round((float) $q->avg('percentage')) : 0;
            $passed = $cnt > 0 ? (int) round((GameScore::where('is_mixed', false)->where('subject', $subId)->where('passed', true)->count() / $cnt) * 100) : 0;
            $subjectStats[] = [
                'emoji' => $sub['emoji'],
                'game_name' => $sub['game_name'],
                'name' => $sub['name'],
                'color' => $sub['color'],
                'sessions' => $cnt,
                'avg' => $avg,
                'pass_rate' => $passed,
            ];
        }

        // Top 5 teachers by total points
        $topTeachers = Teacher::with('scores')
            ->get()
            ->map(function (Teacher $t) {
                return [
                    'id' => $t->id,
                    'name' => $t->name,
                    'school' => $t->school,
                    'sessions' => $t->scores->count(),
                    'levels_passed' => $t->passedLevelsCount(),
                    'total_points' => (int) $t->scores->sum('points') + (int) $t->bonus_points,
                ];
            })
            ->sortByDesc('total_points')
            ->take(5)
            ->values();

        // Recent 8 game activities
        $recentScores = GameScore::with('teacher')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'subjects',
            'levels',
            'passThreshold',
            'totalTeachers',
            'totalSchools',
            'totalSessions',
            'avgScore',
            'passRate',
            'totalQuestions',
            'customQuestions',
            'totalMaterials',
            'matrix',
            'subjectStats',
            'topTeachers',
            'recentScores'
        ));
    }
}
