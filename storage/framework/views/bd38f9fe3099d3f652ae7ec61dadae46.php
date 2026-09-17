<?php $__env->startSection('title', 'Subcategories Hierarchy'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Subcategories & Nested Taxonomies</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.categories.index')); ?>" class="text-muted">Categories</a></li>
        <li class="breadcrumb-item active text-info" aria-current="page">Subcategories</li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn btn-success">
    <i class="mdi mdi-plus-circle-outline me-1"></i> Add Subcategory
  </a>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">All Active Nested Subcategories</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Subcategory ID</th>
            <th>Name (English)</th>
            <th>Name (Arabic)</th>
            <th>Parent Department</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="text-muted">#<?php echo e($sub->id); ?></td>
              <td class="text-white font-weight-bold"><?php echo e($sub->name_en ?? $sub->name); ?></td>
              <td dir="rtl"><?php echo e($sub->name_ar ?? '-'); ?></td>
              <td>
                <span class="badge bg-primary">
                  <i class="mdi mdi-folder-outline me-1"></i> <?php echo e($sub->parent->name_en ?? $sub->parent->name ?? 'Primary Category'); ?>

                </span>
              </td>
              <td>
                <a href="<?php echo e(route('admin.categories.edit', $sub->id)); ?>" class="btn btn-sm btn-outline-warning">
                  <i class="mdi mdi-pencil"></i> Edit
                </a>
                 <form action="<?php echo e(route('admin.categories.destroy', $sub->id)); ?>" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this category?');">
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
              <td colspan="5" class="text-center text-muted py-4">No nested subcategories configured yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\categories\subcategories.blade.php ENDPATH**/ ?>