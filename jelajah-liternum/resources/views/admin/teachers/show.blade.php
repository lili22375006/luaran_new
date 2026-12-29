@extends('layouts.admin')

@section('title', 'Detail Guru — ' . $teacher->name)
@section('heading', $teacher->name)
@section('subheading', $teacher->school)

@section('actions')
  <a href="{{ route('admin.teachers.index') }}" class="btn btn-outline btn-sm">&larr; Kembali</a>
  <form action="{{ route('admin.teachers.reset', $teacher) }}" method="POST" onsubmit="return confirm('Reset seluruh skor, materi dibaca, dan klaim misi guru ini?');">
    @csrf
    <button type="submit" class="btn btn-amber-ghost btn-sm">Reset Progres</button>
  </form>
@endsection

@section('content')
<div class="kpi-grid kpi-grid-4">
  <div class="kpi-box">
    <span class="kpi-lbl">Total Poin</span>
    <span class="kpi-val" style="color:#fde68a">{{ $totalPoints }}</span>
    <span class="kpi-sub">Bonus misi: +{{ $teacher->bonus_points }}</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Sesi Bermain</span>
    <span class="kpi-val">{{ $scores->count() }}</span>
    <span class="kpi-sub">Mode default: {{ $teacher->questions_per_level }} soal</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Rata-rata Nilai</span>
    <span class="kpi-val">{{ $avgScore }}%</span>
    <span class="kpi-sub">Semua percobaan</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Materi Dibaca</span>
    <span class="kpi-val">{{ $readMaterials->count() }}</span>
    <span class="kpi-sub">{{ $claims->count() }} misi diklaim</span>
  </div>
</div>

<div class="grid-2 grid-2-wrap">
  <!-- Edit Profil Guru -->
  <section class="card">
    <div class="card-head">
      <h3>Edit Profil Guru</h3>
    </div>
    <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label for="u-name">Nama Guru</label>
        <input type="text" id="u-name" name="name" value="{{ old('name', $teacher->name) }}" class="form-control" required />
      </div>
      <div class="form-group">
        <label for="u-school">Asal Sekolah</label>
        <input type="text" id="u-school" name="school" value="{{ old('school', $teacher->school) }}" class="form-control" required />
      </div>
      <div class="form-row form-row-2">
        <div class="form-group">
          <label for="u-bonus">Bonus Poin</label>
          <input type="number" id="u-bonus" name="bonus_points" value="{{ old('bonus_points', $teacher->bonus_points) }}" class="form-control" min="0" required />
        </div>
        <div class="form-group">
          <label for="u-qpl">Mode Soal/Level</label>
          <select id="u-qpl" name="questions_per_level" class="form-control">
            <option value="3" {{ $teacher->questions_per_level === 3 ? 'selected' : '' }}>3 Soal (Cepat)</option>
            <option value="5" {{ $teacher->questions_per_level === 5 ? 'selected' : '' }}>5 Soal (Lengkap)</option>
          </select>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
    </form>
  </section>

  <!-- Progres Level per Permainan -->
  <section class="card">
    <div class="card-head">
      <h3>Progres Level per Permainan</h3>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Permainan</th>
            @foreach($levels as $lvl)
              <th>{{ $lvl['name'] }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($progress as $row)
            <tr>
              <td><strong>{{ $row['subject']['emoji'] }} {{ $row['subject']['game_name'] }}</strong></td>
              @foreach($row['levels'] as $st)
                <td>
                  @if($st['passed'])
                    <span class="badge badge-green">{{ $st['best'] }}% ✓</span>
                  @elseif($st['best'] !== null)
                    <span class="badge badge-amber">{{ $st['best'] }}%</span>
                  @elseif($st['unlocked'])
                    <span class="badge badge-blue">Terbuka</span>
                  @else
                    <span class="badge badge-outline">Terkunci</span>
                  @endif
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border)">
      <div style="font-size:0.8rem;font-weight:700;color:var(--text-soft);margin-bottom:6px">Misi yang Telah Diklaim:</div>
      @forelse($claims as $c)
        <span class="badge badge-green" style="margin:2px 4px 2px 0">✓ {{ $c->title }} (+{{ $c->reward }})</span>
      @empty
        <span style="font-size:0.82rem;color:var(--text-soft)">Belum ada misi diklaim.</span>
      @endforelse
    </div>
  </section>
</div>

<!-- Riwayat Skor Guru -->
<section class="card" style="padding:0;overflow:hidden">
  <div class="card-head" style="padding:18px 22px 0">
    <h3>Riwayat Skor Permainan ({{ $scores->count() }})</h3>
  </div>
  <div class="table-wrap" style="margin-top:12px">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Permainan &amp; Level</th>
          <th>Benar</th>
          <th>Nilai</th>
          <th>Poin</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($scores as $s)
          <tr>
            <td>{{ $s->created_at?->format('d M Y, H:i') }}</td>
            <td>
              @if($s->is_mixed)
                <strong>🎯 Misi Gabungan</strong>
              @else
                <strong>{{ $subjects[$s->subject]['emoji'] ?? '' }} {{ $subjects[$s->subject]['game_name'] ?? $s->subject }}</strong>
                · {{ $levels[$s->level]['name'] ?? $s->level }}
              @endif
            </td>
            <td>{{ $s->correct_count }} / {{ $s->total_questions }}</td>
            <td><strong>{{ $s->percentage }}%</strong></td>
            <td>+{{ $s->points }}</td>
            <td><span class="badge {{ $s->passed ? 'badge-green' : 'badge-red' }}">{{ $s->passed ? 'Lulus' : 'Belum' }}</span></td>
            <td><a href="{{ route('admin.scores.show', $s) }}" class="btn btn-outline btn-sm">Review</a></td>
          </tr>
        @empty
          <tr><td colspan="7" class="empty-cell">Guru ini belum memainkan sesi apa pun.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
