<?php $__env->startSection('title', 'System Permissions Matrix'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">System Permissions Matrix</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.roles.index')); ?>" class="text-muted">Roles</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Permissions</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Modular Granular Permissions</h4>
    <div class="row">
      <?php $__currentLoopData = $permissionsMatrix; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $abilities): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card bg-gray-dark border border-secondary h-100 p-3">
            <h5 class="text-info font-weight-bold mb-3"><i class="mdi mdi-shield-check me-1"></i> <?php echo e($group); ?></h5>
            <ul class="list-unstyled mb-0">
              <?php $__currentLoopData = $abilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ability): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="py-1 text-light small d-flex align-items-center">
                  <i class="mdi mdi-check-circle text-success me-2"></i>
                  <span class="font-monospace"><?php echo e($ability); ?></span>
                </li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\roles\permissions.blade.php ENDPATH**/ ?>