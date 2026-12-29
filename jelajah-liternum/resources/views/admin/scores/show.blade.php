@extends('layouts.admin')

@section('title', 'Detail Sesi Skor #' . $score->id)
@section('heading', 'Detail Sesi Permainan #' . $score->id)
@section('subheading', ($score->teacher?->name ?? '-') . ' · ' . ($score->teacher?->school ?? '-'))

@section('actions')
  <a href="{{ route('admin.scores.index') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Rekap</a>
@endsection

@section('content')
@php($letters = ['A', 'B', 'C', 'D'])
<div class="kpi-grid kpi-grid-4">
  <div class="kpi-box">
    <span class="kpi-lbl">Nilai Akhir</span>
    <span class="kpi-val">{{ $score->percentage }}%</span>
    <span class="kpi-sub">{{ $score->passed ? 'LULUS' : 'BELUM LULUS' }}</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Jawaban Benar</span>
    <span class="kpi-val">{{ $score->correct_count }} / {{ $score->total_questions }}</span>
    <span class="kpi-sub">Salah: {{ $score->wrong_count }}</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Poin Diperoleh</span>
    <span class="kpi-val" style="color:#fde68a">+{{ $score->points }}</span>
    <span class="kpi-sub">Combo terbaik: {{ $score->best_combo }}×</span>
  </div>
  <div class="kpi-box">
    <span class="kpi-lbl">Permainan</span>
    <span class="kpi-val" style="font-size:1.15rem">
      {{ $score->is_mixed ? 'Misi Gabungan' : ($subjects[$score->subject]['game_name'] ?? $score->subject) }}
    </span>
    <span class="kpi-sub">
      {{ $score->is_mixed ? 'Campuran' : ($levels[$score->level]['name'] ?? $score->level) }} · {{ $score->duration_sec }} dtk
    </span>
  </div>
</div>

<section class="card">
  <div class="card-head">
    <h3>Rincian Jawaban &amp; Pembahasan</h3>
    <span style="font-size:0.8rem;color:var(--text-soft)">{{ $score->created_at?->format('d M Y, H:i') }}</span>
  </div>

  @forelse($score->answers ?? [] as $i => $a)
    <div class="review-item {{ !empty($a['isCorrect']) ? '' : 'wrong' }}">
      <p><strong>{{ $i + 1 }}. {{ $a['question'] }}</strong></p>
      <p style="color:var(--text-muted);font-size:0.85rem">
        Jawaban guru: <strong>{{ $letters[$a['selectedIndex']] ?? '' }}. {{ $a['options'][$a['selectedIndex']] ?? '' }}</strong>
        @if(!empty($a['isCorrect']))
          <span class="badge badge-green">Benar</span>
        @else
          <span class="badge badge-red">Salah</span> · Kunci: <strong>{{ $letters[$a['correctIndex']] ?? '' }}. {{ $a['options'][$a['correctIndex']] ?? '' }}</strong>
        @endif
      </p>
      <ol>
        @foreach($a['steps'] ?? [] as $st)
          <li>{{ $st }}</li>
        @endforeach
      </ol>
    </div>
  @empty
    <p style="color:var(--text-soft);margin:0">Tidak ada rincian jawaban tersimpan pada sesi ini.</p>
  @endforelse
</section>
@endsection
