@extends('layouts.admin')

@section('title', 'Bank Soal Admin')
@section('heading', 'Kelola Bank Soal')
@section('subheading', $totalCount . ' soal terdaftar (' . $customCount . ' tambahan guru/admin)')

@section('actions')
  <a href="{{ route('admin.questions.export') }}" class="btn btn-outline btn-sm">Ekspor CSV</a>
  <button type="button" class="btn btn-primary btn-sm" onclick="openAddQ()">+ Tambah Soal</button>
@endsection

@section('content')
@php($letters = ['A', 'B', 'C', 'D'])

<form action="{{ route('admin.questions.index') }}" method="GET" class="filter-bar">
  <div class="filter-field" style="flex:2">
    <label for="f-q">Cari Soal / Topik</label>
    <input type="search" id="f-q" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari pertanyaan, pilihan, atau pembahasan..." />
  </div>
  <div class="filter-field">
    <label for="f-sub">Mapel</label>
    <select id="f-sub" name="subject" class="form-control form-control-sm" onchange="this.form.submit()">
      <option value="all">Semua Mapel</option>
      @foreach($subjects as $id => $sub)
        <option value="{{ $id }}" {{ $subFilter === $id ? 'selected' : '' }}>{{ $sub['name'] }}</option>
      @endforeach
    </select>
  </div>
  <div class="filter-field">
    <label for="f-lvl">Level</label>
    <select id="f-lvl" name="level" class="form-control form-control-sm" onchange="this.form.submit()">
      <option value="all">Semua Level</option>
      @foreach($levels as $id => $lvl)
        <option value="{{ $id }}" {{ (string) $lvlFilter === (string) $id ? 'selected' : '' }}>{{ $lvl['name'] }}</option>
      @endforeach
    </select>
  </div>
  <div class="filter-field">
    <label for="f-src">Sumber</label>
    <select id="f-src" name="source" class="form-control form-control-sm" onchange="this.form.submit()">
      <option value="all" {{ $srcFilter === 'all' ? 'selected' : '' }}>Semua</option>
      <option value="default" {{ $srcFilter === 'default' ? 'selected' : '' }}>Bawaan</option>
      <option value="custom" {{ $srcFilter === 'custom' ? 'selected' : '' }}>Tambahan</option>
    </select>
  </div>
  <button type="submit" class="btn btn-outline btn-sm">Cari</button>
</form>

<section class="card" style="padding:0;overflow:hidden">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th style="width:140px">Mapel &amp; Level</th>
          <th>Pertanyaan &amp; Pilihan Jawaban</th>
          <th style="width:90px">Sumber</th>
          <th style="width:140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($questions as $q)
          @php($sub = $subjects[$q->subject] ?? reset($subjects))
          <tr>
            <td>
              <span class="badge badge-blue">{{ $sub['emoji'] }} {{ $sub['name'] }}</span>
              <div style="margin-top:4px;font-size:0.76rem;color:var(--text-soft)">{{ $levels[$q->level]['name'] ?? $q->level }} · {{ $q->topic }}</div>
            </td>
            <td>
              <div style="font-weight:700;color:#fff">{{ $q->question }}</div>
              <div class="q-preview-opts">
                @foreach($q->options ?? [] as $idx => $opt)
                  <span class="q-opt-tag {{ $idx === $q->correct_index ? 'is-key' : '' }}">
                    {{ $letters[$idx] ?? '' }}. {{ $opt }}{{ $idx === $q->correct_index ? ' ✓' : '' }}
                  </span>
                @endforeach
              </div>
              <div style="font-size:0.76rem;color:var(--text-soft);margin-top:5px">
                Pembahasan: {{ count($q->steps ?? []) }} langkah pengerjaan
              </div>
            </td>
            <td>
              <span class="badge {{ $q->is_custom ? 'badge-amber' : 'badge-outline' }}">{{ $q->is_custom ? 'Tambahan' : 'Bawaan' }}</span>
            </td>
            <td>
              <div class="table-actions">
                <button type="button" class="btn btn-outline btn-sm" onclick='openEditQ(@json($q), "{{ route("admin.questions.update", $q) }}")'>Edit</button>
                <form action="{{ route('admin.questions.destroy', $q) }}" method="POST" onsubmit="return confirm('Hapus soal ini permanen?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger-ghost btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="empty-cell">Tidak ada soal yang sesuai filter.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>

