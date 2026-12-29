<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScoreController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');

        $allScores = $teacher->scores()->get();
        $avgPct = $allScores->isNotEmpty() ? (int) round($allScores->avg('percentage')) : 0;
        $totalPoints = $teacher->totalPoints();
        $passedLevels = $teacher->passedLevelsCount();

        $chart = [];
        foreach ($subjects as $subId => $sub) {
            $best = (int) $allScores->where('is_mixed', false)->where('subject', $subId)->max('percentage');
            $chart[] = [
                'emoji' => $sub['emoji'],
                'game_name' => $sub['game_name'],
                'best' => $best,
                'color' => $best >= config('liternum.pass_threshold') ? '#22c55e' : $sub['color'],
            ];
        }

        $subFilter = $request->query('subject', 'all');
        $statusFilter = $request->query('status', 'all');

        $history = $allScores->filter(function ($item) use ($subFilter, $statusFilter) {
            if ($subFilter === 'mixed' && ! $item->is_mixed) {
                return false;
            }
            if ($subFilter !== 'all' && $subFilter !== 'mixed' && ($item->is_mixed || $item->subject !== $subFilter)) {
                return false;
            }
            if ($statusFilter === 'passed' && ! $item->passed) {
                return false;
            }
            if ($statusFilter === 'failed' && $item->passed) {
                return false;
            }
            return true;
        });

        return view('skor.index', compact(
            'teacher',
            'subjects',
            'levels',
            'allScores',
            'history',
            'avgPct',
            'totalPoints',
            'passedLevels',
            'chart',
            'subFilter',
            'statusFilter'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $scores = $teacher->scores()->get();
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');

        return response()->streamDownload(function () use ($scores, $teacher, $subjects, $levels) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, ['Waktu', 'Nama Guru', 'Asal Sekolah', 'Permainan', 'Level', 'Benar', 'Total', 'Nilai (%)', 'Poin', 'Status']);

            foreach ($scores as $s) {
                $game = $s->is_mixed ? 'Misi Gabungan' : ($subjects[$s->subject]['game_name'] ?? $s->subject);
                $lvl = $s->is_mixed ? 'Campuran' : ($levels[$s->level]['name'] ?? 'Level ' . $s->level);
                fputcsv($out, [
                    $s->created_at?->format('d/m/Y H:i'),
                    $teacher->name,
                    $teacher->school,
                    $game,
                    $lvl,
                    $s->correct_count,
                    $s->total_questions,
                    $s->percentage,
                    $s->points,
                    $s->passed ? 'Lulus' : 'Belum Lulus',
                ]);
            }
            fclose($out);
        }, 'skor-jelajah-liternum.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $teacher->scores()->delete();

        return redirect()->route('skor.index')->with('toast', [
            'type' => 'info',
            'message' => 'Riwayat skor berhasil direset.',
        ]);
    }
}
