@extends('layouts.app')

@section('title', 'Hasil Permainan — Jelajah LiterNum')

@section('content')
@php
  $circ = 2 * pi() * 58;
  $offset = $circ * (1 - ($score->percentage / 100));
  $letters = ['A', 'B', 'C', 'D'];
  $mins = intdiv($score->duration_sec, 60);
  $secs = $score->duration_sec % 60;
  $durLabel = $mins > 0 ? "{$mins} mnt {$secs} dtk" : max(1, $score->duration_sec) . ' dtk';
@endphp
<div class="container result-container">
  <div class="card result-card {{ $score->passed ? '' : 'is-failed' }}">
    <div class="result-top-row">
      <span class="saved-badge">✓ Skor tersimpan di database</span>
    </div>

    <div class="result-main">
      <div class="score-gauge-wrap">
        <svg class="score-gauge" viewBox="0 0 140 140">
          <circle class="gauge-bg" cx="70" cy="70" r="58"></circle>
          <circle class="gauge-fill" id="result-gauge-fill" cx="70" cy="70" r="58" stroke-dasharray="{{ round($circ, 2) }}" stroke-dashoffset="{{ round($circ, 2) }}"></circle>
        </svg>
        <div class="gauge-center">
          <strong>{{ $score->percentage }}%</strong>
          <span>Benar</span>
        </div>
      </div>

      <div class="result-info">
        <span class="result-badge">{{ $score->passed ? 'LULUS LEVEL ✓' : 'BELUM LULUS' }}</span>
        <h2>{{ $score->passed ? 'Hebat! Lulus ' . $gameLabel : 'Belum Lulus ' . $gameLabel }}</h2>
        <p>
          @if($score->passed)
            Skor Anda {{ $score->percentage }}% (memenuhi syarat minimal 70%).
          @else
            Skor Anda {{ $score->percentage }}%. Dibutuhkan minimal 70% benar untuk membuka level berikutnya.
          @endif
        </p>

        @if($newlyUnlocked)
          <div class="unlock-banner">🎉 Level {{ $levels[$newlyUnlocked]['name'] ?? 'Level '.$newlyUnlocked }} sekarang terbuka!</div>
        @elseif($score->passed && !$score->is_mixed && $score->level === 3)
          <div class="unlock-banner">🏆 Semua level di {{ $subjects[$score->subject]['game_name'] ?? '' }} telah ditaklukkan!</div>
        @endif

        <p class="result-saved-meta">Tersimpan: {{ $teacher->name }} · {{ $teacher->school }} · {{ $score->created_at?->format('d M Y, H:i') }}</p>
      </div>
    </div>

    <div class="result-stats-grid">
      <div class="res-stat"><span>Benar / Soal</span><strong>{{ $score->correct_count }} / {{ $score->total_questions }}</strong></div>
      <div class="res-stat"><span>Total Poin</span><strong>+{{ $score->points }}</strong></div>
      <div class="res-stat"><span>Combo Terbaik</span><strong>{{ $score->best_combo }}×</strong></div>
      <div class="res-stat"><span>Waktu Total</span><strong>{{ $durLabel }}</strong></div>
    </div>

    <div class="result-actions">
      @if($score->passed && !$score->is_mixed && $score->level < 3)
        <a href="{{ route('game.play', ['subject' => $score->subject, 'level' => $score->level + 1]) }}" class="btn btn-primary btn-lg" style="text-decoration:none">
          Lanjut {{ $levels[$score->level + 1]['name'] ?? 'Level Berikutnya' }} →
        </a>
        <a href="{{ route('game.play', ['subject' => $score->subject, 'level' => $score->level]) }}" class="btn btn-outline btn-lg" style="text-decoration:none">Ulangi Level</a>
      @else
        <a href="{{ $score->is_mixed ? route('game.mixed') : route('game.play', ['subject' => $score->subject, 'level' => $score->level]) }}" class="btn btn-primary btn-lg" style="text-decoration:none">Ulangi Level</a>
      @endif
      <a href="{{ route('menu') }}" class="btn btn-outline btn-lg" style="text-decoration:none">Kembali ke Menu</a>
      <form action="{{ route('logout') }}" method="POST" style="display:inline" onsubmit="return confirm('Keluar dari Jelajah LiterNum?');">
        @csrf
        <button type="submit" class="btn btn-danger-ghost btn-lg">Keluar</button>
      </form>
    </div>
  </div>

  <div class="card section-card">
    <div class="section-card-head">
      <h3>Review Jawaban &amp; Langkah Pengerjaan</h3>
      <button type="button" class="btn btn-outline btn-sm" id="btn-toggle-review">Tampilkan Detail</button>
    </div>
    <div id="result-review-list" class="review-list hidden">
      @foreach($score->answers ?? [] as $i => $a)
        <div class="review-item {{ !empty($a['isCorrect']) ? '' : 'wrong' }}">
          <p class="review-item-q">{{ $i + 1 }}. {{ $a['question'] }}</p>
          <p class="review-item-ans">
            Jawaban Anda: <strong>{{ $letters[$a['selectedIndex']] ?? '' }}. {{ $a['options'][$a['selectedIndex']] ?? '' }}</strong>
            @if(!empty($a['isCorrect']))
              <span class="badge-pill badge-green">Benar</span>
            @else
              <span class="badge-pill badge-red">Salah</span> · Benar: <strong>{{ $letters[$a['correctIndex']] ?? '' }}. {{ $a['options'][$a['correctIndex']] ?? '' }}</strong>
            @endif
          </p>
          <ol class="review-item-steps">
            @foreach($a['steps'] ?? [] as $st)
              <li>{{ $st }}</li>
            @endforeach
          </ol>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  requestAnimationFrame(() => {
    document.getElementById('result-gauge-fill').style.strokeDashoffset = '{{ round($offset, 2) }}';
  });

  document.getElementById('btn-toggle-review').addEventListener('click', () => {
    const hidden = document.getElementById('result-review-list').classList.toggle('hidden');
    document.getElementById('btn-toggle-review').textContent = hidden ? 'Tampilkan Detail' : 'Sembunyikan Detail';
  });

  @if($score->passed)
    window.LiterNumSound.pass();
    (function confetti() {
      const canvas = document.getElementById('confetti-canvas');
      const ctx = canvas.getContext('2d');
      const dpr = window.devicePixelRatio || 1;
      const w = window.innerWidth, h = window.innerHeight;
      canvas.width = w * dpr; canvas.height = h * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      const colors = ['#38bdf8', '#22c55e', '#facc15', '#fb7185', '#a78bfa'];
      const ps = Array.from({ length: 100 }, (_, i) => ({
        x: Math.random() * w, y: -20 - Math.random() * 140,
        vx: (Math.random() - 0.5) * 4, vy: 2.5 + Math.random() * 3.8,
        size: 5 + Math.random() * 6, rot: Math.random() * Math.PI * 2,
        vrot: (Math.random() - 0.5) * 0.2, color: colors[i % colors.length]
      }));
      let f = 0;
      (function tick() {
        ctx.clearRect(0, 0, w, h);
        let alive = false;
        ps.forEach((p) => {
          p.x += p.vx; p.y += p.vy; p.vy += 0.08; p.rot += p.vrot;
          if (p.y < h + 30 && f < 180) {
            alive = true;
            ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.rot);
            ctx.globalAlpha = Math.max(0, 1 - Math.max(0, f - 120) / 60);
            ctx.fillStyle = p.color; ctx.fillRect(-p.size/2, -p.size/2, p.size, p.size*0.6); ctx.restore();
          }
        });
        f++;
        if (alive) requestAnimationFrame(tick); else ctx.clearRect(0, 0, w, h);
      })();
    })();
  @else
    window.LiterNumSound.fail();
  @endif
</script>
@endpush