<!-- Modal Tambah / Edit Soal -->
<div id="q-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="q-modal-title">Tambah Soal Baru</h3>
      <button type="button" class="icon-btn" onclick="document.getElementById('q-modal').classList.add('hidden')">✕</button>
    </div>
    <form id="q-form" action="{{ route('admin.questions.store') }}" method="POST" class="modal-body">
      @csrf
      <input type="hidden" name="_method" id="q-method" value="POST" />
      <div class="form-row">
        <div class="form-group">
          <label for="q-subject">Mata Pelajaran</label>
          <select id="q-subject" name="subject" class="form-control" required>
            @foreach($subjects as $id => $sub)
              <option value="{{ $id }}">{{ $sub['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="q-level">Level</label>
          <select id="q-level" name="level" class="form-control" required>
            @foreach($levels as $id => $lvl)
              <option value="{{ $id }}">{{ $lvl['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="q-topic">Topik</label>
          <input type="text" id="q-topic" name="topic" class="form-control" placeholder="Contoh: SPLDV" maxlength="60" />
        </div>
      </div>

      <div class="form-group">
        <label for="q-text">Pertanyaan</label>
        <textarea id="q-text" name="question" class="form-control" rows="2" required></textarea>
      </div>

      <div class="form-row form-row-2">
        <div class="form-group"><label for="q-opt-0">Pilihan A</label><input type="text" id="q-opt-0" name="option_0" class="form-control" required /></div>
        <div class="form-group"><label for="q-opt-1">Pilihan B</label><input type="text" id="q-opt-1" name="option_1" class="form-control" required /></div>
        <div class="form-group"><label for="q-opt-2">Pilihan C</label><input type="text" id="q-opt-2" name="option_2" class="form-control" required /></div>
        <div class="form-group"><label for="q-opt-3">Pilihan D</label><input type="text" id="q-opt-3" name="option_3" class="form-control" required /></div>
      </div>

      <div class="form-group">
        <label for="q-correct">Kunci Jawaban</label>
        <select id="q-correct" name="correct_index" class="form-control" required>
          <option value="0">Pilihan A</option>
          <option value="1">Pilihan B</option>
          <option value="2">Pilihan C</option>
          <option value="3">Pilihan D</option>
        </select>
      </div>

      <div class="form-group">
        <label for="q-steps">Cara Pengerjaan (satu langkah per baris)</label>
        <textarea id="q-steps" name="steps_text" class="form-control" rows="3" required></textarea>
      </div>

      <div class="modal-footer" style="margin:0 -20px -18px">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('q-modal').classList.add('hidden')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Soal</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openAddQ() {
    const f = document.getElementById('q-form');
    f.reset();
    f.action = '{{ route("admin.questions.store") }}';
    document.getElementById('q-method').value = 'POST';
    document.getElementById('q-modal-title').textContent = 'Tambah Soal Baru';
    document.getElementById('q-modal').classList.remove('hidden');
  }
  function openEditQ(q, url) {
    const f = document.getElementById('q-form');
    f.action = url;
    document.getElementById('q-method').value = 'PUT';
    document.getElementById('q-modal-title').textContent = 'Edit Soal #' + q.id;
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
    document.getElementById('q-modal').classList.remove('hidden');
  }
  document.getElementById('q-modal').addEventListener('click', (e) => {
    if (e.target.id === 'q-modal') e.target.classList.add('hidden');
  });
</script>
@endpush
