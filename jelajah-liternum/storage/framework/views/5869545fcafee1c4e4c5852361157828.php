<?php $__env->startSection('title', 'Menu Utama — Jelajah LiterNum'); ?>

<?php $__env->startSection('content'); ?>
<div class="container menu-container">
  <div class="hero-banner">
    <div class="hero-banner-top">
      <div>
        <h2>Halo, <?php echo e($teacher->name); ?>!</h2>
        <p class="hero-sub">
          <span><?php echo e($passedLevels); ?> dari <?php echo e($totalLevels); ?> level sudah ditaklukkan</span>
          <span class="hero-dot">·</span>
          <span><?php echo e($teacher->school); ?></span>
        </p>
      </div>
      <div class="hero-points-badge">
        <span class="hp-label">Total Poin</span>
        <strong><?php echo e($totalPoints); ?></strong>
      </div>
    </div>

    <div class="hero-progress-track">
      <div class="hero-progress-fill" style="width: <?php echo e($progressPct); ?>%"></div>
    </div>

    <div class="hero-mode-row">
      <span class="hero-mode-label">Jumlah soal per level:</span>
      <form action="<?php echo e(route('menu.mode')); ?>" method="POST" class="mode-toggle">
        <?php echo csrf_field(); ?>
        <button type="submit" name="questions_per_level" value="3" class="mode-btn <?php echo e($qpl === 3 ? 'active' : ''); ?>">3 Soal (Cepat)</button>
        <button type="submit" name="questions_per_level" value="5" class="mode-btn <?php echo e($qpl === 5 ? 'active' : ''); ?>">5 Soal (Lengkap)</button>
      </form>
      <span class="hero-mode-hint">Syarat lulus: min. <?php echo e($minCorrect); ?>/<?php echo e($qpl); ?> benar (≥70%)</span>
    </div>
  </div>

  <div class="games-grid">
    <?php $__currentLoopData = $gameCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <article class="game-card">
        <div class="game-card-head <?php echo e($card['head_class']); ?>">
          <div class="game-icon-box" aria-hidden="true"><?php echo e($card['emoji']); ?></div>
          <div>
            <h3><?php echo e($card['game_name']); ?></h3>
            <span><?php echo e($card['name']); ?></span>
          </div>
        </div>
        <div class="game-card-body">
          <?php $__currentLoopData = $card['levels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($lvl['unlocked']): ?>
              <?php
                $cls = 'level-row-btn';
                $label = $lvl['name'] . ' · Mainkan';
                if ($lvl['passed']) {
                    $cls .= ' is-passed';
                    $label = $lvl['name'] . ' · ' . $lvl['best'] . '% ✓';
                } elseif ($lvl['best'] !== null) {
                    $cls .= ' is-failed';
                    $label = $lvl['name'] . ' · ' . $lvl['best'] . '%';
                }
              ?>
              <a href="<?php echo e(route('game.play', ['subject' => $card['id'], 'level' => $lvl['id']])); ?>" class="<?php echo e($cls); ?>" style="text-decoration:none;display:block">
                <?php echo e($label); ?>

              </a>
            <?php else: ?>
              <button type="button" class="level-row-btn" disabled><?php echo e($lvl['name']); ?> · Terkunci</button>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ANTIGRAFI\luaran_new\jelajah-liternum\resources\views/menu/index.blade.php ENDPATH**/ ?>