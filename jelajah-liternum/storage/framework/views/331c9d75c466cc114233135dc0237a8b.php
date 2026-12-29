<?php $__env->startSection('title', 'Data Guru'); ?>
<?php $__env->startSection('heading', 'Data Guru'); ?>
<?php $__env->startSection('subheading', 'Kelola profil guru SMA Muhammadiyah peserta Jelajah LiterNum'); ?>

<?php $__env->startSection('actions'); ?>
  <button type="button" class="btn btn-primary btn-sm" onclick="openTeacherModal()">+ Tambah Guru</button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<form action="<?php echo e(route('admin.teachers.index')); ?>" method="GET" class="filter-bar">
  <div class="filter-field" style="flex:2">
    <label for="f-q">Cari Guru / Sekolah</label>
    <input type="search" id="f-q" name="q" value="<?php echo e($search); ?>" class="form-control form-control-sm" placeholder="Ketik nama guru atau sekolah..." />
  </div>
  <div class="filter-field">
    <label for="f-school">Filter Sekolah</label>
    <select id="f-school" name="school" class="form-control form-control-sm" onchange="this.form.submit()">
      <option value="all">Semua Sekolah</option>
      <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($sc); ?>" <?php echo e($schoolFilter === $sc ? 'selected' : ''); ?>><?php echo e($sc); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
  </div>
  <button type="submit" class="btn btn-outline btn-sm">Terapkan</button>
  <?php if($search !== '' || $schoolFilter !== 'all'): ?>
    <a href="<?php echo e(route('admin.teachers.index')); ?>" class="btn btn-danger-ghost btn-sm">Reset</a>
  <?php endif; ?>
</form>

<section class="card" style="padding:0;overflow:hidden">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Nama Guru</th>
          <th>Asal Sekolah</th>
          <th>Sesi</th>
          <th>Level</th>
          <th>Rata-rata</th>
          <th>Total Poin</th>
          <th>Materi</th>
          <th>Login Terakhir</th>
          <th style="width:200px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><strong><?php echo e($t->name); ?></strong></td>
            <td style="color:var(--text-muted)"><?php echo e($t->school); ?></td>
            <td><?php echo e($t->sessions_count); ?></td>
            <td><span class="badge <?php echo e($t->levels_passed >= 9 ? 'badge-green' : 'badge-blue'); ?>"><?php echo e($t->levels_passed); ?> / 9</span></td>
            <td><strong><?php echo e($t->avg_score); ?>%</strong></td>
            <td><strong style="color:#fde68a"><?php echo e($t->total_points_calc); ?></strong></td>
            <td><?php echo e($t->read_count); ?></td>
            <td style="color:var(--text-soft);font-size:0.8rem"><?php echo e($t->last_login_at?->format('d M Y, H:i') ?? '—'); ?></td>
            <td>
              <div class="table-actions">
                <a href="<?php echo e(route('admin.teachers.show', $t)); ?>" class="btn btn-outline btn-sm">Detail</a>
                <form action="<?php echo e(route('admin.teachers.destroy', $t)); ?>" method="POST" onsubmit="return confirm('Hapus guru <?php echo e(addslashes($t->name)); ?> beserta seluruh riwayat skornya?');">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" class="btn btn-danger-ghost btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="9" class="empty-cell">Belum ada data guru yang sesuai filter.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- Modal Tambah Guru -->
<div id="teacher-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-header">
      <h3>Tambah Data Guru</h3>
      <button type="button" class="icon-btn" onclick="document.getElementById('teacher-modal').classList.add('hidden')">✕</button>
    </div>
    <form action="<?php echo e(route('admin.teachers.store')); ?>" method="POST" class="modal-body">
      <?php echo csrf_field(); ?>
      <div class="form-group">
        <label for="t-name">Nama Guru</label>
        <input type="text" id="t-name" name="name" class="form-control" required maxlength="100" placeholder="Contoh: Budi Santoso, S.Pd." />
      </div>
      <div class="form-group">
        <label for="t-school">Asal Sekolah</label>
        <input type="text" id="t-school" name="school" class="form-control" required maxlength="140" placeholder="SMA Muhammadiyah Kendari" />
      </div>
      <div class="form-group">
        <label for="t-bonus">Bonus Poin Awal (opsional)</label>
        <input type="number" id="t-bonus" name="bonus_points" class="form-control" value="0" min="0" />
      </div>
      <div class="modal-footer" style="margin:0 -20px -18px">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('teacher-modal').classList.add('hidden')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Guru</button>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  function openTeacherModal() {
    document.getElementById('teacher-modal').classList.remove('hidden');
  }
  document.getElementById('teacher-modal').addEventListener('click', (e) => {
    if (e.target.id === 'teacher-modal') e.target.classList.add('hidden');
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ANTIGRAFI\luaran_new\jelajah-liternum\resources\views/admin/teachers/index.blade.php ENDPATH**/ ?>