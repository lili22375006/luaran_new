@extends('layouts.admin')

@section('title', 'Rekap Skor Global')
@section('heading', 'Rekap Skor & Laporan')
@section('subheading', 'Seluruh hasil permainan lintas guru & sekolah dengan filter serta ekspor CSV')

@section('actions')
  <a href="{{ route('admin.scores.export', request()->query()) }}" class="btn btn-primary btn-sm">Ekspor CSV (Sesuai Filter)</a>
@endsection

@section('content')
<form action="{{ route('admin.scores.index') }}" method="GET" class="filter-bar">
  <div class="filter-field">
    <label for="f-school">Sekolah</label>
    <select id="f-school" name="school" class="form-control form-control-sm">
      <option value="all">Semua Sekolah</option>
      @foreach($schools as $sc)
        <option value="{{ $sc }}" {{ $filters['school'] === $sc ? 'selected' : '' }}>{{ $sc }}</option>
      @endforeach
    </select>
  </div>
  <div class="filter-field">
    <label for="f-teacher">Guru</label>
    <select id="f-teacher" name="teacher_id" class="form-control form-control-sm">
      <option value="all">Semua Guru</option>
      @foreach($teachers as $t)
        <option value="{{ $t->id }}" {{ (string) $filters['teacher_id'] === (string) $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="filter-field">
    <label for="f-sub">Permainan</label>
    <select id="f-sub" name="subject" class="form-control form-control-sm">
      <option value="all">Semua</option>
      @foreach($subjects as $id => $sub)
        <option value="{{ $id }}" {{ $filters['subject'] === $id ? 'selected' : '' }}>{{ $sub['game_name'] }}</option>
      @endforeach
      <option value="mixed" {{ $filters['subject'] === 'mixed' ? 'selected' : '' }}>Misi Gabungan</option>
    </select>
  </div>
  <div class="filter-field">
    <label for="f-lvl">Level</label>
    <select id="f-lvl" name="level" class="form-control form-control-sm">
      <option value="all">Semua</option>
      @foreach($levels as $id => $lvl)
        <option value="{{ $id }}" {{ (string) $filters['level'] === (string) $id ? 'selected' : '' }}>{{ $lvl['name'] }}</option>
      @endforeach
    </select>
  </div>
  <div class="filter-field">
    <label for="f-status">Status</label>
    <select id="f-status" name="status" class="form-control form-control-sm">
      <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>Semua</option>
      <option value="passed" {{ $filters['status'] === 'passed' ? 'selected' : '' }}>Lulus</option>
      <option value="failed" {{ $filters['status'] === 'failed' ? 'selected' : '' }}>Belum Lulus</option>
    </select>
  </div>
  <div class="filter-field">
    <label for="f-from">Dari</label>
    <input type="date" id="f-from" name="from" value="{{ $filters['from'] }}" class="form-control form-control-sm" />
  </div>
  <div class="filter-field">
    <label for="f-to">Sampai</label>
    <input type="date" id="f-to" name="to" value="{{ $filters['to'] }}" class="form-control form-control-sm" />
  </div>
  <button type="submit" class="btn btn-primary btn-sm">Filter</button>
  <a href="{{ route('admin.scores.index') }}" class="btn btn-outline btn-sm">Reset</a>
</form>

<!-- Rekap per Sekolah -->
@if($schoolSummary->isNotEmpty())
  <section class="card" style="padding:0;overflow:hidden">
    <div class="card-head" style="padding:18px 22px 0">
      <div>
        <h3>Ringkasan per Sekolah</h3>
        <p>Agregat hasil dari data yang sedang ditampilkan</p>
      </div>
    </div>
    <div class="table-wrap" style="margin-top:12px">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Asal Sekolah</th>
            <th>Guru Aktif</th>
            <th>Total Sesi</th>
            <th>Rata-rata Nilai</th>
            <th>Rasio Lulus</th>
            <th>Total Poin</th>
          </tr>
        </thead>
        <tbody>
          @foreach($schoolSummary as $row)
            <tr>
              <td><strong>{{ $row['school'] }}</strong></td>
              <td>{{ $row['teachers'] }}</td>
              <td>{{ $row['sessions'] }}</td>
              <td><strong>{{ $row['avg_pct'] }}%</strong></td>
              <td><span class="badge {{ $row['pass_rate'] >= 70 ? 'badge-green' : 'badge-amber' }}">{{ $row['pass_rate'] }}%</span></td>
              <td><strong style="color:#fde68a">{{ $row['total_points'] }}</strong></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endif

<!-- Tabel Skor Detail -->
<section class="card" style="padding:0;overflow:hidden">
  <div class="card-head" style="padding:18px 22px 0">
    <h3>Daftar Hasil Permainan ({{ $scores->count() }} data)</h3>
  </div>
  <div class="table-wrap" style="margin-top:12px">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Guru &amp; Sekolah</th>
          <th>Permainan &amp; Level</th>
          <th>Benar</th>
          <th>Nilai</th>
          <th>Poin</th>
          <th>Durasi</th>
          <th>Status</th>
          <th style="width:140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($scores as $s)
          <tr>
            <td style="font-size:0.8rem;color:var(--text-soft)">{{ $s->created_at?->format('d M Y, H:i') }}</td>
            <td>
              <strong>{{ $s->teacher?->name ?? '-' }}</strong>
              <div style="font-size:0.75rem;color:var(--text-soft)">{{ $s->teacher?->school ?? '-' }}</div>
            </td>
            <td>
              @if($s->is_mixed)
                🎯 Misi Gabungan
              @else
                {{ $subjects[$s->subject]['emoji'] ?? '' }} {{ $subjects[$s->subject]['game_name'] ?? $s->subject }}
                <div style="font-size:0.75rem;color:var(--text-soft)">{{ $levels[$s->level]['name'] ?? $s->level }}</div>
              @endif
            </td>
            <td>{{ $s->correct_count }} / {{ $s->total_questions }}</td>
            <td><strong>{{ $s->percentage }}%</strong></td>
            <td>+{{ $s->points }}</td>
            <td style="font-size:0.8rem;color:var(--text-soft)">{{ $s->duration_sec }} dtk</td>
            <td><span class="badge {{ $s->passed ? 'badge-green' : 'badge-red' }}">{{ $s->passed ? 'Lulus' : 'Belum' }}</span></td>
            <td>
              <div class="table-actions">
                <a href="{{ route('admin.scores.show', $s) }}" class="btn btn-outline btn-sm">Detail</a>
                <form action="{{ route('admin.scores.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus catatan skor ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger-ghost btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="empty-cell">Tidak ada data skor yang sesuai filter.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
