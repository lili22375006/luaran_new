@extends('layouts.app')

@section('title', 'Materi — Jelajah LiterNum')

@section('content')
<div class="container">
  <div class="page-head">
    <div>
      <h2>Materi Literasi &amp; Numerasi</h2>
      <p>Ringkasan konsep inti SMA untuk Matematika, Bahasa Indonesia, dan Bahasa Inggris.</p>
    </div>
    <div class="chip-counter">{{ count($readIds) }} / {{ $totalMaterials }} Dibaca</div>
  </div>

  <div class="filter-tabs">
    <a href="{{ route('materi.index', ['subject' => 'all']) }}" class="tab-btn {{ $filter === 'all' ? 'active' : '' }}" style="text-decoration:none">Semua</a>
    @foreach($subjects as $subId => $sub)
      <a href="{{ route('materi.index', ['subject' => $subId]) }}" class="tab-btn {{ $filter === $subId ? 'active' : '' }}" style="text-decoration:none">{{ $sub['emoji'] }} {{ $sub['name'] }}</a>
    @endforeach
  </div>

  <div class="materi-grid">
    @foreach($materials as $m)
      @php
        $sub = $subjects[$m->subject] ?? reset($subjects);
        $isRead = in_array($m->id, $readIds, true);
        $canPlay = $m->level <= ($unlockedMap[$m->subject] ?? 1);
      @endphp
      <article class="materi-card {{ $isRead ? 'read' : '' }}">
        <div class="materi-card-top">
          <span class="badge-pill" style="background:{{ $sub['bg'] }};color:#fff">{{ $sub['emoji'] }} {{ $sub['name'] }}</span>
          <span class="badge-pill {{ $isRead ? 'badge-green' : 'badge-outline' }}">{{ $isRead ? '✓ Dibaca' : ($levels[$m->level]['name'] ?? 'Level '.$m->level) }}</span>
        </div>
        <h4>{{ $m->title }}</h4>
        <p>{{ $m->summary }}</p>
        <div class="materi-card-foot">
          <button
            type="button"
            class="btn btn-outline btn-sm"
            onclick='openMateriModal(@json($m), @json($sub), @json($levels[$m->level]["name"] ?? "Level ".$m->level), {{ $isRead ? "true" : "false" }}, "{{ route("materi.toggle", $m) }}", {{ $canPlay ? "true" : "false" }}, "{{ route("game.play", ["subject" => $m->subject, "level" => $m->level]) }}")'
          >Baca</button>
          @if($canPlay)
            <a href="{{ route('game.play', ['subject' => $m->subject, 'level' => $m->level]) }}" class="btn btn-primary btn-sm" style="text-decoration:none">Latihan →</a>
          @else
            <span style="font-size:0.78rem;color:var(--text-soft)">🔒 Terkunci</span>
          @endif
        </div>
      </article>
    @endforeach
  </div>
</div>

<!-- Modal Detail Materi -->
<div id="materi-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-header">
      <div>
        <span class="badge-pill" id="materi-modal-badge">Mapel</span>
        <h3 id="materi-modal-title" style="margin-top:6px">Judul</h3>
      </div>
      <button type="button" class="icon-btn" onclick="document.getElementById('materi-modal').classList.add('hidden')">✕</button>
    </div>
    <div class="modal-body" id="materi-modal-body"></div>
    <div class="modal-footer">
      <form id="materi-toggle-form" method="POST" style="display:inline">
        @csrf
        <button type="submit" class="btn btn-outline" id="materi-toggle-btn">Tandai Sudah Dibaca</button>
      </form>
      <a id="materi-practice-link" href="#" class="btn btn-primary" style="text-decoration:none">Latihan Mapel Ini</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }
  function openMateriModal(m, sub, lvlName, isRead, toggleUrl, canPlay, playUrl) {
    document.getElementById('materi-modal-badge').textContent = sub.emoji + ' ' + sub.name + ' · ' + lvlName;
    document.getElementById('materi-modal-title').textContent = m.title;
    const pts = (m.points || []).map((p) => '<li>' + escHtml(p) + '</li>').join('');
    document.getElementById('materi-modal-body').innerHTML =
      '<p style="margin-top:0;color:var(--text-muted)">' + escHtml(m.summary) + '</p>' +
      '<div class="materi-detail-box"><h5>Poin Kunci</h5><ul>' + pts + '</ul></div>' +
      '<div class="materi-example-box"><strong>' + escHtml(m.example) + '</strong></div>';
    document.getElementById('materi-toggle-form').action = toggleUrl;
    document.getElementById('materi-toggle-btn').textContent = isRead ? '✓ Sudah Dibaca (Batal)' : 'Tandai Sudah Dibaca';
    const pl = document.getElementById('materi-practice-link');
    pl.href = playUrl;
    pl.style.display = canPlay ? 'inline-flex' : 'none';
    document.getElementById('materi-modal').classList.remove('hidden');
  }
  document.getElementById('materi-modal').addEventListener('click', (e) => {
    if (e.target.id === 'materi-modal') e.target.classList.add('hidden');
  });
</script>
@endpush
