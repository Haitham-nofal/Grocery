<?php $__env->startSection('title', 'Store Branches & Operations'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Store Branches & Fulfillment Hubs</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.settings.general')); ?>" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Store Operations</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card mb-4">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Operating Branches</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Branch Hub</th>
            <th>Location Address</th>
            <th>Pickup Allowed</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $settings['branches']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="text-white font-weight-bold"><?php echo e($branch['name']); ?></td>
              <td class="text-light"><?php echo e($branch['address']); ?></td>
              <td>
                <?php if($branch['pickup_enabled']): ?>
                  <span class="badge bg-success">Yes, Pickup Ready</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Delivery Only</span>
                <?php endif; ?>
              </td>
              <td><span class="badge bg-success">Active</span></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Operational Thresholds</h4>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Operating Working Hours</label>
        <input type="text" class="form-control text-white" value="<?php echo e($settings['operating_hours']); ?>" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Minimum Order Checkout Amount ($)</label>
        <input type="text" class="form-control text-white" value="$<?php echo e(number_format($settings['minimum_order_amount'], 2)); ?>" readonly>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/settings/store.blade.php ENDPATH**/ ?>