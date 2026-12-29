@extends('layouts.app')

@section('title', 'Misi Gabungan — Jelajah LiterNum')

@section('content')
<div class="container">
  <div class="page-head">
    <div>
      <h2>Misi Gabungan</h2>
      <p>Uji kemampuan literasi &amp; numerasi sekaligus dalam satu tantangan lintas 3 mata pelajaran.</p>
    </div>
    <div class="chip-counter chip-amber">{{ $teacher->bonus_points }} Bonus Poin</div>
  </div>

  <div class="combo-hero-card">
    <div class="combo-hero-content">
      <span class="badge-pill badge-amber">Mode Campuran 3 Mapel</span>
      <h3>Ekspedisi Gabungan LiterNum</h3>
      <p>Selesaikan <strong>6 soal acak</strong> gabungan dari <strong>Balap Angka</strong> (Matematika), <strong>Ular Tangga Teks</strong> (Bahasa Indonesia), dan <strong>Harta Karun Kata</strong> (Bahasa Inggris) dengan bonus kecepatan, combo, dan 1 bantuan 50:50!</p>
    </div>
    <a href="{{ route('game.mixed') }}" class="btn btn-primary btn-lg" style="text-decoration:none">Mulai Misi Gabungan</a>
  </div>

  <h3 class="section-subtitle">Daftar Misi &amp; Pencapaian</h3>
  <div class="mission-grid">
    @foreach($missions as $m)
      <article class="mission-card {{ $m['claimed'] ? 'claimed' : ($m['claimable'] ? 'claimable' : '') }}">
        <div class="mission-top">
          <div>
            <h4>{{ $m['title'] }}</h4>
            <p>{{ $m['desc'] }}</p>
          </div>
          <span class="mission-reward">+{{ $m['reward'] }}</span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" style="width:{{ $m['pct'] }}%"></div>
        </div>
        <div class="mission-foot">
          <span>Progres: {{ $m['current'] }} / {{ $m['target'] }}</span>
          @if($m['claimed'])
            <span class="badge-pill badge-green">✓ Diklaim</span>
          @elseif($m['claimable'])
            <form action="{{ route('misi.claim', $m['key']) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-primary btn-sm">Klaim +{{ $m['reward'] }}</button>
            </form>
          @else
            <span>{{ $m['pct'] }}%</span>
          @endif
        </div>
      </article>
    @endforeach
  </div>
</div>
@endsection
