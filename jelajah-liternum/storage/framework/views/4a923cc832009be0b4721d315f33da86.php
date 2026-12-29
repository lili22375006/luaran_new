<?php $__env->startSection('title', 'Login Guru — Jelajah LiterNum'); ?>

<?php ($hideNav = true); ?>

<?php $__env->startSection('content'); ?>
<div class="login-wrap">
  <div class="login-brand-row">
    <div class="umk-crest" aria-hidden="true">
      <svg viewBox="0 0 64 64" fill="none">
        <circle cx="32" cy="32" r="29" fill="#124e2b" stroke="#facc15" stroke-width="2.5"/>
        <circle cx="32" cy="32" r="22" stroke="#facc15" stroke-width="1" stroke-dasharray="2 2"/>
        <g stroke="#fde047" stroke-width="2" stroke-linecap="round">
          <line x1="32" y1="11" x2="32" y2="17"/>
          <line x1="32" y1="47" x2="32" y2="53"/>
          <line x1="11" y1="32" x2="17" y2="32"/>
          <line x1="47" y1="32" x2="53" y2="32"/>
          <line x1="17.2" y1="17.2" x2="21.4" y2="21.4"/>
          <line x1="42.6" y1="42.6" x2="46.8" y2="46.8"/>
          <line x1="46.8" y1="17.2" x2="42.6" y2="21.4"/>
          <line x1="21.4" y1="42.6" x2="17.2" y2="46.8"/>
        </g>
        <circle cx="32" cy="32" r="10.5" fill="#facc15"/>
        <path d="M26 30.5c0-1.1.9-2 2-2h8c1.1 0 2 .9 2 2v5.5h-12v-5.5z" fill="#124e2b"/>
        <path d="M32 28.5v7.5" stroke="#fde047" stroke-width="1.2"/>
      </svg>
    </div>
    <div>
      <h1 class="login-brand-title">Jelajah LiterNum</h1>
      <div class="login-inst-label">Pendidikan Teknologi Informasi · FKIP Universitas Muhammadiyah Kendari</div>
    </div>
  </div>

  <div class="login-card">
    <div class="login-top-accent" aria-hidden="true"></div>
    <p class="login-subtitle">Literasi dan numerasi untuk guru SMA Muhammadiyah se-Sulawesi Tenggara.</p>

    <form action="<?php echo e(route('login.submit')); ?>" method="POST" novalidate>
      <?php echo csrf_field(); ?>
      <div class="form-group">
        <label for="input-teacher-name">Nama guru</label>
        <input
          type="text"
          id="input-teacher-name"
          name="name"
          value="<?php echo e(old('name')); ?>"
          class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
          autocomplete="name"
          maxlength="100"
          required
        />
        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
          <span class="field-error"><?php echo e($message); ?></span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <div class="form-group">
        <label for="input-teacher-school">Asal sekolah</label>
        <input
          type="text"
          id="input-teacher-school"
          name="school"
          value="<?php echo e(old('school')); ?>"
          class="form-control <?php $__errorArgs = ['school'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
          placeholder="SMA Muhammadiyah ..."
          autocomplete="organization"
          maxlength="140"
          required
        />
        <?php $__errorArgs = ['school'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
          <span class="field-error"><?php echo e($message); ?></span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <button type="submit" class="btn-masuk">Masuk</button>
    </form>

    <?php if($recentTeachers->isNotEmpty()): ?>
      <div class="recent-profiles">
        <div class="recent-label">Riwayat guru di database:</div>
        <div class="recent-list">
          <?php $__currentLoopData = $recentTeachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button
              type="button"
              class="recent-chip"
              onclick="document.getElementById('input-teacher-name').value='<?php echo e(addslashes($rt->name)); ?>';document.getElementById('input-teacher-school').value='<?php echo e(addslashes($rt->school)); ?>';"
            >
              <?php echo e($rt->name); ?> · <?php echo e($rt->school); ?>

            </button>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ANTIGRAFI\luaran new\jelajah-liternum\resources\views/auth/login.blade.php ENDPATH**/ ?>