<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\GameScore;
use App\Models\Question;
use App\Models\Teacher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    public function play(Request $request, string $subject, int $level): View|RedirectResponse
    {
        $subjects = config('liternum.subjects');
        if (! array_key_exists($subject, $subjects) || ! in_array($level, [1, 2, 3], true)) {
            abort(404);
        }

        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $unlockedMax = $teacher->unlockedLevel($subject);
        if ($level > $unlockedMax) {
            return redirect()->route('menu')->with('toast', [
                'type' => 'amber',
                'message' => 'Level ini masih terkunci! Selesaikan level sebelumnya dengan benar minimal 70%.',
            ]);
        }

        $qpl = in_array($teacher->questions_per_level, [3, 5], true) ? $teacher->questions_per_level : 3;
        $questions = Question::where('subject', $subject)
            ->where('level', $level)
            ->inRandomOrder()
            ->limit($qpl)
            ->get();

        if ($questions->isEmpty()) {
            return redirect()->route('menu')->with('toast', [
                'type' => 'error',
                'message' => 'Belum ada soal untuk level ini. Silakan tambahkan di Bank Soal.',
            ]);
        }

        $gameConfig = [
            'isMixed' => false,
            'subject' => $subject,
            'level' => $level,
            'subjects' => $subjects,
            'levels' => config('liternum.levels'),
            'passThreshold' => AppSetting::getInt('pass_threshold', (int) config('liternum.pass_threshold')),
            'pointsPerCorrect' => AppSetting::getInt('points_per_correct', (int) config('liternum.points_per_correct')),
            'comboBonus' => AppSetting::getInt('combo_bonus', (int) config('liternum.combo_bonus')),
            'speedBonus' => AppSetting::getInt('speed_bonus', (int) config('liternum.speed_bonus')),
            'speedLimitSec' => AppSetting::getInt('speed_limit_sec', (int) config('liternum.speed_limit_sec')),
            'finishUrl' => route('game.finish'),
            'backUrl' => route('menu'),
            'questions' => $questions->map(fn ($q) => [
                'id' => $q->id,
                'subject' => $q->subject,
                'level' => $q->level,
                'topic' => $q->topic,
                'question' => $q->question,
                'options' => $q->options,
                'correctIndex' => $q->correct_index,
                'steps' => $q->steps,
            ])->values()->all(),
        ];

        return view('game.play', [
            'gameConfig' => $gameConfig,
            'pageTitle' => $subjects[$subject]['game_name'],
            'backUrl' => route('menu'),
        ]);
    }

    public function playMixed(Request $request): View|RedirectResponse
    {
        $subjects = config('liternum.subjects');
        $picked = collect();
        foreach (array_keys($subjects) as $subId) {
            $subQuestions = Question::where('subject', $subId)->inRandomOrder()->limit(2)->get();
            $picked = $picked->concat($subQuestions);
        }

        if ($picked->isEmpty()) {
            return redirect()->route('misi.index')->with('toast', [
                'type' => 'error',
                'message' => 'Belum ada soal tersedia untuk Misi Gabungan.',
            ]);
        }

        $questions = $picked->shuffle()->values();

        $gameConfig = [
            'isMixed' => true,
            'subject' => 'mixed',
            'level' => 0,
            'subjects' => $subjects,
            'levels' => config('liternum.levels'),
            'passThreshold' => AppSetting::getInt('pass_threshold', (int) config('liternum.pass_threshold')),
            'pointsPerCorrect' => AppSetting::getInt('points_per_correct', (int) config('liternum.points_per_correct')),
            'comboBonus' => AppSetting::getInt('combo_bonus', (int) config('liternum.combo_bonus')),
            'speedBonus' => AppSetting::getInt('speed_bonus', (int) config('liternum.speed_bonus')),
            'speedLimitSec' => AppSetting::getInt('speed_limit_sec', (int) config('liternum.speed_limit_sec')),
            'finishUrl' => route('game.finish'),
            'backUrl' => route('misi.index'),
            'questions' => $questions->map(fn ($q) => [
                'id' => $q->id,
                'subject' => $q->subject,
                'level' => $q->level,
                'topic' => $q->topic,
                'question' => $q->question,
                'options' => $q->options,
                'correctIndex' => $q->correct_index,
                'steps' => $q->steps,
            ])->values()->all(),
        ];

        return view('game.play', [
            'gameConfig' => $gameConfig,
            'pageTitle' => 'Misi Gabungan',
            'backUrl' => route('misi.index'),
        ]);
    }

    public function finish(Request $request): JsonResponse
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');

        $validated = $request->validate([
            'is_mixed' => ['required', 'boolean'],
            'subject' => ['required', 'in:matematika,bahasa,inggris,mixed'],
            'level' => ['required', 'integer', 'between:0,3'],
            'points' => ['required', 'integer', 'min:0'],
            'best_combo' => ['required', 'integer', 'min:0'],
            'duration_sec' => ['required', 'integer', 'min:0'],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question' => ['required', 'string'],
            'answers.*.options' => ['required', 'array'],
            'answers.*.selectedIndex' => ['required', 'integer', 'between:0,3'],
            'answers.*.correctIndex' => ['required', 'integer', 'between:0,3'],
            'answers.*.steps' => ['required', 'array'],
            'answers.*.isCorrect' => ['required', 'boolean'],
        ]);

        $total = count($validated['answers']);
        $correct = collect($validated['answers'])->where('isCorrect', true)->count();
        $wrong = $total - $correct;
        $pct = (int) round(($correct / $total) * 100);
        $passed = $pct >= AppSetting::getInt('pass_threshold', (int) config('liternum.pass_threshold'));

        $prevUnlocked = (! $validated['is_mixed']) ? $teacher->unlockedLevel($validated['subject']) : 1;

        $score = GameScore::create([
            'teacher_id' => $teacher->id,
            'subject' => $validated['subject'],
            'level' => (int) $validated['level'],
            'is_mixed' => (bool) $validated['is_mixed'],
            'correct_count' => $correct,
            'wrong_count' => $wrong,
            'total_questions' => $total,
            'percentage' => $pct,
            'points' => (int) $validated['points'],
            'best_combo' => (int) $validated['best_combo'],
            'duration_sec' => (int) $validated['duration_sec'],
            'passed' => $passed,
            'answers' => $validated['answers'],
        ]);

        $newUnlocked = (! $validated['is_mixed']) ? $teacher->unlockedLevel($validated['subject']) : 1;
        $newlyUnlockedLevel = ($passed && ! $validated['is_mixed'] && $newUnlocked > $prevUnlocked) ? $newUnlocked : null;

        return response()->json([
            'score_id' => $score->id,
            'redirect_url' => route('game.result', ['score' => $score->id, 'unlocked' => $newlyUnlockedLevel]),
        ]);
    }

    public function result(Request $request, GameScore $score): View
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        if ($score->teacher_id !== $teacher->id) {
            abort(403);
        }

        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');
        $newlyUnlocked = $request->query('unlocked') ? (int) $request->query('unlocked') : null;
        $gameLabel = $score->is_mixed
            ? 'Misi Gabungan'
            : (($subjects[$score->subject]['game_name'] ?? $score->subject) . ' (' . ($levels[$score->level]['name'] ?? 'Level ' . $score->level) . ')');

        return view('game.result', compact('teacher', 'score', 'subjects', 'levels', 'newlyUnlocked', 'gameLabel'));
    }
}
