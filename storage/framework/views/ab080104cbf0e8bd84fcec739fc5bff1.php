<?php $__env->startSection('title', 'Low Stock & Critical Inventory Alerts'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Low Stock & Critical Alerts</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.catalog.inventory.index')); ?>" class="text-muted">Inventory</a></li>
        <li class="breadcrumb-item active text-danger" aria-current="page">Low Stock Alerts</li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.catalog.inventory.index')); ?>" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Full Inventory
  </a>
</div>

<div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
  <i class="mdi mdi-alert-octagon fs-3 me-3"></i>
  <div>
    <h5 class="alert-heading mb-1">Critical Reorder Notice</h5>
    The following items have dipped below the safety stock threshold (15 units) and risk order fulfillment delays. Immediate warehouse replenishment recommended.
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Product</th>
            <th>Category</th>
            <th>Remaining Qty</th>
            <th>Status</th>
            <th>Immediate Restock</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
              $qty = $prod->quantity ?? $prod->stock ?? 0;
            ?>
            <tr>
              <td class="text-muted">#<?php echo e($prod->id); ?></td>
              <td>
                <div class="d-flex align-items-center">
                  <?php if(!empty(asset($prod->image))): ?>
                    <img src="<?php echo e(asset($prod->image)); ?>" alt="" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                  <?php endif; ?>
                  <span class="text-white font-weight-bold"><?php echo e($prod->name); ?></span>
                </div>
              </td>
              <td><?php echo e($prod->category->name_en ?? $prod->category->name ?? 'General'); ?></td>
              <td>
                <span class="badge bg-danger fs-6"><?php echo e($qty); ?> left</span>
              </td>
              <td>
                <span class="text-danger font-weight-bold">
                  <i class="mdi mdi-fire"></i> Urgent Restock
                </span>
              </td>
              <td>
<form action="<?php echo e(route('admin.catalog.inventory.stock.update', $prod->id)); ?>" method="POST" class="d-flex align-items-center gap-2">
    <?php echo csrf_field(); ?>

    
    <input type="hidden" name="product_id" value="<?php echo e($prod->id); ?>">
    <input type="hidden" name="operation" value="add">

    <input type="number" name="quantity" class="form-control form-control-sm text-white" style="width: 90px;" min="1" placeholder="+ Qty" required>
    <button type="submit" class="btn btn-sm btn-success">
        <i class="mdi mdi-plus"></i> Restock
    </button>
</form>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No low stock items. All inventory levels are above thresholds!</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/catalog/inventory/low-stock.blade.php ENDPATH**/ ?>