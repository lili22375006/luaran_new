<?php $__env->startSection('title', $pageTitle . ' — Jelajah LiterNum'); ?>

<?php $__env->startSection('content'); ?>
<div class="container quiz-container">
  <div class="quiz-topbar">
    <a href="<?php echo e($backUrl); ?>" class="btn btn-outline btn-sm" style="text-decoration:none" onclick="return confirm('Keluar dari permainan? Progres sesi belum disimpan.');">← Kembali</a>

    <div class="quiz-badges">
      <span class="badge-pill" id="quiz-game-badge"><?php echo e($pageTitle); ?></span>
      <span class="badge-pill badge-outline" id="quiz-level-badge">Level</span>
    </div>

    <div class="quiz-live-stats">
      <span class="live-chip chip-green" id="quiz-points-chip">0 Poin</span>
      <span class="live-chip chip-amber hidden" id="quiz-combo-chip">🔥 Combo</span>
      <span class="live-chip chip-blue" id="quiz-timer-chip">0 dtk</span>
    </div>
  </div>

  <!-- Arena Tematik: Balap Angka / Ular Tangga Teks / Harta Karun Kata -->
  <div id="game-arena" class="game-arena"></div>

  <div class="card question-card">
    <div class="question-meta">
      <div class="question-meta-left">
        <span class="badge-pill" id="quiz-progress-badge">Soal 1</span>
        <span class="topic-tag" id="quiz-topic-tag">Topik</span>
      </div>
      <button type="button" class="btn-lifeline" id="btn-lifeline">
        💡 Hapus 2 salah (<span id="lifeline-count">1</span>)
      </button>
    </div>

    <h3 class="question-text" id="quiz-question-text">Memuat soal...</h3>
    <div class="options-grid" id="quiz-options"></div>

    <div id="quiz-feedback" class="feedback-panel hidden" role="status" aria-live="polite">
      <div class="feedback-head">
        <span class="feedback-icon" id="feedback-icon"></span>
        <div class="feedback-head-text">
          <h4 id="feedback-title">Benar!</h4>
          <p id="feedback-subtitle">Permainan maju.</p>
        </div>
        <span class="feedback-points hidden" id="feedback-points">+20</span>
      </div>

      <div id="feedback-steps-box" class="steps-box hidden">
        <div class="steps-title">💡 Cara Benar &amp; Langkah Pengerjaan</div>
        <div class="correct-answer-line">
          Jawaban benar: <strong id="feedback-correct-answer">-</strong>
        </div>
        <ol id="feedback-steps-list" class="steps-list"></ol>
      </div>

      <div class="feedback-actions">
        <button type="button" class="btn btn-primary btn-lg" id="btn-next-question">
          <span id="btn-next-label">Soal Berikutnya</span> →
        </button>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
  'use strict';

  const cfg = <?php echo json_encode($gameConfig, 15, 512) ?>;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const Sound = window.LiterNumSound;
  const LETTERS = ['A', 'B', 'C', 'D'];
  const DICE = ['⚀', '⚁', '⚂', '⚃', '⚄', '⚅'];

  const quiz = {
    index: 0,
    position: 0,
    maxPosition: cfg.questions.length,
    diceValue: 1,
    lastMoveText: '',
    points: 0,
    combo: 0,
    bestCombo: 0,
    lifelinesLeft: 1,
    eliminated: [],
    answers: [],
    startedAt: Date.now(),
    qStartedAt: Date.now(),
    answered: false,
    timerId: null
  };

  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');

  function stopTimer() { if (quiz.timerId) { clearInterval(quiz.timerId); quiz.timerId = null; } }
  function startTimer() {
    stopTimer();
    quiz.qStartedAt = Date.now();
    $('quiz-timer-chip').textContent = '0 dtk';
    quiz.timerId = setInterval(() => {
      if (quiz.answered) return;
      $('quiz-timer-chip').textContent = Math.floor((Date.now() - quiz.qStartedAt) / 1000) + ' dtk';
    }, 500);
  }

  function renderArena() {
    const arena = $('game-arena');
    const ratio = quiz.maxPosition > 0 ? Math.min(1, Math.max(0, quiz.position / quiz.maxPosition)) : 0;

    if (cfg.isMixed) {
      const pct = Math.max(Math.round((quiz.index / cfg.questions.length) * 100), Math.round(ratio * 100));
      arena.innerHTML =
        '<div class="arena-title-row"><span>🎯 Ekspedisi Misi Gabungan (3 Mapel)</span><span>Posisi: ' + quiz.position + ' / ' + quiz.maxPosition + ' langkah</span></div>' +
        '<div class="progress-bar"><div class="progress-fill" style="width:' + pct + '%"></div></div>';
      return;
    }

    if (cfg.subject === 'matematika') {
      const left = 3 + ratio * 81;
      arena.innerHTML =
        '<div class="arena-title-row"><span>🏎️ Balap Angka — Maju menuju garis finis!</span><span>Jarak: ' + quiz.position + ' / ' + quiz.maxPosition + ' pos</span></div>' +
        '<div class="race-track"><div class="race-dashes"></div><span class="race-car" style="left:' + left + '%">🏎️</span><span class="race-finish">🏁</span></div>';
    } else if (cfg.subject === 'bahasa') {
      const totalTiles = Math.max(4, quiz.maxPosition + 1);
      const cols = Math.min(6, totalTiles);
      let tiles = '';
      for (let i = 0; i < totalTiles; i++) {
        const cls = ['snakes-tile'];
        if (i === quiz.position) cls.push('is-active');
        if (i === totalTiles - 1) cls.push('is-goal');
        else if (i > 0 && i % 2 === 1) cls.push('has-ladder');
        else if (i > 0) cls.push('has-snake');
        const label = i === 0 ? 'Start' : (i === totalTiles - 1 ? 'Finis' : 'Kotak ' + i);
        const token = i === quiz.position ? '♟️' : (i === totalTiles - 1 ? '🏆' : '');
        tiles += '<div class="' + cls.join(' ') + '">' + (token ? '<span class="tile-token">' + token + '</span>' : '') + '<span>' + label + '</span></div>';
      }
      const diceChar = DICE[(quiz.diceValue || 1) - 1] || '🎲';
      arena.innerHTML =
        '<div class="arena-title-row"><span>🎲 Ular Tangga Teks — Benar naik, salah mundur!</span><span>Posisi: Kotak ' + quiz.position + ' / ' + (totalTiles - 1) + '</span></div>' +
        '<div class="snakes-wrap">' +
          '<div class="dice-widget" id="snakes-dice-widget"><span class="dice-face">' + diceChar + '</span><span class="dice-label">' + esc(quiz.lastMoveText || 'Dadu') + '</span></div>' +
          '<div class="snakes-board" style="grid-template-columns:repeat(' + cols + ',minmax(0,1fr))">' + tiles + '</div>' +
        '</div>';
    } else {
      const left = 3 + ratio * 80;
      arena.innerHTML =
        '<div class="arena-title-row"><span>🗺️ Harta Karun Kata — Layarkan kapal ke pulau harta!</span><span>Pelayaran: ' + quiz.position + ' / ' + quiz.maxPosition + ' mil</span></div>' +
        '<div class="treasure-sea"><div class="sea-waves"></div><div class="sea-route"></div><span class="sea-ship" style="left:' + left + '%">⛵</span><span class="sea-island">🏝️</span></div>';
    }
  }

  function renderQuestion() {
    const q = cfg.questions[quiz.index];
    const sub = cfg.subjects[q.subject];
    const lvlName = (cfg.levels[cfg.level] && cfg.levels[cfg.level].name) || '';

    $('quiz-game-badge').textContent = cfg.isMixed ? '🎯 Misi Gabungan' : (sub.emoji + ' ' + sub.game_name);
    $('quiz-game-badge').style.background = cfg.isMixed ? 'var(--amber-soft)' : sub.bg;
    $('quiz-game-badge').style.color = cfg.isMixed ? '#fde68a' : '#fff';
    $('quiz-level-badge').textContent = cfg.isMixed ? sub.name : lvlName;
    $('quiz-points-chip').textContent = quiz.points + ' Poin';
    $('quiz-progress-badge').textContent = 'Soal ' + (quiz.index + 1) + ' / ' + cfg.questions.length;
    $('quiz-topic-tag').textContent = q.topic || 'Umum';

    const comboChip = $('quiz-combo-chip');
    if (quiz.combo >= 2) { comboChip.classList.remove('hidden'); comboChip.textContent = '🔥 Combo ×' + quiz.combo; }
    else comboChip.classList.add('hidden');

    $('lifeline-count').textContent = quiz.lifelinesLeft;
    $('btn-lifeline').disabled = quiz.lifelinesLeft <= 0;

    quiz.eliminated = [];
    quiz.answered = false;
    renderArena();

    $('quiz-question-text').textContent = q.question;
    const opts = $('quiz-options');
    opts.innerHTML = q.options.map((opt, idx) =>
      '<button type="button" class="option-btn" data-idx="' + idx + '">' +
        '<span class="option-key">' + LETTERS[idx] + '</span><span>' + esc(opt) + '</span>' +
      '</button>'
    ).join('');
    opts.querySelectorAll('.option-btn').forEach((b) => {
      b.addEventListener('click', () => choose(Number(b.dataset.idx)));
    });

    const fb = $('quiz-feedback');
    fb.classList.add('hidden');
    fb.classList.remove('is-correct', 'is-wrong');
    startTimer();
  }

  function useLifeline() {
    if (quiz.answered || quiz.lifelinesLeft <= 0) return;
    const q = cfg.questions[quiz.index];
    const wrongs = [0,1,2,3].filter((i) => i !== q.correctIndex).sort(() => Math.random() - 0.5).slice(0, 2);
    quiz.lifelinesLeft -= 1;
    quiz.eliminated = wrongs;
    wrongs.forEach((i) => {
      const btn = document.querySelector('#quiz-options .option-btn[data-idx="' + i + '"]');
      if (btn) { btn.disabled = true; btn.classList.add('eliminated'); }
    });
    $('lifeline-count').textContent = quiz.lifelinesLeft;
    $('btn-lifeline').disabled = true;
    Sound.click();
    window.showToast('2 pilihan jawaban salah telah dihapus!', 'amber');
  }

  function choose(idx) {
    if (quiz.answered || quiz.eliminated.includes(idx)) return;
    quiz.answered = true;
    stopTimer();

    const elapsed = (Date.now() - quiz.qStartedAt) / 1000;
    const q = cfg.questions[quiz.index];
    const ok = idx === q.correctIndex;
    let earned = 0;
    const notes = [];

    if (ok) {
      quiz.combo += 1;
      if (quiz.combo > quiz.bestCombo) quiz.bestCombo = quiz.combo;
      earned = cfg.pointsPerCorrect;
      if (elapsed <= cfg.speedLimitSec) { earned += cfg.speedBonus; notes.push('+' + cfg.speedBonus + ' kecepatan'); }
      if (quiz.combo >= 2) { earned += cfg.comboBonus; notes.push('+' + cfg.comboBonus + ' combo ×' + quiz.combo); }
      quiz.points += earned;
      quiz.position = Math.min(quiz.maxPosition, quiz.position + 1);
      if (!cfg.isMixed && cfg.subject === 'bahasa') {
        quiz.diceValue = 4 + Math.floor(Math.random() * 3);
        quiz.lastMoveText = 'Naik +1';
      }
      Sound.correct();
    } else {
      quiz.combo = 0;
      if (!cfg.isMixed && cfg.subject === 'bahasa') {
        quiz.diceValue = 1 + Math.floor(Math.random() * 3);
        if (quiz.position > 0) { quiz.position = Math.max(0, quiz.position - 1); quiz.lastMoveText = 'Mundur -1'; }
        else quiz.lastMoveText = 'Tetap';
      }
      Sound.wrong();
    }

    quiz.answers.push({
      question: q.question,
      options: q.options,
      selectedIndex: idx,
      correctIndex: q.correctIndex,
      steps: q.steps,
      isCorrect: ok
    });

    document.querySelectorAll('#quiz-options .option-btn').forEach((btn) => {
      const i = Number(btn.dataset.idx);
      btn.disabled = true;
      if (ok && i === idx) btn.classList.add('selected-correct');
      else if (!ok && i === idx) btn.classList.add('selected-wrong');
      else if (!ok && i === q.correctIndex) btn.classList.add('reveal-correct');
      else btn.classList.add('dimmed');
    });

    $('btn-lifeline').disabled = true;
    $('quiz-points-chip').textContent = quiz.points + ' Poin';
    renderArena();
    if (!cfg.isMixed && cfg.subject === 'bahasa') {
      const w = $('snakes-dice-widget');
      if (w) { w.classList.add('rolling'); setTimeout(() => w.classList.remove('rolling'), 550); }
    }

    const fb = $('quiz-feedback');
    fb.classList.remove('hidden', 'is-correct', 'is-wrong');
    if (ok) {
      fb.classList.add('is-correct');
      $('feedback-icon').textContent = '✓';
      $('feedback-title').textContent = 'Benar! Permainan maju';
      $('feedback-subtitle').textContent = notes.length ? ('Mantap! Bonus: ' + notes.join(' & ') + '.') : 'Poin bertambah dan langkahmu maju.';
      $('feedback-points').classList.remove('hidden');
      $('feedback-points').textContent = '+' + earned;
      $('feedback-steps-box').classList.add('hidden');
    } else {
      fb.classList.add('is-wrong');
      $('feedback-icon').textContent = '!';
      $('feedback-title').textContent = (!cfg.isMixed && cfg.subject === 'bahasa') ? 'Kurang tepat — Pion mundur!' : 'Kurang tepat — Pelajari cara benar';
      $('feedback-subtitle').textContent = 'Simak langkah pengerjaan berikut sebelum melanjutkan.';
      $('feedback-points').classList.add('hidden');
      $('feedback-steps-box').classList.remove('hidden');
      $('feedback-correct-answer').textContent = LETTERS[q.correctIndex] + '. ' + q.options[q.correctIndex];
      $('feedback-steps-list').innerHTML = q.steps.map((st) => '<li>' + esc(st) + '</li>').join('');
    }

    $('btn-next-label').textContent = quiz.index >= cfg.questions.length - 1 ? 'Simpan & Lihat Hasil' : 'Soal Berikutnya';
  }

  async function nextOrFinish() {
    if (!quiz.answered) return;
    if (quiz.index < cfg.questions.length - 1) {
      quiz.index += 1;
      Sound.click();
      renderQuestion();
      return;
    }

    const nextBtn = $('btn-next-question');
    nextBtn.disabled = true;
    $('btn-next-label').textContent = 'Menyimpan skor...';

    try {
      const res = await fetch(cfg.finishUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({
          is_mixed: cfg.isMixed,
          subject: cfg.subject,
          level: cfg.level,
          points: quiz.points,
          best_combo: quiz.bestCombo,
          duration_sec: Math.max(1, Math.round((Date.now() - quiz.startedAt) / 1000)),
          answers: quiz.answers
        })
      });
      if (!res.ok) throw new Error('Gagal menyimpan skor');
      const data = await res.json();
      window.location.href = data.redirect_url;
    } catch (err) {
      nextBtn.disabled = false;
      $('btn-next-label').textContent = 'Coba Simpan Lagi';
      window.showToast('Terjadi kesalahan saat menyimpan skor ke server.', 'error');
    }
  }

  $('btn-lifeline').addEventListener('click', useLifeline);
  $('btn-next-question').addEventListener('click', nextOrFinish);
  document.addEventListener('keydown', (e) => {
    const k = e.key.toLowerCase();
    if (!quiz.answered) {
      const map = { a: 0, b: 1, c: 2, d: 3, '1': 0, '2': 1, '3': 2, '4': 3 };
      if (k in map) { e.preventDefault(); choose(map[k]); }
    } else if (k === 'enter' || k === ' ') {
      e.preventDefault();
      nextOrFinish();
    }
  });

  renderQuestion();
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ANTIGRAFI\luaran_new\jelajah-liternum\resources\views/game/play.blade.php ENDPATH**/ ?>