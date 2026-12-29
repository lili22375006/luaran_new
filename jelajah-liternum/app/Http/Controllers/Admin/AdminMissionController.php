<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminMissionController extends Controller
{
    public function index(): View
    {
        $totalTeachers = max(1, Teacher::count());
        $missionsConfig = collect(config('liternum.missions'));

        $claimCounts = DB::table('teacher_mission_claims')
            ->select('mission_key', DB::raw('COUNT(*) as total'), DB::raw('SUM(reward) as total_reward'))
            ->groupBy('mission_key')
            ->get()
            ->keyBy('mission_key');

        $missions = $missionsConfig->map(function ($m) use ($claimCounts, $totalTeachers) {
            $row = $claimCounts->get($m['key']);
            $count = $row ? (int) $row->total : 0;
            return array_merge($m, [
                'claims_count' => $count,
                'total_reward' => $row ? (int) $row->total_reward : 0,
                'completion_pct' => (int) round(($count / $totalTeachers) * 100),
            ]);
        });

        $totalBonusDistributed = (int) DB::table('teacher_mission_claims')->sum('reward');
        $totalClaims = (int) DB::table('teacher_mission_claims')->count();

        $recentClaims = DB::table('teacher_mission_claims')
            ->join('teachers', 'teachers.id', '=', 'teacher_mission_claims.teacher_id')
            ->select(
                'teacher_mission_claims.mission_key',
                'teacher_mission_claims.reward',
                'teacher_mission_claims.created_at',
                'teachers.id as teacher_id',
                'teachers.name as teacher_name',
                'teachers.school as teacher_school'
            )
            ->orderByDesc('teacher_mission_claims.created_at')
            ->limit(15)
            ->get()
            ->map(function ($row) use ($missionsConfig) {
                $m = $missionsConfig->firstWhere('key', $row->mission_key);
                $row->mission_title = $m['title'] ?? $row->mission_key;
                return $row;
            });

        return view('admin.missions.index', compact('missions', 'totalBonusDistributed', 'totalClaims', 'recentClaims'));
    }
}
