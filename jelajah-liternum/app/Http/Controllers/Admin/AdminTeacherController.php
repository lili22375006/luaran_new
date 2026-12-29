<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminTeacherController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $schoolFilter = trim((string) $request->query('school', 'all'));

        $schools = Teacher::distinct()->orderBy('school')->pluck('school');

        $query = Teacher::with(['scores', 'readMaterials'])->orderByDesc('last_login_at')->orderBy('name');
        if ($schoolFilter !== 'all' && $schoolFilter !== '') {
            $query->where('school', $schoolFilter);
        }
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('school', 'like', "%{$search}%");
            });
        }

        $teachers = $query->get()->map(function (Teacher $t) {
            $sessions = $t->scores->count();
            $avg = $sessions > 0 ? (int) round((float) $t->scores->avg('percentage')) : 0;
            $t->sessions_count = $sessions;
            $t->avg_score = $avg;
            $t->total_points_calc = (int) $t->scores->sum('points') + (int) $t->bonus_points;
            $t->levels_passed = $t->passedLevelsCount();
            $t->read_count = $t->readMaterials->count();
            return $t;
        });

        return view('admin.teachers.index', compact('teachers', 'schools', 'search', 'schoolFilter'));
    }

    public function show(Teacher $teacher): View
    {
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');
        $missionsConfig = collect(config('liternum.missions'))->keyBy('key');

        $scores = $teacher->scores()->get();
        $readMaterials = $teacher->readMaterials()->orderBy('subject')->orderBy('level')->get();
        $claims = DB::table('teacher_mission_claims')
            ->where('teacher_id', $teacher->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($c) use ($missionsConfig) {
                $m = $missionsConfig->get($c->mission_key);
                return (object) [
                    'mission_key' => $c->mission_key,
                    'title' => $m['title'] ?? $c->mission_key,
                    'reward' => $c->reward,
                    'created_at' => $c->created_at,
                ];
            });

        $progress = [];
        foreach ($subjects as $subId => $sub) {
            $unlocked = $teacher->unlockedLevel($subId);
            $bestByLevel = [];
            foreach ($levels as $lvlId => $lvl) {
                $lvlScores = $scores->where('is_mixed', false)->where('subject', $subId)->where('level', $lvlId);
                $bestByLevel[$lvlId] = [
                    'name' => $lvl['name'],
                    'unlocked' => $lvlId <= $unlocked,
                    'attempts' => $lvlScores->count(),
                    'best' => $lvlScores->isNotEmpty() ? (int) $lvlScores->max('percentage') : null,
                    'passed' => $lvlScores->contains('passed', true),
                ];
            }
            $progress[$subId] = ['subject' => $sub, 'levels' => $bestByLevel];
        }

        $totalPoints = (int) $scores->sum('points') + (int) $teacher->bonus_points;
        $avgScore = $scores->isNotEmpty() ? (int) round((float) $scores->avg('percentage')) : 0;

        return view('admin.teachers.show', compact(
            'teacher',
            'subjects',
            'levels',
            'scores',
            'readMaterials',
            'claims',
            'progress',
            'totalPoints',
            'avgScore'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'school' => ['required', 'string', 'min:3', 'max:140'],
            'bonus_points' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        $exists = Teacher::where('name', trim($validated['name']))
            ->where('school', trim($validated['school']))
            ->exists();

        if ($exists) {
            return back()->with('toast', [
                'type' => 'amber',
                'message' => 'Guru dengan nama dan asal sekolah tersebut sudah terdaftar.',
            ]);
        }

        Teacher::create([
            'name' => trim($validated['name']),
            'school' => trim($validated['school']),
            'bonus_points' => (int) ($validated['bonus_points'] ?? 0),
            'questions_per_level' => 3,
        ]);

        return redirect()->route('admin.teachers.index')->with('toast', [
            'type' => 'success',
            'message' => 'Data guru berhasil ditambahkan!',
        ]);
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'school' => ['required', 'string', 'min:3', 'max:140'],
            'bonus_points' => ['required', 'integer', 'min:0', 'max:100000'],
            'questions_per_level' => ['required', 'in:3,5'],
        ]);

        $duplicate = Teacher::where('name', trim($validated['name']))
            ->where('school', trim($validated['school']))
            ->where('id', '!=', $teacher->id)
            ->exists();

        if ($duplicate) {
            return back()->with('toast', [
                'type' => 'amber',
                'message' => 'Kombinasi nama dan asal sekolah sudah digunakan guru lain.',
            ]);
        }

        $teacher->update([
            'name' => trim($validated['name']),
            'school' => trim($validated['school']),
            'bonus_points' => (int) $validated['bonus_points'],
            'questions_per_level' => (int) $validated['questions_per_level'],
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Profil guru berhasil diperbarui!',
        ]);
    }

    public function resetProgress(Teacher $teacher): RedirectResponse
    {
        $teacher->scores()->delete();
        $teacher->readMaterials()->detach();
        DB::table('teacher_mission_claims')->where('teacher_id', $teacher->id)->delete();
        $teacher->update(['bonus_points' => 0]);

        return back()->with('toast', [
            'type' => 'info',
            'message' => 'Seluruh progres, skor, bacaan, dan klaim misi guru telah direset.',
        ]);
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $name = $teacher->name;
        $teacher->delete();

        return redirect()->route('admin.teachers.index')->with('toast', [
            'type' => 'info',
            'message' => "Akun guru \"{$name}\" berhasil dihapus.",
        ]);
    }
}
