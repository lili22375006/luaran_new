<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MissionController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $stats = $teacher->missionStats();
        $claimedKeys = $teacher->claimedMissionKeys();

        $missions = collect(config('liternum.missions'))->map(function ($m) use ($stats, $claimedKeys) {
            $current = min($m['target'], (int) ($stats[$m['metric']] ?? 0));
            $pct = (int) round(($current / $m['target']) * 100);
            $claimed = in_array($m['key'], $claimedKeys, true);
            $claimable = $current >= $m['target'] && ! $claimed;

            return array_merge($m, [
                'current' => $current,
                'pct' => $pct,
                'claimed' => $claimed,
                'claimable' => $claimable,
            ]);
        });

        return view('misi.index', compact('teacher', 'missions'));
    }

    public function claim(Request $request, string $missionKey): RedirectResponse
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $mission = collect(config('liternum.missions'))->firstWhere('key', $missionKey);
        if (! $mission) {
            abort(404);
        }

        $stats = $teacher->missionStats();
        $current = (int) ($stats[$mission['metric']] ?? 0);
        if ($current < $mission['target']) {
            return back()->with('toast', [
                'type' => 'amber',
                'message' => 'Syarat misi belum terpenuhi.',
            ]);
        }

        $already = DB::table('teacher_mission_claims')
            ->where('teacher_id', $teacher->id)
            ->where('mission_key', $missionKey)
            ->exists();

        if ($already) {
            return back()->with('toast', [
                'type' => 'info',
                'message' => 'Bonus misi ini sudah pernah diklaim.',
            ]);
        }

        DB::transaction(function () use ($teacher, $missionKey, $mission) {
            DB::table('teacher_mission_claims')->insert([
                'teacher_id' => $teacher->id,
                'mission_key' => $missionKey,
                'reward' => $mission['reward'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $teacher->increment('bonus_points', $mission['reward']);
        });

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Selamat! Bonus +' . $mission['reward'] . ' poin berhasil diklaim.',
        ]);
    }
}
