<?php $__env->startSection('title', 'Materi — Jelajah LiterNum'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
  <div class="page-head">
    <div>
      <h2>Materi Literasi &amp; Numerasi</h2>
      <p>Ringkasan konsep inti SMA untuk Matematika, Bahasa Indonesia, dan Bahasa Inggris.</p>
    </div>
    <div class="chip-counter"><?php echo e(count($readIds)); ?> / <?php echo e($totalMaterials); ?> Dibaca</div>
  </div>

  <div class="filter-tabs">
    <a href="<?php echo e(route('materi.index', ['subject' => 'all'])); ?>" class="tab-btn <?php echo e($filter === 'all' ? 'active' : ''); ?>" style="text-decoration:none">Semua</a>
    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subId => $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route('materi.index', ['subject' => $subId])); ?>" class="tab-btn <?php echo e($filter === $subId ? 'active' : ''); ?>" style="text-decoration:none"><?php echo e($sub['emoji']); ?> <?php echo e($sub['name']); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  <div class="materi-grid">
    <?php $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $sub = $subjects[$m->subject] ?? reset($subjects);
        $isRead = in_array($m->id, $readIds, true);
        $canPlay = $m->level <= ($unlockedMap[$m->subject] ?? 1);
      ?>
      <article class="materi-card <?php echo e($isRead ? 'read' : ''); ?>">
        <div class="materi-card-top">
          <span class="badge-pill" style="background:<?php echo e($sub['bg']); ?>;color:#fff"><?php echo e($sub['emoji']); ?> <?php echo e($sub['name']); ?></span>
          <span class="badge-pill <?php echo e($isRead ? 'badge-green' : 'badge-outline'); ?>"><?php echo e($isRead ? '✓ Dibaca' : ($levels[$m->level]['name'] ?? 'Level '.$m->level)); ?></span>
        </div>
        <h4><?php echo e($m->title); ?></h4>
        <p><?php echo e($m->summary); ?></p>
        <div class="materi-card-foot">
          <button
            type="button"
            class="btn btn-outline btn-sm"
            onclick='openMateriModal(<?php echo json_encode($m, 15, 512) ?>, <?php echo json_encode($sub, 15, 512) ?>, <?php echo json_encode($levels[$m->level]["name"] ?? "Level ".$m->level, 15, 512) ?>, <?php echo e($isRead ? "true" : "false"); ?>, "<?php echo e(route("materi.toggle", $m)); ?>", <?php echo e($canPlay ? "true" : "false"); ?>, "<?php echo e(route("game.play", ["subject" => $m->subject, "level" => $m->level])); ?>")'
          >Baca</button>
          <?php if($canPlay): ?>
            <a href="<?php echo e(route('game.play', ['subject' => $m->subject, 'level' => $m->level])); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Latihan →</a>
          <?php else: ?>
            <span style="font-size:0.78rem;color:var(--text-soft)">🔒 Terkunci</span>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-outline" id="materi-toggle-btn">Tandai Sudah Dibaca</button>
      </form>
      <a id="materi-practice-link" href="#" class="btn btn-primary" style="text-decoration:none">Latihan Mapel Ini</a>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ANTIGRAFI\luaran_new\jelajah-liternum\resources\views/materi/index.blade.php ENDPATH**/ ?>