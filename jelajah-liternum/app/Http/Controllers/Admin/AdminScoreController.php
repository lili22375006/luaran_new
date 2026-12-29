<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameScore;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminScoreController extends Controller
{
    public function index(Request $request): View
    {
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');
        $schools = Teacher::distinct()->orderBy('school')->pluck('school');
        $teachers = Teacher::orderBy('name')->get(['id', 'name', 'school']);

        $filters = [
            'school' => (string) $request->query('school', 'all'),
            'teacher_id' => (string) $request->query('teacher_id', 'all'),
            'subject' => (string) $request->query('subject', 'all'),
            'level' => (string) $request->query('level', 'all'),
            'status' => (string) $request->query('status', 'all'),
            'from' => (string) $request->query('from', ''),
            'to' => (string) $request->query('to', ''),
        ];

        $scores = $this->buildQuery($filters)->get();

        // School summary aggregation
        $schoolSummary = $scores
            ->groupBy(fn ($s) => $s->teacher?->school ?? 'Tidak diketahui')
            ->map(function ($group, $school) {
                $total = $group->count();
                $passed = $group->where('passed', true)->count();
                return [
                    'school' => $school,
                    'teachers' => $group->pluck('teacher_id')->unique()->count(),
                    'sessions' => $total,
                    'avg_pct' => $total > 0 ? (int) round((float) $group->avg('percentage')) : 0,
                    'pass_rate' => $total > 0 ? (int) round(($passed / $total) * 100) : 0,
                    'total_points' => (int) $group->sum('points'),
                ];
            })
            ->sortByDesc('avg_pct')
            ->values();

        return view('admin.scores.index', compact(
            'scores',
            'schoolSummary',
            'subjects',
            'levels',
            'schools',
            'teachers',
            'filters'
        ));
    }

    public function show(GameScore $score): View
    {
        $score->load('teacher');
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');

        return view('admin.scores.show', compact('score', 'subjects', 'levels'));
    }

    public function destroy(GameScore $score): RedirectResponse
    {
        $score->delete();
        return redirect()->route('admin.scores.index')->with('toast', [
            'type' => 'info',
            'message' => 'Data skor berhasil dihapus.',
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');

        $filters = [
            'school' => (string) $request->query('school', 'all'),
            'teacher_id' => (string) $request->query('teacher_id', 'all'),
            'subject' => (string) $request->query('subject', 'all'),
            'level' => (string) $request->query('level', 'all'),
            'status' => (string) $request->query('status', 'all'),
            'from' => (string) $request->query('from', ''),
            'to' => (string) $request->query('to', ''),
        ];

        $scores = $this->buildQuery($filters)->get();

        return response()->streamDownload(function () use ($scores, $subjects, $levels) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Waktu', 'Nama Guru', 'Asal Sekolah', 'Permainan', 'Level', 'Benar', 'Salah', 'Total Soal', 'Nilai (%)', 'Poin', 'Combo Terbaik', 'Durasi (dtk)', 'Status']);

            foreach ($scores as $s) {
                $game = $s->is_mixed ? 'Misi Gabungan' : ($subjects[$s->subject]['game_name'] ?? $s->subject);
                $lvl = $s->is_mixed ? 'Campuran' : ($levels[$s->level]['name'] ?? 'Level ' . $s->level);
                fputcsv($out, [
                    $s->created_at?->format('d/m/Y H:i'),
                    $s->teacher?->name ?? '-',
                    $s->teacher?->school ?? '-',
                    $game,
                    $lvl,
                    $s->correct_count,
                    $s->wrong_count,
                    $s->total_questions,
                    $s->percentage,
                    $s->points,
                    $s->best_combo,
                    $s->duration_sec,
                    $s->passed ? 'Lulus' : 'Belum Lulus',
                ]);
            }
            fclose($out);
        }, 'rekap-skor-admin-liternum.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildQuery(array $filters)
    {
        $query = GameScore::with('teacher')->latest();

        if ($filters['school'] !== 'all' && $filters['school'] !== '') {
            $school = $filters['school'];
            $query->whereHas('teacher', fn ($q) => $q->where('school', $school));
        }
        if ($filters['teacher_id'] !== 'all' && is_numeric($filters['teacher_id'])) {
            $query->where('teacher_id', (int) $filters['teacher_id']);
        }
        if ($filters['subject'] === 'mixed') {
            $query->where('is_mixed', true);
        } elseif ($filters['subject'] !== 'all' && $filters['subject'] !== '') {
            $query->where('is_mixed', false)->where('subject', $filters['subject']);
        }
        if (in_array($filters['level'], ['1', '2', '3'], true)) {
            $query->where('level', (int) $filters['level']);
        }
        if ($filters['status'] === 'passed') {
            $query->where('passed', true);
        } elseif ($filters['status'] === 'failed') {
            $query->where('passed', false);
        }
        if ($filters['from'] !== '') {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if ($filters['to'] !== '') {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        return $query;
    }
}
