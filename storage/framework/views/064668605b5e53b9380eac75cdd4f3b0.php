<?php $__env->startSection('title', 'Promotions & Hero Banners'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Promotions & Marketing Banners</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.coupons.index')); ?>" class="text-muted">Coupons</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Promotions</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Home Carousel & Storefront Campaigns</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Banner Preview</th>
            <th>Title & Headline</th>
            <th>Linked URL</th>
            <th>Display Order</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td>
                <?php if(!empty($promo->image)): ?>
                  <img src="<?php echo e($promo->image); ?>" alt="" class="rounded" style="width: 90px; height: 48px; object-fit: cover;">
                <?php else: ?>
                  <div class="rounded bg-secondary d-flex align-items-center justify-content-center" style="width: 90px; height: 48px;">
                    <i class="mdi mdi-image-outline text-muted fs-4"></i>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <span class="text-white font-weight-bold"><?php echo e($promo->title ?? 'Seasonal Promo'); ?></span>
                <br><small class="text-muted"><?php echo e($promo->subtitle ?? 'Featured offer'); ?></small>
              </td>
              <td class="text-muted"><?php echo e($promo->link ?? '/'); ?></td>
              <td class="text-white font-weight-bold"><?php echo e($promo->order ?? 1); ?></td>
              <td><span class="badge bg-success">Active</span></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No promotional banners configured.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\coupons\promotions.blade.php ENDPATH**/ ?>