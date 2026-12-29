<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');
        $filter = $request->query('subject', 'all');

        $query = Material::orderBy('subject')->orderBy('level');
        if ($filter !== 'all' && array_key_exists($filter, $subjects)) {
            $query->where('subject', $filter);
        }

        $materials = $query->get();
        $readIds = $teacher->readMaterials()->pluck('materials.id')->all();
        $totalMaterials = Material::count();
        $unlockedMap = [];
        foreach (array_keys($subjects) as $subId) {
            $unlockedMap[$subId] = $teacher->unlockedLevel($subId);
        }

        return view('materi.index', compact(
            'materials',
            'readIds',
            'totalMaterials',
            'subjects',
            'levels',
            'filter',
            'unlockedMap'
        ));
    }

    public function toggleRead(Request $request, Material $material): RedirectResponse
    {
        /** @var Teacher $teacher */
        $teacher = $request->attributes->get('teacher');
        $alreadyRead = $teacher->readMaterials()->where('materials.id', $material->id)->exists();

        if ($alreadyRead) {
            $teacher->readMaterials()->detach($material->id);
            $msg = 'Tanda baca materi dibatalkan.';
            $type = 'info';
        } else {
            $teacher->readMaterials()->attach($material->id);
            $msg = 'Materi ditandai sudah dibaca!';
            $type = 'success';
        }

        return back()->with('toast', ['type' => $type, 'message' => $msg]);
    }
}
