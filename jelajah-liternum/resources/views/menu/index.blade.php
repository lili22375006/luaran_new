@extends('layouts.app')

@section('title', 'Menu Utama — Jelajah LiterNum')

@section('content')
<div class="container menu-container">
  <div class="hero-banner">
    <div class="hero-banner-top">
      <div>
        <h2>Halo, {{ $teacher->name }}!</h2>
        <p class="hero-sub">
          <span>{{ $passedLevels }} dari {{ $totalLevels }} level sudah ditaklukkan</span>
          <span class="hero-dot">·</span>
          <span>{{ $teacher->school }}</span>
        </p>
      </div>
      <div class="hero-points-badge">
        <span class="hp-label">Total Poin</span>
        <strong>{{ $totalPoints }}</strong>
      </div>
    </div>

    <div class="hero-progress-track">
      <div class="hero-progress-fill" style="width: {{ $progressPct }}%"></div>
    </div>

    <div class="hero-mode-row">
      <span class="hero-mode-label">Jumlah soal per level:</span>
      <form action="{{ route('menu.mode') }}" method="POST" class="mode-toggle">
        @csrf
        <button type="submit" name="questions_per_level" value="3" class="mode-btn {{ $qpl === 3 ? 'active' : '' }}">3 Soal (Cepat)</button>
        <button type="submit" name="questions_per_level" value="5" class="mode-btn {{ $qpl === 5 ? 'active' : '' }}">5 Soal (Lengkap)</button>
      </form>
      <span class="hero-mode-hint">Syarat lulus: min. {{ $minCorrect }}/{{ $qpl }} benar (≥70%)</span>
    </div>
  </div>

  <div class="games-grid">
    @foreach($gameCards as $card)
      <article class="game-card">
        <div class="game-card-head {{ $card['head_class'] }}">
          <div class="game-icon-box" aria-hidden="true">{{ $card['emoji'] }}</div>
          <div>
            <h3>{{ $card['game_name'] }}</h3>
            <span>{{ $card['name'] }}</span>
          </div>
        </div>
        <div class="game-card-body">
          @foreach($card['levels'] as $lvl)
            @if($lvl['unlocked'])
              @php
                $cls = 'level-row-btn';
                $label = $lvl['name'] . ' · Mainkan';
                if ($lvl['passed']) {
                    $cls .= ' is-passed';
                    $label = $lvl['name'] . ' · ' . $lvl['best'] . '% ✓';
                } elseif ($lvl['best'] !== null) {
                    $cls .= ' is-failed';
                    $label = $lvl['name'] . ' · ' . $lvl['best'] . '%';
                }
              @endphp
              <a href="{{ route('game.play', ['subject' => $card['id'], 'level' => $lvl['id']]) }}" class="{{ $cls }}" style="text-decoration:none;display:block">
                {{ $label }}
              </a>
            @else
              <button type="button" class="level-row-btn" disabled>{{ $lvl['name'] }} · Terkunci</button>
            @endif
          @endforeach
        </div>
      </article>
    @endforeach
  </div>
</div>
@endsection
