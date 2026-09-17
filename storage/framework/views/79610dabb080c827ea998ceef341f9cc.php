<?php $__env->startSection('title', 'Categories Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Department Categories</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Categories</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="<?php echo e(route('admin.categories.subcategories')); ?>" class="btn btn-outline-info">
      <i class="mdi mdi-file-tree me-1"></i> Subcategories
    </a>
    <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn btn-success btn-icon-text">
      <i class="mdi mdi-plus-circle-outline btn-icon-prepend"></i> Add Category
    </a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">All Main Categories & Taxonomies</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>English Name</th>
            <th>Arabic Name</th>
            <th>Parent Category</th>
            <th>Direct Products</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="text-muted">#<?php echo e($cat->id); ?></td>
              <td>
                <span class="text-white font-weight-bold"><?php echo e($cat->name_en ?? $cat->name); ?></span>
              </td>
              <td>
                <span class="text-light" dir="rtl"><?php echo e($cat->name_ar ?? '-'); ?></span>
              </td>
              <td>
                <?php if(!empty($cat->parent)): ?>
                  <span class="badge bg-outline-secondary"><?php echo e($cat->parent->name_en ?? $cat->parent->name); ?></span>
                <?php else: ?>
                  <span class="badge bg-primary">Primary Root</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge bg-dark text-light border border-secondary">
                  <?php echo e($cat->products_count ?? count($cat->products ?? [])); ?> items
                </span>
              </td>
              <td class="text-end">
                <a href="<?php echo e(route('admin.categories.edit', $cat->id)); ?>" class="btn btn-sm btn-outline-warning me-1">
                  <i class="mdi mdi-pencil"></i> Edit
                </a>
                <form action="<?php echo e(route('admin.categories.destroy', $cat->id)); ?>" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this category?');">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('DELETE'); ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="mdi mdi-trash-can-outline"></i> Delete
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No categories created yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>