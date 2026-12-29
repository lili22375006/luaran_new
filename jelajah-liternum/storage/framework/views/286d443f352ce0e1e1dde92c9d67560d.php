<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
  <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — Jelajah LiterNum</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>" />
</head>
<body>
  <div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar(false)"></div>

  <div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
      <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-brand">
        <img src="<?php echo e(asset('images/logo-umk.png')); ?>" alt="Logo UMK" />
        <div>
          <strong>Jelajah LiterNum</strong>
          <small>Panel Administrator</small>
        </div>
      </a>

      <nav class="sidebar-nav" aria-label="Menu Admin">
        <div class="nav-section-label">Ringkasan</div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          Dashboard
        </a>

        <div class="nav-section-label">Data Master</div>
        <a href="<?php echo e(route('admin.teachers.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.teachers.*') ? 'active' : ''); ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Data Guru
        </a>
        <a href="<?php echo e(route('admin.questions.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.questions.*') ? 'active' : ''); ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
          Bank Soal
        </a>
        <a href="<?php echo e(route('admin.materials.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.materials.*') ? 'active' : ''); ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          Kelola Materi
        </a>

        <div class="nav-section-label">Evaluasi &amp; Laporan</div>
        <a href="<?php echo e(route('admin.scores.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.scores.*') ? 'active' : ''); ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
          Rekap Skor
        </a>
        <a href="<?php echo e(route('admin.missions.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.missions.*') ? 'active' : ''); ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
          Monitoring Misi
        </a>

        <div class="nav-section-label">Sistem</div>
        <a href="<?php echo e(route('admin.settings.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          Pengaturan
        </a>
        <a href="<?php echo e(route('login')); ?>" target="_blank" class="sidebar-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          Lihat Web Guru
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="admin-user-card">
          <strong><?php echo e($activeAdmin->name ?? auth()->user()?->name); ?></strong>
          <span><?php echo e($activeAdmin->email ?? auth()->user()?->email); ?></span>
        </div>
        <form action="<?php echo e(route('admin.logout')); ?>" method="POST" onsubmit="return confirm('Keluar dari Panel Admin?');">
          <?php echo csrf_field(); ?>
          <button type="submit" class="btn btn-danger-ghost btn-sm btn-block" style="border:1px solid var(--border)">Keluar Admin</button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="topbar-left">
          <button type="button" class="mobile-menu-btn" onclick="toggleSidebar(true)" aria-label="Buka menu">☰</button>
          <div>
            <h1><?php echo $__env->yieldContent('heading', 'Dashboard Admin'); ?></h1>
            <div class="breadcrumb"><?php echo $__env->yieldContent('subheading', 'Panel pengelolaan Jelajah LiterNum'); ?></div>
          </div>
        </div>
        <div class="topbar-actions">
          <?php echo $__env->yieldContent('actions'); ?>
        </div>
      </header>

      <main class="admin-content">
        <?php if($errors->any()): ?>
          <div class="alert alert-error">
            <strong>Periksa kembali input Anda:</strong>
            <ul>
              <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($err); ?></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
      </main>
    </div>
  </div>

  <?php if(session('toast')): ?>
    <div id="toast-container" class="toast-container">
      <div class="toast toast-<?php echo e(session('toast.type', 'info')); ?>" id="flash-toast"><?php echo e(session('toast.message')); ?></div>
    </div>
  <?php endif; ?>

  <script>
    function toggleSidebar(open) {
      document.getElementById('admin-sidebar').classList.toggle('open', open);
      document.getElementById('sidebar-overlay').classList.toggle('open', open);
    }
    const ft = document.getElementById('flash-toast');
    if (ft) {
      setTimeout(() => {
        ft.style.opacity = '0';
        ft.style.transition = 'opacity 220ms ease';
        setTimeout(() => ft.remove(), 240);
      }, 3200);
    }
  </script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\ANTIGRAFI\luaran_new\jelajah-liternum\resources\views/layouts/admin.blade.php ENDPATH**/ ?>