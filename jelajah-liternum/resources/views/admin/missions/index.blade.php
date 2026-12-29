@extends('layouts.admin')

@section('title', 'Monitoring Misi')
@section('heading', 'Monitoring Misi')
@section('subheading', 'Pantau tingkat penyelesaian misi & total bonus poin yang telah diklaim guru')

@section('content')
<div class="kpi-grid kpi-grid-4">
  <div class="kpi-box">
    <span class="kpi-lbl">Total Misi Aktif</span>
    <span class="kpi-val">{{ $missions->count() }}</span>
    <span class="kpi-sub">Target pencapaian guru</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Total Klaim</span>
    <span class="kpi-val">{{ $totalClaims }}</span>
    <span class="kpi-sub">Seluruh guru</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Bonus Tersalurkan</span>
    <span class="kpi-val" style="color:#fde68a">{{ $totalBonusDistributed }}</span>
    <span class="kpi-sub">Akumulasi poin misi</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Rata-rata Penyelesaian</span>
    <span class="kpi-val">{{ $missions->count() ? (int) round($missions->avg('completion_pct')) : 0 }}%</span>
    <span class="kpi-sub">Dari seluruh guru</span>
  </div>
</div>

<section class="card" style="padding:0;overflow:hidden">
  <div class="card-head" style="padding:18px 22px 0">
    <h3>Statistik per Misi</h3>
  </div>
  <div class="table-wrap" style="margin-top:12px">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Misi</th>
          <th>Target</th>
          <th>Hadiah</th>
          <th>Guru Mengklaim</th>
          <th>Total Poin</th>
          <th style="width:180px">Rasio Klaim</th>
        </tr>
      </thead>
      <tbody>
        @foreach($missions as $m)
          <tr>
            <td>
              <strong>{{ $m['title'] }}</strong>
              <div style="font-size:0.78rem;color:var(--text-soft)">{{ $m['desc'] }}</div>
            </td>
            <td>{{ $m['target'] }}</td>
            <td><span class="badge badge-amber">+{{ $m['reward'] }}</span></td>
            <td>{{ $m['claims_count'] }} guru</td>
            <td><strong style="color:#fde68a">{{ $m['total_reward'] }}</strong></td>
            <td>
              <div style="display:flex;align-items:center;gap:8px">
                <div class="bar-track" style="flex:1;height:10px">
                  <div class="bar-fill" style="width:{{ min(100, $m['completion_pct']) }}%;background:#22c55e"></div>
                </div>
                <span style="font-size:0.78rem;font-weight:700;width:36px;text-align:right">{{ $m['completion_pct'] }}%</span>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

<section class="card" style="padding:0;overflow:hidden">
  <div class="card-head" style="padding:18px 22px 0">
    <h3>Klaim Misi Terbaru</h3>
  </div>
  <div class="table-wrap" style="margin-top:12px">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Guru &amp; Sekolah</th>
          <th>Misi</th>
          <th>Bonus</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentClaims as $c)
          <tr>
            <td style="font-size:0.8rem;color:var(--text-soft)">{{ \Illuminate\Support\Carbon::parse($c->created_at)->format('d M Y, H:i') }}</td>
            <td>
              <a href="{{ route('admin.teachers.show', $c->teacher_id) }}" style="text-decoration:none;font-weight:700;color:#fff">{{ $c->teacher_name }}</a>
              <div style="font-size:0.75rem;color:var(--text-soft)">{{ $c->teacher_school }}</div>
            </td>
            <td><strong>{{ $c->mission_title }}</strong></td>
            <td><span class="badge badge-green">+{{ $c->reward }}</span></td>
          </tr>
        @empty
          <tr><td colspan="4" class="empty-cell">Belum ada klaim misi oleh guru.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
