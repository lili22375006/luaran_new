<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function menu(Request $request): View
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');
        $scores = $teacher->scores()->where('is_mixed', false)->get();

        $gameCards = [];
        foreach ($subjects as $subId => $sub) {
            $unlockedMax = $teacher->unlockedLevel($subId);
            $levelRows = [];
            foreach ($levels as $lvlId => $lvl) {
                $attempts = $scores->where('subject', $subId)->where('level', $lvlId);
                $best = $attempts->isNotEmpty() ? (int) $attempts->max('percentage') : null;
                $passed = $attempts->contains('passed', true);
                $levelRows[] = [
                    'id' => $lvlId,
                    'name' => $lvl['name'],
                    'unlocked' => $lvlId <= $unlockedMax,
                    'best' => $best,
                    'passed' => $passed,
                ];
            }
            $gameCards[] = array_merge($sub, ['levels' => $levelRows]);
        }

        $totalLevels = count($subjects) * count($levels);
        $passedLevels = $teacher->passedLevelsCount();
        $progressPct = $totalLevels > 0 ? (int) round(($passedLevels / $totalLevels) * 100) : 0;
        $totalPoints = $teacher->totalPoints();
        $qpl = in_array($teacher->questions_per_level, [3, 5], true) ? $teacher->questions_per_level : 3;
        $passThreshold = AppSetting::getInt('pass_threshold', (int) config('liternum.pass_threshold', 70));
        $minCorrect = (int) ceil(($passThreshold / 100) * $qpl);

        return view('menu.index', compact(
            'teacher',
            'gameCards',
            'totalLevels',
            'passedLevels',
            'progressPct',
            'totalPoints',
            'qpl',
            'minCorrect'
        ));
    }

    public function updateMode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'questions_per_level' => ['required', 'in:3,5'],
        ]);

        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $teacher->update(['questions_per_level' => (int) $validated['questions_per_level']]);

        return redirect()->route('menu');
    }

    public function panduan(): View
    {
        $subjects = config('liternum.subjects');
        return view('panduan.index', compact('subjects'));
    }
}
