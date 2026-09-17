<?php $__env->startSection('title', 'General Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">General Platform Settings</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Settings</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-8 mx-auto">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">Store Identity & Localization</h4>
        <form action="<?php echo e(route('admin.settings.store.update')); ?>" method="POST">
          <?php echo csrf_field(); ?>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Store Name</label>
                <input type="text" name="store_name" class="form-control text-white" value="<?php echo e($settings['store_name']); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Tagline</label>
                <input type="text" name="store_tagline" class="form-control text-white" value="<?php echo e($settings['store_tagline']); ?>">
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Support Email</label>
                <input type="email" name="store_email" class="form-control text-white" value="<?php echo e($settings['store_email']); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Hotline Phone</label>
                <input type="text" name="store_phone" class="form-control text-white" value="<?php echo e($settings['store_phone']); ?>">
              </div>
            </div>
          </div>

          <div class="form-group mb-3">
            <label class="form-label text-light">Store Physical Headquarters Address</label>
            <textarea name="store_address" class="form-control text-white" rows="2"><?php echo e($settings['store_address']); ?></textarea>
          </div>

          <div class="row mb-4">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Primary Currency</label>
                <input type="text" class="form-control text-white" value="<?php echo e($settings['currency']); ?>" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Timezone</label>
                <input type="text" class="form-control text-white" value="<?php echo e($settings['timezone']); ?>" readonly>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-success px-4">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/settings/general.blade.php ENDPATH**/ ?>