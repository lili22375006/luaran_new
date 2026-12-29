@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan sistem literasi & numerasi Jelajah LiterNum')

@section('actions')
  <a href="{{ route('admin.scores.export') }}" class="btn btn-outline btn-sm">Ekspor Skor CSV</a>
  <a href="{{ route('admin.questions.index') }}" class="btn btn-primary btn-sm">+ Kelola Soal</a>
@endsection

@section('content')
<!-- KPI Grid -->
<div class="kpi-grid">
  <div class="kpi-box">
    <span class="kpi-lbl">Total Guru</span>
    <span class="kpi-val">{{ $totalTeachers }}</span>
    <span class="kpi-sub">{{ $totalSchools }} sekolah</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Sesi Bermain</span>
    <span class="kpi-val">{{ $totalSessions }}</span>
    <span class="kpi-sub">Semua mode game</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Rata-rata Nilai</span>
    <span class="kpi-val">{{ $avgScore }}%</span>
    <span class="kpi-sub">KKM aktif: {{ $passThreshold }}%</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Tingkat Kelulusan</span>
    <span class="kpi-val">{{ $passRate }}%</span>
    <span class="kpi-sub">Lulus ≥ {{ $passThreshold }}%</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Total Soal</span>
    <span class="kpi-val">{{ $totalQuestions }}</span>
    <span class="kpi-sub">{{ $customQuestions }} soal kustom</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Total Materi</span>
    <span class="kpi-val">{{ $totalMaterials }}</span>
    <span class="kpi-sub">3 mapel × 3 level</span>
  </div>
</div>

<!-- Row 1: Subject Stats + Question Matrix -->
<div class="grid-2 grid-2-wrap">
  <section class="card">
    <div class="card-head">
      <div>
        <h3>Performa per Permainan</h3>
        <p>Rata-rata skor dan rasio kelulusan (garis kuning = KKM {{ $passThreshold }}%)</p>
      </div>
    </div>
    <div class="bar-list">
      @foreach($subjectStats as $st)
        <div class="bar-row">
          <span class="bar-label">{{ $st['emoji'] }} {{ $st['game_name'] }}</span>
          <div class="bar-track">
            <div class="bar-fill" style="width:{{ $st['avg'] }}%;background:{{ $st['avg'] >= $passThreshold ? '#22c55e' : $st['color'] }}"></div>
            <div class="bar-kkm" style="left:{{ $passThreshold }}%"></div>
          </div>
          <span class="bar-val">{{ $st['avg'] }}% · {{ $st['sessions'] }}×</span>
        </div>
      @endforeach
    </div>
  </section>

  <section class="card">
    <div class="card-head">
      <div>
        <h3>Matriks Distribusi Soal</h3>
        <p>Jumlah soal tersedia pada setiap mapel &amp; level</p>
      </div>
      <a href="{{ route('admin.questions.index') }}" class="btn btn-outline btn-sm">Kelola</a>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Permainan / Mapel</th>
            @foreach($levels as $lvl)
              <th style="text-align:center">{{ $lvl['name'] }}</th>
            @endforeach
            <th style="text-align:center">Total</th>
          </tr>
        </thead>
        <tbody>
          @foreach($matrix as $row)
            <tr>
              <td><strong>{{ $row['subject']['emoji'] }} {{ $row['subject']['name'] }}</strong></td>
              @foreach($levels as $lvlId => $lvl)
                @php($cnt = $row['levels'][$lvlId] ?? 0)
                <td class="matrix-cell {{ $cnt < 3 ? 'warn' : 'ok' }}">{{ $cnt }}</td>
              @endforeach
              <td class="matrix-cell"><strong>{{ $row['total'] }}</strong></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
</div>

<!-- Row 2: Top Teachers + Recent Scores -->
<div class="grid-2">
  <section class="card">
    <div class="card-head">
      <div>
        <h3>Top 5 Guru Berprestasi</h3>
        <p>Berdasarkan akumulasi poin permainan &amp; bonus misi</p>
      </div>
      <a href="{{ route('admin.teachers.index') }}" class="btn btn-outline btn-sm">Semua Guru</a>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Guru &amp; Sekolah</th>
            <th>Level</th>
            <th>Poin</th>
          </tr>
        </thead>
        <tbody>
          @forelse($topTeachers as $i => $t)
            <tr>
              <td><span class="badge {{ $i === 0 ? 'badge-amber' : 'badge-outline' }}">{{ $i + 1 }}</span></td>
              <td>
                <a href="{{ route('admin.teachers.show', $t['id']) }}" style="text-decoration:none;font-weight:700;color:#fff">{{ $t['name'] }}</a>
                <div style="font-size:0.76rem;color:var(--text-soft)">{{ $t['school'] }}</div>
              </td>
              <td>{{ $t['levels_passed'] }} / 9</td>
              <td><strong style="color:#fde68a">{{ $t['total_points'] }}</strong></td>
            </tr>
          @empty
            <tr><td colspan="4" class="empty-cell">Belum ada data guru terdaftar.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <section class="card">
    <div class="card-head">
      <div>
        <h3>Aktivitas Bermain Terbaru</h3>
        <p>8 sesi terakhir yang tersimpan di database</p>
      </div>
      <a href="{{ route('admin.scores.index') }}" class="btn btn-outline btn-sm">Semua Skor</a>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Guru</th>
            <th>Permainan</th>
            <th>Nilai</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentScores as $s)
            <tr>
              <td>
                <strong>{{ $s->teacher?->name ?? '-' }}</strong>
                <div style="font-size:0.74rem;color:var(--text-soft)">{{ $s->created_at?->format('d/m H:i') }}</div>
              </td>
              <td>
                @if($s->is_mixed)
                  🎯 Misi Gabungan
                @else
                  {{ $subjects[$s->subject]['emoji'] ?? '' }} {{ $subjects[$s->subject]['game_name'] ?? $s->subject }}
                  <span style="color:var(--text-soft)">({{ $levels[$s->level]['name'] ?? $s->level }})</span>
                @endif
              </td>
              <td><strong>{{ $s->percentage }}%</strong></td>
              <td>
                <span class="badge {{ $s->passed ? 'badge-green' : 'badge-red' }}">{{ $s->passed ? 'Lulus' : 'Belum' }}</span>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="empty-cell">Belum ada riwayat permainan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>
@endsection
