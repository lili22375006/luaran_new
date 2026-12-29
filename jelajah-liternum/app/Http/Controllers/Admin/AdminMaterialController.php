<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');
        $subFilter = $request->query('subject', 'all');

        $query = Material::orderBy('subject')->orderBy('level')->orderBy('id');
        if ($subFilter !== 'all' && array_key_exists($subFilter, $subjects)) {
            $query->where('subject', $subFilter);
        }

        $readCounts = DB::table('teacher_material_reads')
            ->select('material_id', DB::raw('COUNT(*) as total'))
            ->groupBy('material_id')
            ->pluck('total', 'material_id');

        $materials = $query->get()->map(function (Material $m) use ($readCounts) {
            $m->readers_count = (int) ($readCounts[$m->id] ?? 0);
            return $m;
        });

        return view('admin.materials.index', compact('materials', 'subjects', 'levels', 'subFilter'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMaterial($request);
        $data['code'] = substr($data['subject'], 0, 3) . '-m-' . Str::lower(Str::random(5));

        Material::create($data);

        return redirect()->route('admin.materials.index')->with('toast', [
            'type' => 'success',
            'message' => 'Materi baru berhasil ditambahkan!',
        ]);
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $data = $this->validateMaterial($request);
        $material->update($data);

        return redirect()->route('admin.materials.index')->with('toast', [
            'type' => 'success',
            'message' => 'Materi berhasil diperbarui!',
        ]);
    }

    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();

        return redirect()->route('admin.materials.index')->with('toast', [
            'type' => 'info',
            'message' => 'Materi berhasil dihapus.',
        ]);
    }

    private function validateMaterial(Request $request): array
    {
        $validSubjects = implode(',', array_keys(config('liternum.subjects')));

        $validated = $request->validate([
            'subject' => ['required', "in:{$validSubjects}"],
            'level' => ['required', 'integer', 'in:1,2,3'],
            'title' => ['required', 'string', 'min:3', 'max:140'],
            'summary' => ['required', 'string', 'min:5'],
            'points_text' => ['required', 'string', 'min:3'],
            'example' => ['required', 'string', 'min:3'],
        ]);

        $points = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $validated['points_text']))));
        if (count($points) === 0) {
            abort(422, 'Poin kunci wajib diisi minimal 1 baris.');
        }

        return [
            'subject' => $validated['subject'],
            'level' => (int) $validated['level'],
            'title' => trim($validated['title']),
            'summary' => trim($validated['summary']),
            'points' => $points,
            'example' => trim($validated['example']),
        ];
    }
}
