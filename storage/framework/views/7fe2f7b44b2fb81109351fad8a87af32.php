<?php $__env->startSection('title', 'Discount Coupons & Vouchers'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Coupons & Discount Codes</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Coupons</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?php echo e(route('admin.promotions.index')); ?>" class="btn btn-outline-info">
      <i class="mdi mdi-image-multiple me-1"></i> Promotional Banners
    </a>
    <a href="<?php echo e(route('admin.coupons.create')); ?>" class="btn btn-success btn-icon-text">
      <i class="mdi mdi-plus-circle-outline btn-icon-prepend"></i> Create New Coupon
    </a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Active Promotional Codes</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Coupon Code</th>
            <th>Type</th>
            <th>Benefit Value</th>
            <th>Total Redemptions</th>
            <th>Expiration Date</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coupon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
              $isExpired = false;
              if (isset($coupon->expires_at)) {
                $isExpired = \Carbon\Carbon::parse($coupon->expires_at)->isPast();
              }
            ?>
            <tr>
              <td>
                <span class="badge bg-dark border border-secondary text-info font-weight-bold fs-6">
                  <?php echo e($coupon->code); ?>

                </span>
              </td>
              <td><?php echo e(ucfirst($coupon->discount_type ?? 'percentage')); ?></td>
              <td class="text-success font-weight-bold">
                <?php if(($coupon->discount_type ?? '') === 'percentage'): ?>
                  <?php echo e($coupon->discount_value); ?>% OFF
                <?php else: ?>
                  $<?php echo e(number_format($coupon->discount_value ?? 0, 2)); ?> OFF
                <?php endif; ?>
              </td>
              <td class="text-white"><?php echo e($coupon->orders_count ?? 0); ?> orders</td>
              <td class="text-muted">
                <?php echo e(is_string($coupon->expires_at) ? $coupon->expires_at : $coupon->expires_at?->format('M d, Y')); ?>

              </td>
              <td>
                <?php if($isExpired): ?>
                  <span class="badge bg-danger">Expired</span>
                <?php else: ?>
                  <span class="badge bg-success">Active</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <a href="<?php echo e(route('admin.coupons.show', $coupon->id)); ?>" class="btn btn-sm btn-outline-info me-1">
                  <i class="mdi mdi-eye"></i> Details
                </a>
                <form action="<?php echo e(route('admin.coupons.destroy', $coupon->id)); ?>" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this coupon?');">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="mdi mdi-delete-outline"></i>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No coupons created yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/coupons/index.blade.php ENDPATH**/ ?>