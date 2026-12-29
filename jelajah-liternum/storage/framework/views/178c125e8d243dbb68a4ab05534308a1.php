<?php $__env->startSection('title', 'Kelola Materi'); ?>
<?php $__env->startSection('heading', 'Kelola Materi'); ?>
<?php $__env->startSection('subheading', 'Atur ringkasan konsep inti, poin kunci, dan contoh penerapan per mapel & level'); ?>

<?php $__env->startSection('actions'); ?>
  <button type="button" class="btn btn-primary btn-sm" onclick="openAddM()">+ Tambah Materi</button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="filter-bar">
  <a href="<?php echo e(route('admin.materials.index', ['subject' => 'all'])); ?>" class="btn btn-sm <?php echo e($subFilter === 'all' ? 'btn-primary' : 'btn-outline'); ?>">Semua Mapel</a>
  <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route('admin.materials.index', ['subject' => $id])); ?>" class="btn btn-sm <?php echo e($subFilter === $id ? 'btn-primary' : 'btn-outline'); ?>"><?php echo e($sub['emoji']); ?> <?php echo e($sub['name']); ?></a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<section class="card" style="padding:0;overflow:hidden">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th style="width:150px">Mapel &amp; Level</th>
          <th>Judul &amp; Ringkasan</th>
          <th style="width:110px">Poin Kunci</th>
          <th style="width:100px">Dibaca</th>
          <th style="width:140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php ($sub = $subjects[$m->subject] ?? reset($subjects)); ?>
          <tr>
            <td>
              <span class="badge badge-blue"><?php echo e($sub['emoji']); ?> <?php echo e($sub['name']); ?></span>
              <div style="margin-top:4px;font-size:0.76rem;color:var(--text-soft)"><?php echo e($levels[$m->level]['name'] ?? $m->level); ?></div>
            </td>
            <td>
              <div style="font-weight:700;color:#fff"><?php echo e($m->title); ?></div>
              <div style="font-size:0.82rem;color:var(--text-muted);margin-top:2px"><?php echo e($m->summary); ?></div>
              <div style="font-size:0.76rem;color:var(--blue-bright);margin-top:4px"><?php echo e($m->example); ?></div>
            </td>
            <td><?php echo e(count($m->points ?? [])); ?> poin</td>
            <td><span class="badge badge-green"><?php echo e($m->readers_count); ?> guru</span></td>
            <td>
              <div class="table-actions">
                <button type="button" class="btn btn-outline btn-sm" onclick='openEditM(<?php echo json_encode($m, 15, 512) ?>, "<?php echo e(route("admin.materials.update", $m)); ?>")'>Edit</button>
                <form action="<?php echo e(route('admin.materials.destroy', $m)); ?>" method="POST" onsubmit="return confirm('Hapus materi <?php echo e(addslashes($m->title)); ?>?');">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" class="btn btn-danger-ghost btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="5" class="empty-cell">Belum ada materi untuk filter ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- Modal Tambah / Edit Materi -->
<div id="m-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 id="m-modal-title">Tambah Materi Baru</h3>
      <button type="button" class="icon-btn" onclick="document.getElementById('m-modal').classList.add('hidden')">✕</button>
    </div>
    <form id="m-form" action="<?php echo e(route('admin.materials.store')); ?>" method="POST" class="modal-body">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="_method" id="m-method" value="POST" />
      <div class="form-row form-row-2">
        <div class="form-group">
          <label for="m-subject">Mata Pelajaran</label>
          <select id="m-subject" name="subject" class="form-control" required>
            <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($id); ?>"><?php echo e($sub['name']); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="form-group">
          <label for="m-level">Level</label>
          <select id="m-level" name="level" class="form-control" required>
            <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($id); ?>"><?php echo e($lvl['name']); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="m-title">Judul Materi</label>
        <input type="text" id="m-title" name="title" class="form-control" required maxlength="140" />
      </div>

      <div class="form-group">
        <label for="m-summary">Ringkasan Singkat</label>
        <textarea id="m-summary" name="summary" class="form-control" rows="2" required></textarea>
      </div>

      <div class="form-group">
        <label for="m-points">Poin Kunci (satu poin per baris)</label>
        <textarea id="m-points" name="points_text" class="form-control" rows="3" required></textarea>
      </div>

      <div class="form-group">
        <label for="m-example">Contoh Penerapan</label>
        <textarea id="m-example" name="example" class="form-control" rows="2" required></textarea>
      </div>

      <div class="modal-footer" style="margin:0 -20px -18px">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('m-modal').classList.add('hidden')">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Materi</button>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  function openAddM() {
    const f = document.getElementById('m-form');
    f.reset();
    f.action = '<?php echo e(route("admin.materials.store")); ?>';
    document.getElementById('m-method').value = 'POST';
    document.getElementById('m-modal-title').textContent = 'Tambah Materi Baru';
    document.getElementById('m-modal').classList.remove('hidden');
  }
  function openEditM(m, url) {
    const f = document.getElementById('m-form');
    f.action = url;
    document.getElementById('m-method').value = 'PUT';
    document.getElementById('m-modal-title').textContent = 'Edit Materi';
    document.getElementById('m-subject').value = m.subject;
    document.getElementById('m-level').value = m.level;
    document.getElementById('m-title').value = m.title;
    document.getElementById('m-summary').value = m.summary;
    document.getElementById('m-points').value = (m.points || []).join('\n');
    document.getElementById('m-example').value = m.example;
    document.getElementById('m-modal').classList.remove('hidden');
  }
  document.getElementById('m-modal').addEventListener('click', (e) => {
    if (e.target.id === 'm-modal') e.target.classList.add('hidden');
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ANTIGRAFI\luaran_new\jelajah-liternum\resources\views/admin/materials/index.blade.php ENDPATH**/ ?>