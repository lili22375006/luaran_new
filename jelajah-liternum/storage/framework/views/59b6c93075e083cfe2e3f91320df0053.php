<?php $__env->startSection('title', 'Hasil Permainan — Jelajah LiterNum'); ?>

<?php $__env->startSection('content'); ?>
<?php
  $circ = 2 * pi() * 58;
  $offset = $circ * (1 - ($score->percentage / 100));
  $letters = ['A', 'B', 'C', 'D'];
  $mins = intdiv($score->duration_sec, 60);
  $secs = $score->duration_sec % 60;
  $durLabel = $mins > 0 ? "{$mins} mnt {$secs} dtk" : max(1, $score->duration_sec) . ' dtk';
?>
<div class="container result-container">
  <div class="card result-card <?php echo e($score->passed ? '' : 'is-failed'); ?>">
    <div class="result-top-row">
      <span class="saved-badge">✓ Skor tersimpan di database</span>
    </div>

    <div class="result-main">
      <div class="score-gauge-wrap">
        <svg class="score-gauge" viewBox="0 0 140 140">
          <circle class="gauge-bg" cx="70" cy="70" r="58"></circle>
          <circle class="gauge-fill" id="result-gauge-fill" cx="70" cy="70" r="58" stroke-dasharray="<?php echo e(round($circ, 2)); ?>" stroke-dashoffset="<?php echo e(round($circ, 2)); ?>"></circle>
        </svg>
        <div class="gauge-center">
          <strong><?php echo e($score->percentage); ?>%</strong>
          <span>Benar</span>
        </div>
      </div>

      <div class="result-info">
        <span class="result-badge"><?php echo e($score->passed ? 'LULUS LEVEL ✓' : 'BELUM LULUS'); ?></span>
        <h2><?php echo e($score->passed ? 'Hebat! Lulus ' . $gameLabel : 'Belum Lulus ' . $gameLabel); ?></h2>
        <p>
          <?php if($score->passed): ?>
            Skor Anda <?php echo e($score->percentage); ?>% (memenuhi syarat minimal 70%).
          <?php else: ?>
            Skor Anda <?php echo e($score->percentage); ?>%. Dibutuhkan minimal 70% benar untuk membuka level berikutnya.
          <?php endif; ?>
        </p>

        <?php if($newlyUnlocked): ?>
          <div class="unlock-banner">🎉 Level <?php echo e($levels[$newlyUnlocked]['name'] ?? 'Level '.$newlyUnlocked); ?> sekarang terbuka!</div>
        <?php elseif($score->passed && !$score->is_mixed && $score->level === 3): ?>
          <div class="unlock-banner">🏆 Semua level di <?php echo e($subjects[$score->subject]['game_name'] ?? ''); ?> telah ditaklukkan!</div>
        <?php endif; ?>

        <p class="result-saved-meta">Tersimpan: <?php echo e($teacher->name); ?> · <?php echo e($teacher->school); ?> · <?php echo e($score->created_at?->format('d M Y, H:i')); ?></p>
      </div>
    </div>

    <div class="result-stats-grid">
      <div class="res-stat"><span>Benar / Soal</span><strong><?php echo e($score->correct_count); ?> / <?php echo e($score->total_questions); ?></strong></div>
      <div class="res-stat"><span>Total Poin</span><strong>+<?php echo e($score->points); ?></strong></div>
      <div class="res-stat"><span>Combo Terbaik</span><strong><?php echo e($score->best_combo); ?>×</strong></div>
      <div class="res-stat"><span>Waktu Total</span><strong><?php echo e($durLabel); ?></strong></div>
    </div>

    <div class="result-actions">
      <?php if($score->passed && !$score->is_mixed && $score->level < 3): ?>
        <a href="<?php echo e(route('game.play', ['subject' => $score->subject, 'level' => $score->level + 1])); ?>" class="btn btn-primary btn-lg" style="text-decoration:none">
          Lanjut <?php echo e($levels[$score->level + 1]['name'] ?? 'Level Berikutnya'); ?> →
        </a>
        <a href="<?php echo e(route('game.play', ['subject' => $score->subject, 'level' => $score->level])); ?>" class="btn btn-outline btn-lg" style="text-decoration:none">Ulangi Level</a>
      <?php else: ?>
        <a href="<?php echo e($score->is_mixed ? route('game.mixed') : route('game.play', ['subject' => $score->subject, 'level' => $score->level])); ?>" class="btn btn-primary btn-lg" style="text-decoration:none">Ulangi Level</a>
      <?php endif; ?>
      <a href="<?php echo e(route('menu')); ?>" class="btn btn-outline btn-lg" style="text-decoration:none">Kembali ke Menu</a>
      <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline" onsubmit="return confirm('Keluar dari Jelajah LiterNum?');">
        <?php echo csrf_field(); ?>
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
      <?php $__currentLoopData = $score->answers ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="review-item <?php echo e(!empty($a['isCorrect']) ? '' : 'wrong'); ?>">
          <p class="review-item-q"><?php echo e($i + 1); ?>. <?php echo e($a['question']); ?></p>
          <p class="review-item-ans">
            Jawaban Anda: <strong><?php echo e($letters[$a['selectedIndex']] ?? ''); ?>. <?php echo e($a['options'][$a['selectedIndex']] ?? ''); ?></strong>
            <?php if(!empty($a['isCorrect'])): ?>
              <span class="badge-pill badge-green">Benar</span>
            <?php else: ?>
              <span class="badge-pill badge-red">Salah</span> · Benar: <strong><?php echo e($letters[$a['correctIndex']] ?? ''); ?>. <?php echo e($a['options'][$a['correctIndex']] ?? ''); ?></strong>
            <?php endif; ?>
          </p>
          <ol class="review-item-steps">
            <?php $__currentLoopData = $a['steps'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><?php echo e($st); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ol>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  requestAnimationFrame(() => {
    document.getElementById('result-gauge-fill').style.strokeDashoffset = '<?php echo e(round($offset, 2)); ?>';
  });

  document.getElementById('btn-toggle-review').addEventListener('click', () => {
    const hidden = document.getElementById('result-review-list').classList.toggle('hidden');
    document.getElementById('btn-toggle-review').textContent = hidden ? 'Tampilkan Detail' : 'Sembunyikan Detail';
  });

  <?php if($score->passed): ?>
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
  <?php else: ?>
    window.LiterNumSound.fail();
  <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ANTIGRAFI\luaran_new\jelajah-liternum\resources\views/game/result.blade.php ENDPATH**/ ?>