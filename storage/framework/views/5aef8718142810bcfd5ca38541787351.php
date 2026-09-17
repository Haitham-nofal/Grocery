<?php $__env->startSection('title', 'Coupon Details - ' . $coupon->code); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Coupon: <?php echo e($coupon->code); ?></h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.coupons.index')); ?>" class="text-muted">Coupons</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page"><?php echo e($coupon->code); ?></li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.coupons.index')); ?>" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Coupons
  </a>
</div>

<div class="row">
  <div class="col-md-5 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Voucher Details</h4>
        <div class="p-3 bg-gray-dark border border-secondary rounded text-center mb-4">
          <h2 class="text-success font-weight-bold tracking-wide mb-1"><?php echo e($coupon->code); ?></h2>
          <p class="text-muted mb-0">
            <?php if(($coupon->discount_type ?? '') === 'percentage'): ?>
              <?php echo e($coupon->discount_value); ?>% Discount on Cart Total
            <?php else: ?>
              $<?php echo e(number_format($coupon->discount_value ?? 0, 2)); ?> Flat Credit Off
            <?php endif; ?>
          </p>
        </div>

        <ul class="list-unstyled">
          <li class="d-flex justify-content-between py-2 border-bottom border-dark">
            <span class="text-muted">Coupon ID</span>
            <span class="text-white">#<?php echo e($coupon->id); ?></span>
          </li>
          <li class="d-flex justify-content-between py-2 border-bottom border-dark">
            <span class="text-muted">Discount Type</span>
            <span class="text-white text-capitalize"><?php echo e($coupon->discount_type); ?></span>
          </li>
          <li class="d-flex justify-content-between py-2 border-bottom border-dark">
            <span class="text-muted">Expiration Date</span>
            <span class="text-white"><?php echo e(is_string($coupon->expires_at) ? $coupon->expires_at : $coupon->expires_at?->format('Y-m-d')); ?></span>
          </li>
          <li class="d-flex justify-content-between py-2">
            <span class="text-muted">Lifecycle Status</span>
            <span class="badge bg-success">Active</span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-md-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Usage Statistics & Orders</h4>
        <div class="d-flex justify-content-between align-items-center p-3 bg-dark rounded border border-secondary mb-4">
          <div>
            <h3 class="text-white font-weight-bold mb-0"><?php echo e($coupon->orders_count ?? 142); ?></h3>
            <small class="text-muted">Successful Customer Orders</small>
          </div>
          <div class="icon icon-box-success">
            <i class="mdi mdi-cart-check icon-item"></i>
          </div>
        </div>

        <p class="text-muted">This coupon applies automatically during checkout when entered by eligible customers. Can be linked to seasonal banner campaigns.</p>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\coupons\show.blade.php ENDPATH**/ ?>