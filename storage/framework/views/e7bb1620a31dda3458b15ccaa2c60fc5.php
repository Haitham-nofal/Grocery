<?php $__env->startSection('title', 'Security & Access Policies'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Platform Security & Protection Policies</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.settings.general')); ?>" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Security</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Authentication & Session Rules</h4>
    <form action="<?php echo e(route('admin.settings.security.update')); ?>" method="POST">
      <?php echo csrf_field(); ?>

      <div class="row mb-3">
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label text-light">Minimum Password Length</label>
            <input type="number" name="min_password_length" class="form-control text-white" value="<?php echo e($settings['min_password_length']); ?>">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label text-light">Inactivity Session Timeout (Minutes)</label>
            <input type="number" name="session_timeout_minutes" class="form-control text-white" value="<?php echo e($settings['session_timeout_minutes']); ?>">
          </div>
        </div>
      </div>

      <div class="row mb-4">
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label text-light">Max Failed Attempts Before Lockout</label>
            <input type="number" name="max_login_attempts" class="form-control text-white" value="<?php echo e($settings['max_login_attempts']); ?>">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label text-light">Lockout Duration (Minutes)</label>
            <input type="number" name="lockout_minutes" class="form-control text-white" value="<?php echo e($settings['lockout_minutes']); ?>">
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success px-4">Update Security Policies</button>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/settings/security.blade.php ENDPATH**/ ?>