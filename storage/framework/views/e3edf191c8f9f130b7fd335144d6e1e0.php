<?php $__env->startSection('title', 'Pricing & Promotional Offers'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Pricing & Promotional Discounts</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.catalog.products.index')); ?>" class="text-muted">Catalog</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Pricing & Offers</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-2">Active SKUs Price & Discount Matrix</h4>
    <p class="text-muted mb-4">Manage baseline prices, sale offers, and instant margin calculations across the grocery catalogue.</p>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Product</th>
            <th>Regular Price</th>
            <th>Discount / Sale Price</th>
            <th>Savings</th>
            <th>Update Pricing</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
              $regular = (float) ($prod->price ?? 0);
              $discount = (float) ($prod->discount_price ?? 0);
              $hasDiscount = $discount > 0 && $discount < $regular;
              $savingPct = $hasDiscount ? round((($regular - $discount) / $regular) * 100) : 0;
            ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <?php if(!empty($prod->image)): ?>
                    <img src="<?php echo e($prod->image); ?>" alt="" class="rounded me-2" style="width: 36px; height: 36px; object-fit: cover;">
                  <?php endif; ?>
                  <div>
                    <span class="text-white font-weight-bold"><?php echo e($prod->name); ?></span>
                    <br><small class="text-muted">SKU: <?php echo e($prod->id); ?></small>
                  </div>
                </div>
              </td>
              <td>$<?php echo e(number_format($regular, 2)); ?></td>
              <td>
                <?php if($hasDiscount): ?>
                  <span class="text-success font-weight-bold">$<?php echo e(number_format($discount, 2)); ?></span>
                <?php else: ?>
                  <span class="text-muted">Standard</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if($hasDiscount): ?>
                  <span class="badge bg-success">-<?php echo e($savingPct); ?>% OFF</span>
                <?php else: ?>
                  <span class="text-muted">No discount</span>
                <?php endif; ?>
              </td>
              <td>
                <form action="<?php echo e(route('admin.catalog.pricing.update',$prod->id)); ?>" method="POST" class="d-flex align-items-center gap-2">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="product_id" value="<?php echo e($prod->id); ?>">
                  <div class="input-group input-group-sm" style="width: 120px;">
                    <span class="input-group-text bg-dark border-secondary text-muted">$</span>
                    <input type="number" step="0.01" name="price" value="<?php echo e($regular); ?>" class="form-control text-white" placeholder="Base" required>
                  </div>
                  <div class="input-group input-group-sm" style="width: 120px;">
                    <span class="input-group-text bg-dark border-secondary text-muted">$</span>
                    <input type="number" step="0.01" name="discount_price" value="<?php echo e($hasDiscount ? $discount : ''); ?>" class="form-control text-white" placeholder="Offer">
                  </div>
                  <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                </form>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No products found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\catalog\pricing\index.blade.php ENDPATH**/ ?>