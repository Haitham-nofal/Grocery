<?php $__env->startSection('title', 'Product Catalog'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Product Catalog</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Products</li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.catalog.products.create')); ?>" class="btn btn-success btn-icon-text">
    <i class="mdi mdi-plus-circle-outline btn-icon-prepend"></i> Add New Product
  </a>
</div>

<!-- Filters & Search Bar -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="<?php echo e(route('admin.catalog.products.index')); ?>" class="row g-3 align-items-center">
      <div class="col-md-5">
        <div class="input-group">
          <span class="input-group-text bg-dark border-secondary text-muted"><i class="mdi mdi-magnify"></i></span>
          <input type="text" name="search" class="form-control" placeholder="Search by SKU, product name..." value="<?php echo e(request('search')); ?>">
        </div>
      </div>
      <div class="col-md-4">
        <select name="category_id" class="form-select text-white bg-dark border-secondary">
          <option value="">All Categories</option>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
              <?php echo e($cat->name_en ?? $cat->name); ?>

            </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
        <a href="<?php echo e(route('admin.catalog.products.index')); ?>" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
</div>

<!-- Products Table -->
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Regular Price</th>
            <th>Sale Price</th>
            <th>Current Stock</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <?php if(!empty($product->image)): ?>
                    <img src="<?php echo e(asset($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="rounded me-3" style="width: 44px; height: 44px; object-fit: cover;">
                  <?php else: ?>
                    <div class="rounded me-3 bg-secondary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                      <i class="mdi mdi-image-outline text-muted fs-4"></i>
                    </div>
                  <?php endif; ?>
                  <div>
                    <h6 class="mb-0 text-white font-weight-bold"><?php echo e($product->name); ?></h6>
                    <small class="text-muted">SKU: #<?php echo e($product->id); ?></small>
                  </div>
                </div>
              </td>
              <td>
                <span class="badge bg-outline-info">
                  <?php echo e($product->category->name_en ?? $product->category->name ?? 'General'); ?>

                </span>
              </td>
              <td>$<?php echo e(number_format($product->price ?? 0, 2)); ?></td>
              <td>
                <?php if(!empty($product->discount_price) && $product->discount_price < $product->price): ?>
                  <span class="text-success font-weight-bold">$<?php echo e(number_format($product->discount_price, 2)); ?></span>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td>
                <?php
                  $stock = $product->quantity ?? $product->stock ?? 0;
                ?>
                <?php if($stock <= 5): ?>
                  <span class="badge bg-danger"><?php echo e($stock); ?> (Critical)</span>
                <?php elseif($stock <= 15): ?>
                  <span class="badge bg-warning"><?php echo e($stock); ?> (Low)</span>
                <?php else: ?>
                  <span class="badge bg-success"><?php echo e($stock); ?> in stock</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge bg-success">Active</span>
              </td>
              <td class="text-end">
                <div class="dropdown">
                  <button class="btn btn-outline-secondary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Manage
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary">
                    <li><a class="dropdown-item text-light" href="<?php echo e(route('admin.catalog.products.show', $product->id)); ?>"><i class="mdi mdi-eye text-info me-2"></i> Details</a></li>
                    <li><a class="dropdown-item text-light" href="<?php echo e(route('admin.catalog.products.edit', $product->id)); ?>"><i class="mdi mdi-pencil text-warning me-2"></i> Edit</a></li>
                    <li><hr class="dropdown-divider border-secondary"></li>
                    <li>
                      <form action="<?php echo e(route('admin.catalog.products.destroy', $product->id)); ?>" method="POST" onsubmit="return confirm('Delete this product permanently?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="dropdown-item text-danger"><i class="mdi mdi-delete-outline me-2"></i> Delete</button>
                      </form>
                    </li>
                  </ul>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="7" class="text-center py-5 text-muted">No products found matching the criteria.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php if(method_exists($products, 'links')): ?>
      <div class="mt-4">
        <?php echo e($products->withQueryString()->links()); ?>

      </div>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/catalog/products/index.blade.php ENDPATH**/ ?>