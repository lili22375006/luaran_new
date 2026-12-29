@extends('layouts.app')

@section('title', 'Bank Soal — Jelajah LiterNum')

@section('content')
@php($letters = ['A', 'B', 'C', 'D'])
<div class="container">
  <div class="page-head">
    <div>
      <h2>Bank Soal</h2>
      <p>Kelola {{ $totalCount }} soal di database lengkap dengan cara pengerjaan, atau tambah soal baru untuk kelas Anda.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="openAddQuestionModal()">+ Tambah Soal</button>
  </div>

  <form action="{{ route('bank-soal.index') }}" method="GET" class="toolbar card">
    <div class="search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>
      <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari soal, topik, atau pembahasan..." />
    </div>
    <div class="toolbar-selects">
      <select name="subject" class="form-control" onchange="this.form.submit()">
        <option value="all" {{ $subFilter === 'all' ? 'selected' : '' }}>Semua Mapel</option>
        @foreach($subjects as $subId => $sub)
          <option value="{{ $subId }}" {{ $subFilter === $subId ? 'selected' : '' }}>{{ $sub['name'] }}</option>
        @endforeach
      </select>
      <select name="level" class="form-control" onchange="this.form.submit()">
        <option value="all" {{ $lvlFilter === 'all' ? 'selected' : '' }}>Semua Level</option>
        @foreach($levels as $lvlId => $lvl)
          <option value="{{ $lvlId }}" {{ (string) $lvlFilter === (string) $lvlId ? 'selected' : '' }}>{{ $lvl['name'] }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-outline btn-sm">Cari</button>
    </div>
  </form>

  <div class="bank-count">Menampilkan {{ $questions->count() }} dari {{ $totalCount }} soal</div>

  <div class="bank-list">
    @forelse($questions as $q)
      @php($sub = $subjects[$q->subject] ?? reset($subjects))
      <article class="bank-item">
        <div class="bank-item-head">
          <div class="bank-item-badges">
            <span class="badge-pill" style="background:{{ $sub['bg'] }};color:#fff">{{ $sub['emoji'] }} {{ $sub['name'] }}</span>
            <span class="badge-pill badge-outline">{{ $levels[$q->level]['name'] ?? 'Level '.$q->level }}</span>
            <span class="badge-pill badge-outline">{{ $q->topic }}</span>
            @if($q->is_custom)
              <span class="badge-pill badge-amber">Tambahan Guru</span>
            @endif
          </div>
          <div class="bank-item-actions">
            <button type="button" class="btn btn-outline btn-sm" onclick='openEditQuestionModal(@json($q), "{{ route("bank-soal.update", $q) }}")'>Edit</button>
            <form action="{{ route('bank-soal.destroy', $q) }}" method="POST" onsubmit="return confirm('Hapus soal ini dari database?');" style="display:inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger-ghost btn-sm">Hapus</button>
            </form>
          </div>
        </div>
        <p class="bank-q">{{ $q->question }}</p>
        <div class="bank-opts">
          @foreach($q->options as $idx => $opt)
            <div class="bank-opt {{ $idx === $q->correct_index ? 'correct' : '' }}">
              <strong>{{ $letters[$idx] ?? '' }}.</strong> {{ $opt }}{{ $idx === $q->correct_index ? ' ✓' : '' }}
            </div>
          @endforeach
        </div>
        <div class="bank-steps">
          <strong>Cara pengerjaan:</strong>
          <ol>
            @foreach($q->steps as $st)
              <li>{{ $st }}</li>
            @endforeach
          </ol>
        </div>
      </article>
    @empty
      <div class="card empty-state"><p>Tidak ada soal yang cocok dengan filter pencarian.</p></div>
    @endforelse
  </div>
</div>

<!-- Modal Tambah / Edit Soal -->
<div id="question-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-header">
      <h3 id="question-modal-title">Tambah Soal Baru</h3>
      <button type="button" class="icon-btn" onclick="document.getElementById('question-modal').classList.add('hidden')">✕</button>
    </div>
    <form id="question-form" method="POST" action="{{ route('bank-soal.store') }}" class="modal-body">
      @csrf
      <input type="hidden" name="_method" id="q-method-field" value="POST" />
      <div class="form-row">
        <div class="form-group">
          <label for="q-subject">Mata Pelajaran</label>
          <select id="q-subject" name="subject" class="form-control" required>
            @foreach($subjects as $subId => $sub)
              <option value="{{ $subId }}">{{ $sub['name'] }} ({{ $sub['game_name'] }})</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="q-level">Level</label>
          <select id="q-level" name="level" class="form-control" required>
            @foreach($levels as $lvlId => $lvl)
              <option value="{{ $lvlId }}">{{ $lvl['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="q-topic">Topik</label>
          <input type="text" id="q-topic" name="topic" class="form-control" placeholder="Misal: Fungsi Linear" maxlength="60" />
        </div>
      </div>

      <div class="form-group">
        <label for="q-text">Pertanyaan</label>
        <textarea id="q-text" name="question" class="form-control" rows="2" placeholder="Tuliskan pertanyaan soal..." required></textarea>
      </div>

      <div class="form-row form-row-2">
        <div class="form-group">
          <label for="q-opt-0">Pilihan A</label>
          <input type="text" id="q-opt-0" name="option_0" class="form-control" required />
        </div>
        <div class="form-group">
          <label for="q-opt-1">Pilihan B</label>
          <input type="text" id="q-opt-1" name="option_1" class="form-control" required />
        </div>
        <div class="form-group">
          <label for="q-opt-2">Pilihan C</label>
          <input type="text" id="q-opt-2" name="option_2" class="form-control" required />
        </div>
        <div class="form-group">
          <label for="q-opt-3">Pilihan D</label>
          <input type="text" id="q-opt-3" name="option_3" class="form-control" required />
        </div>
      </div>

      <div class="form-group">
        <label for="q-correct">Jawaban Benar</label>
        <select id="q-correct" name="correct_index" class="form-control" required>
          <option value="0">Pilihan A</option>
          <option value="1">Pilihan B</option>
          <option value="2">Pilihan C</option>
          <option value="3">Pilihan D</option>
        </select>
      </div>

      <div class="form-group">
        <label for="q-steps">Cara Pengerjaan (satu langkah per baris)</label>
        <textarea id="q-steps" name="steps_text" class="form-control" rows="3" placeholder="Langkah 1&#10;Langkah 2&#10;Langkah 3" required></textarea>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('question-modal').classList.add('hidden')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Soal</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openAddQuestionModal() {
    const form = document.getElementById('question-form');
    form.reset();
    form.action = '{{ route("bank-soal.store") }}';
    document.getElementById('q-method-field').value = 'POST';
    document.getElementById('question-modal-title').textContent = 'Tambah Soal Baru';
    document.getElementById('question-modal').classList.remove('hidden');
  }
  function openEditQuestionModal(q, updateUrl) {
    const form = document.getElementById('question-form');
    form.action = updateUrl;
    document.getElementById('q-method-field').value = 'PUT';
    document.getElementById('question-modal-title').textContent = 'Edit Soal';
    document.getElementById('q-subject').value = q.subject;
    document.getElementById('q-level').value = q.level;
    document.getElementById('q-topic').value = q.topic || '';
    document.getElementById('q-text').value = q.question;
    document.getElementById('q-opt-0').value = q.options[0] || '';
    document.getElementById('q-opt-1').value = q.options[1] || '';
    document.getElementById('q-opt-2').value = q.options[2] || '';
    document.getElementById('q-opt-3').value = q.options[3] || '';
    document.getElementById('q-correct').value = q.correct_index;
    document.getElementById('q-steps').value = (q.steps || []).join('\n');
    document.getElementById('question-modal').classList.remove('hidden');
  }
  document.getElementById('question-modal').addEventListener('click', (e) => {
    if (e.target.id === 'question-modal') e.target.classList.add('hidden');
  });
</script>
@endpush
