<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
  <title><?php echo $__env->yieldContent('title', 'Jelajah LiterNum'); ?> — SMA Muhammadiyah Sultra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo e(asset('css/liternum.css')); ?>" />
</head>
<body>
  <canvas id="confetti-canvas" aria-hidden="true"></canvas>

  <?php if(session('toast')): ?>
    <div id="toast-container" class="toast-container" aria-live="polite">
      <div class="toast toast-<?php echo e(session('toast.type', 'info')); ?>" id="flash-toast"><?php echo e(session('toast.message')); ?></div>
    </div>
  <?php else: ?>
    <div id="toast-container" class="toast-container" aria-live="polite"></div>
  <?php endif; ?>

  <?php if(!($hideNav ?? false)): ?>
    <header class="app-header">
      <nav class="pill-nav" aria-label="Navigasi utama">
        <a href="<?php echo e(route('menu')); ?>" class="nav-pill <?php echo e(request()->routeIs('menu', 'game.play', 'game.result') ? 'active' : ''); ?>" style="text-decoration:none">Menu</a>
        <a href="<?php echo e(route('materi.index')); ?>" class="nav-pill <?php echo e(request()->routeIs('materi.*') ? 'active' : ''); ?>" style="text-decoration:none">Materi</a>
        <a href="<?php echo e(route('skor.index')); ?>" class="nav-pill <?php echo e(request()->routeIs('skor.*') ? 'active' : ''); ?>" style="text-decoration:none">Skor</a>
        <a href="<?php echo e(route('bank-soal.index')); ?>" class="nav-pill <?php echo e(request()->routeIs('bank-soal.*') ? 'active' : ''); ?>" style="text-decoration:none">Bank soal</a>
        <a href="<?php echo e(route('misi.index')); ?>" class="nav-pill <?php echo e(request()->routeIs('misi.*', 'game.mixed') ? 'active' : ''); ?>" style="text-decoration:none">Misi gabungan</a>
        <a href="<?php echo e(route('panduan')); ?>" class="nav-pill <?php echo e(request()->routeIs('panduan') ? 'active' : ''); ?>" style="text-decoration:none">Panduan</a>
        <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline" onsubmit="return confirm('Keluar dari Jelajah LiterNum? Skor tersimpan aman di database.');">
          <?php echo csrf_field(); ?>
          <button type="submit" class="nav-pill nav-pill-exit">Keluar</button>
        </form>
        <button type="button" class="nav-pill nav-pill-icon" id="sound-toggle-btn" title="Aktifkan / Matikan Suara" aria-label="Toggle suara">
          <svg id="sound-icon-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
            <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
            <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
          </svg>
          <svg id="sound-icon-off" class="hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
            <line x1="23" y1="9" x2="17" y2="15"></line>
            <line x1="17" y1="9" x2="23" y2="15"></line>
          </svg>
        </button>
      </nav>
    </header>
  <?php endif; ?>

  <main class="main-shell">
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <script src="<?php echo e(asset('js/sound.js')); ?>"></script>
  <script>
    window.showToast = function (msg, type) {
      const container = document.getElementById('toast-container');
      const el = document.createElement('div');
      el.className = 'toast' + (type ? ' toast-' + type : '');
      el.textContent = msg;
      container.appendChild(el);
      setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(6px)';
        el.style.transition = 'all 180ms ease';
        setTimeout(() => el.remove(), 200);
      }, 2800);
    };

    const flash = document.getElementById('flash-toast');
    if (flash) {
      setTimeout(() => {
        flash.style.opacity = '0';
        flash.style.transition = 'opacity 220ms ease';
        setTimeout(() => flash.remove(), 240);
      }, 3000);
    }

    const soundBtn = document.getElementById('sound-toggle-btn');
    if (soundBtn) {
      const syncIcons = () => {
        const on = window.LiterNumSound.isEnabled();
        document.getElementById('sound-icon-on').classList.toggle('hidden', !on);
        document.getElementById('sound-icon-off').classList.toggle('hidden', on);
      };
      syncIcons();
      soundBtn.addEventListener('click', () => {
        const next = !window.LiterNumSound.isEnabled();
        window.LiterNumSound.setEnabled(next);
        syncIcons();
        if (next) window.LiterNumSound.click();
        window.showToast(next ? 'Suara diaktifkan.' : 'Suara dimatikan.');
      });
    }
  </script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\ANTIGRAFI\luaran_new\jelajah-liternum\resources\views/layouts/app.blade.php ENDPATH**/ ?>