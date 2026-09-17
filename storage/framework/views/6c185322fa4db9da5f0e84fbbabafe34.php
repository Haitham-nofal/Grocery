<?php $__env->startSection('title', 'Warehouse Inventory Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Inventory & Warehouse Stock</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.catalog.products.index')); ?>" class="text-muted">Catalog</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Inventory</li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.catalog.inventory.low-stock')); ?>" class="btn btn-outline-danger btn-icon-text">
    <i class="mdi mdi-alert-circle btn-icon-prepend"></i> View Low Stock Alerts
  </a>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Live Stock Quantities & Rapid Adjustments</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Current Units</th>
            <th>Stock Health</th>
            <th>Quick Adjustment</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $inventory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
              $qty = $item->quantity ?? $item->stock ?? 0;
            ?>
            <tr>
              <td class="text-muted">#<?php echo e($item->id); ?></td>
              <td>
                <div class="d-flex align-items-center">
                  <?php if(!empty($item->image)): ?>
                    <img src="<?php echo e(asset($item->image)); ?>" alt="" class="rounded me-2" style="width: 36px; height: 36px; object-fit: cover;">
                  <?php endif; ?>
                  <span class="text-white font-weight-bold"><?php echo e($item->name); ?></span>
                </div>
              </td>
              <td><?php echo e($item->category->name_en ?? $item->category->name_ar ?? 'General'); ?></td>
              <td>
                <span class="fs-5 font-weight-bold text-white"><?php echo e($qty); ?></span>
              </td>
              <td>
                <?php if($qty <= 5): ?>
                  <span class="badge bg-danger">Critical (&le; 5)</span>
                <?php elseif($qty <= 15): ?>
                  <span class="badge bg-warning">Low Stock</span>
                <?php else: ?>
                  <span class="badge bg-success">Optimal</span>
                <?php endif; ?>
              </td>
              <td>
              <form action="<?php echo e(route('admin.catalog.inventory.stock.update', $item->id)); ?>" method="POST" class="d-flex align-items-center gap-1">
  <?php echo csrf_field(); ?>

  
  <input type="hidden" name="product_id" value="<?php echo e($item->id); ?>">

  <select name="operation" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 100px;">
    <option value="add">+ Add</option>
    <option value="deduct">- Cut</option>
    <option value="set">= Set</option>
  </select>
  <input type="number" name="quantity" class="form-control form-control-sm text-white" style="width: 70px;" min="1" placeholder="Qty" required>
  <button type="submit" class="btn btn-sm btn-outline-info">Save</button>
</form>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No inventory data available.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/catalog/inventory/index.blade.php ENDPATH**/ ?>