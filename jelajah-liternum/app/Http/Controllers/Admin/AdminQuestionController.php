<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminQuestionController extends Controller
{
    public function index(Request $request): View
    {
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');

        $search = trim((string) $request->query('q', ''));
        $subFilter = $request->query('subject', 'all');
        $lvlFilter = $request->query('level', 'all');
        $srcFilter = $request->query('source', 'all');

        $query = Question::orderByDesc('is_custom')->orderBy('subject')->orderBy('level')->orderBy('id');

        if ($subFilter !== 'all' && array_key_exists($subFilter, $subjects)) {
            $query->where('subject', $subFilter);
        }
        if (in_array($lvlFilter, ['1', '2', '3'], true)) {
            $query->where('level', (int) $lvlFilter);
        }
        if ($srcFilter === 'default') {
            $query->where('is_custom', false);
        } elseif ($srcFilter === 'custom') {
            $query->where('is_custom', true);
        }
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('question', 'like', "%{$search}%")
                    ->orWhere('topic', 'like', "%{$search}%")
                    ->orWhere('options', 'like', "%{$search}%")
                    ->orWhere('steps', 'like', "%{$search}%");
            });
        }

        $questions = $query->get();
        $totalCount = Question::count();
        $customCount = Question::where('is_custom', true)->count();

        return view('admin.questions.index', compact(
            'questions',
            'totalCount',
            'customCount',
            'subjects',
            'levels',
            'search',
            'subFilter',
            'lvlFilter',
            'srcFilter'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateQuestion($request);

        Question::create([
            'subject' => $data['subject'],
            'level' => $data['level'],
            'topic' => $data['topic'] ?: 'Umum',
            'question' => $data['question'],
            'options' => $data['options'],
            'correct_index' => $data['correct_index'],
            'steps' => $data['steps'],
            'is_custom' => true,
        ]);

        return redirect()->route('admin.questions.index')->with('toast', [
            'type' => 'success',
            'message' => 'Soal baru berhasil ditambahkan!',
        ]);
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $data = $this->validateQuestion($request);

        $question->update([
            'subject' => $data['subject'],
            'level' => $data['level'],
            'topic' => $data['topic'] ?: 'Umum',
            'question' => $data['question'],
            'options' => $data['options'],
            'correct_index' => $data['correct_index'],
            'steps' => $data['steps'],
        ]);

        return redirect()->route('admin.questions.index')->with('toast', [
            'type' => 'success',
            'message' => 'Soal berhasil diperbarui!',
        ]);
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();
        return redirect()->route('admin.questions.index')->with('toast', [
            'type' => 'info',
            'message' => 'Soal berhasil dihapus.',
        ]);
    }

    public function exportCsv(): StreamedResponse
    {
        $subjects = config('liternum.subjects');
        $levels = config('liternum.levels');
        $letters = ['A', 'B', 'C', 'D'];
        $questions = Question::orderBy('subject')->orderBy('level')->orderBy('id')->get();

        return response()->streamDownload(function () use ($questions, $subjects, $levels, $letters) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Mapel', 'Level', 'Topik', 'Sumber', 'Pertanyaan', 'Pilihan A', 'Pilihan B', 'Pilihan C', 'Pilihan D', 'Kunci', 'Cara Pengerjaan']);

            foreach ($questions as $q) {
                $opts = $q->options ?? [];
                fputcsv($out, [
                    $q->id,
                    $subjects[$q->subject]['name'] ?? $q->subject,
                    $levels[$q->level]['name'] ?? $q->level,
                    $q->topic,
                    $q->is_custom ? 'Tambahan' : 'Bawaan',
                    $q->question,
                    $opts[0] ?? '',
                    $opts[1] ?? '',
                    $opts[2] ?? '',
                    $opts[3] ?? '',
                    $letters[$q->correct_index] ?? '',
                    implode(' | ', $q->steps ?? []),
                ]);
            }
            fclose($out);
        }, 'bank-soal-jelajah-liternum.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validateQuestion(Request $request): array
    {
        $validSubjects = implode(',', array_keys(config('liternum.subjects')));

        $validated = $request->validate([
            'subject' => ['required', "in:{$validSubjects}"],
            'level' => ['required', 'integer', 'in:1,2,3'],
            'topic' => ['nullable', 'string', 'max:60'],
            'question' => ['required', 'string', 'min:5'],
            'option_0' => ['required', 'string', 'max:255'],
            'option_1' => ['required', 'string', 'max:255'],
            'option_2' => ['required', 'string', 'max:255'],
            'option_3' => ['required', 'string', 'max:255'],
            'correct_index' => ['required', 'integer', 'in:0,1,2,3'],
            'steps_text' => ['required', 'string', 'min:3'],
        ]);

        $steps = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $validated['steps_text']))));
        if (count($steps) === 0) {
            abort(422, 'Langkah pengerjaan wajib diisi minimal 1 baris.');
        }

        return [
            'subject' => $validated['subject'],
            'level' => (int) $validated['level'],
            'topic' => trim((string) ($validated['topic'] ?? 'Umum')),
            'question' => trim($validated['question']),
            'options' => [
                trim($validated['option_0']),
                trim($validated['option_1']),
                trim($validated['option_2']),
                trim($validated['option_3']),
            ],
            'correct_index' => (int) $validated['correct_index'],
            'steps' => $steps,
        ];
    }
}
