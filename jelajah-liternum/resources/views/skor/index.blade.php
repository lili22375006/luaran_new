@extends('layouts.app')

@section('title', 'Skor — Jelajah LiterNum')

@section('content')
<div class="container">
  <div class="page-head">
    <div>
      <h2>Skor &amp; Riwayat Permainan</h2>
      <p>Rekap hasil tersimpan di database untuk <strong>{{ $teacher->name }} ({{ $teacher->school }})</strong>.</p>
    </div>
    <div class="head-actions">
      <a href="{{ route('skor.export') }}" class="btn btn-outline btn-sm" style="text-decoration:none">Ekspor CSV</a>
      <form action="{{ route('skor.reset') }}" method="POST" onsubmit="return confirm('Reset seluruh riwayat skor dan level terbuka untuk profil ini?');">
        @csrf
        <button type="submit" class="btn btn-danger-ghost btn-sm">Reset Riwayat</button>
      </form>
    </div>
  </div>

  <div class="kpi-row">
    <div class="kpi-card">
      <span class="kpi-card-label">Level Ditaklukkan</span>
      <strong>{{ $passedLevels }} / 9</strong>
    </div>
    <div class="kpi-card">
      <span class="kpi-card-label">Total Sesi</span>
      <strong>{{ $allScores->count() }}</strong>
    </div>
    <div class="kpi-card">
      <span class="kpi-card-label">Rata-rata Nilai</span>
      <strong>{{ $avgPct }}%</strong>
    </div>
    <div class="kpi-card">
      <span class="kpi-card-label">Total Poin</span>
      <strong>{{ $totalPoints }}</strong>
    </div>
  </div>

  <div class="card section-card">
    <div class="section-card-head">
      <h3>Capaian Terbaik per Permainan</h3>
      <span class="kkm-legend"><span class="kkm-dot"></span> Batas Lulus 70%</span>
    </div>
    <div class="bar-chart">
      @foreach($chart as $row)
        <div class="bar-row">
          <span class="bar-label">{{ $row['emoji'] }} {{ $row['game_name'] }}</span>
          <div class="bar-track">
            <div class="bar-fill" style="width:{{ $row['best'] }}%;background:{{ $row['color'] }}"></div>
            <div class="bar-kkm"></div>
          </div>
          <span class="bar-val">{{ $row['best'] }}%</span>
        </div>
      @endforeach
    </div>
  </div>

  <div class="card section-card">
    <div class="section-card-head">
      <h3>Riwayat Skor Tersimpan</h3>
      <form action="{{ route('skor.index') }}" method="GET" class="inline-filters">
        <select name="subject" class="form-control form-control-sm" onchange="this.form.submit()">
          <option value="all" {{ $subFilter === 'all' ? 'selected' : '' }}>Semua Mapel</option>
          @foreach($subjects as $subId => $sub)
            <option value="{{ $subId }}" {{ $subFilter === $subId ? 'selected' : '' }}>{{ $sub['name'] }}</option>
          @endforeach
          <option value="mixed" {{ $subFilter === 'mixed' ? 'selected' : '' }}>Misi Gabungan</option>
        </select>
        <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
          <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
          <option value="passed" {{ $statusFilter === 'passed' ? 'selected' : '' }}>Lulus (≥70%)</option>
          <option value="failed" {{ $statusFilter === 'failed' ? 'selected' : '' }}>Belum Lulus (&lt;70%)</option>
        </select>
      </form>
    </div>

    @if($history->isEmpty())
      <div class="empty-state">
        <p>Belum ada riwayat skor tersimpan. Yuk mainkan game pertama Anda!</p>
        <a href="{{ route('menu') }}" class="btn btn-primary btn-sm" style="text-decoration:none">Kembali ke Menu</a>
      </div>
    @else
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Waktu</th>
              <th>Permainan &amp; Level</th>
              <th>Benar</th>
              <th>Nilai</th>
              <th>Poin</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($history as $item)
              @php
                $label = $item->is_mixed
                    ? '🎯 Misi Gabungan'
                    : (($subjects[$item->subject]['emoji'] ?? '') . ' ' . ($subjects[$item->subject]['game_name'] ?? $item->subject) . ' · ' . ($levels[$item->level]['name'] ?? 'Level ' . $item->level));
              @endphp
              <tr>
                <td>{{ $item->created_at?->format('d M Y, H:i') }}</td>
                <td><strong>{{ $label }}</strong></td>
                <td>{{ $item->correct_count }} / {{ $item->total_questions }}</td>
                <td><strong>{{ $item->percentage }}%</strong></td>
                <td>+{{ $item->points }}</td>
                <td>
                  <span class="badge-pill {{ $item->passed ? 'badge-green' : 'badge-red' }}">
                    {{ $item->passed ? 'Lulus' : 'Belum Lulus' }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
