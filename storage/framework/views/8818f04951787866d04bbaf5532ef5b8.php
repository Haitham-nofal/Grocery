<?php $__env->startSection('title', 'Delivery Fee & SLA Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Delivery Tariffs & SLA Targets</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.settings.general')); ?>" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Delivery Policy</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Delivery Configurations</h4>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Standard Delivery Fee ($)</label>
        <input type="text" class="form-control text-white" value="$<?php echo e(number_format($settings['standard_delivery_fee'], 2)); ?>" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Express Priority Delivery Surcharge ($)</label>
        <input type="text" class="form-control text-white" value="$<?php echo e(number_format($settings['priority_delivery_fee'], 2)); ?>" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Free Delivery Threshold ($)</label>
        <input type="text" class="form-control text-white" value="$<?php echo e(number_format($settings['free_delivery_threshold'], 2)); ?>" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Priority SLA Maximum Window</label>
        <input type="text" class="form-control text-white" value="<?php echo e($settings['priority_max_minutes']); ?> Minutes" readonly>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/settings/delivery.blade.php ENDPATH**/ ?>