<?php $__env->startSection('title', 'General & Delivery Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">General & Delivery Settings</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Settings</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-10 mx-auto">
    <?php if(session('success')): ?>
      <div class="alert alert-success mb-4">
        <?php echo e(session('success')); ?>

      </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.settings.general.update')); ?>" method="POST">
      <?php echo csrf_field(); ?>

      <!-- 1. Store Identity & Localization -->
      <div class="card mb-4">
        <div class="card-body">
          <h4 class="card-title text-white mb-4">Store Identity & Localization</h4>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Store Name</label>
                <input type="text" name="store_name" class="form-control text-white" value="<?php echo e(old('store_name', $settings['store_name'] ?? '')); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Tagline</label>
                <input type="text" name="store_tagline" class="form-control text-white" value="<?php echo e(old('store_tagline', $settings['store_tagline'] ?? '')); ?>">
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Support Email</label>
                <input type="email" name="store_email" class="form-control text-white" value="<?php echo e(old('store_email', $settings['store_email'] ?? '')); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Hotline Phone</label>
                <input type="text" name="store_phone" class="form-control text-white" value="<?php echo e(old('store_phone', $settings['store_phone'] ?? '')); ?>">
              </div>
            </div>
          </div>

          <div class="form-group mb-3">
            <label class="form-label text-light">Store Physical Address</label>
            <textarea name="store_address" class="form-control text-white" rows="2"><?php echo e(old('store_address', $settings['store_address'] ?? '')); ?></textarea>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Primary Currency</label>
                <input type="text" name="currency" class="form-control text-white" value="<?php echo e(old('currency', $settings['currency'] ?? 'EGP')); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Timezone</label>
                <input type="text" name="timezone" class="form-control text-white" value="<?php echo e(old('timezone', $settings['timezone'] ?? 'Africa/Cairo')); ?>">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. Operational Thresholds -->
      <div class="card mb-4">
        <div class="card-body">
          <h4 class="card-title text-white mb-4">Operational Thresholds</h4>

          <div class="form-group mb-0">
            <label class="form-label text-light">Operating Working Hours</label>
            <input type="text" name="operating_hours" class="form-control text-white" value="<?php echo e(old('operating_hours', $settings['operating_hours'] ?? '')); ?>">
          </div>
        </div>
      </div>

      <!-- 3. Delivery Tariffs & SLA Targets -->
      <div class="card mb-4">
        <div class="card-body">
          <h4 class="card-title text-white mb-4">Delivery Tariffs & SLA Targets</h4>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Standard Delivery Fee</label>
                <input type="number" step="0.01" min="0" name="standard_delivery_fee" class="form-control text-white" value="<?php echo e(old('standard_delivery_fee', $settings['standard_delivery_fee'] ?? '0.00')); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Priority Express Delivery Surcharge</label>
                <input type="number" step="0.01" min="0" name="priority_delivery_fee" class="form-control text-white" value="<?php echo e(old('priority_delivery_fee', $settings['priority_delivery_fee'] ?? '0.00')); ?>">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Free Delivery Threshold</label>
                <input type="number" step="0.01" min="0" name="free_delivery_threshold" class="form-control text-white" value="<?php echo e(old('free_delivery_threshold', $settings['free_delivery_threshold'] ?? '0.00')); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label class="form-label text-light">Priority SLA Window (Minutes)</label>
                <input type="number" min="1" name="priority_max_minutes" class="form-control text-white" value="<?php echo e(old('priority_max_minutes', $settings['priority_max_minutes'] ?? '')); ?>">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end mb-4">
        <button type="submit" class="btn btn-success px-4 py-2 font-weight-bold">Save Settings</button>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\settings\general.blade.php ENDPATH**/ ?>