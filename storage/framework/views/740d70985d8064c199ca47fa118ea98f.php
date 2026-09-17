<?php $__env->startSection('title', 'Role Details - ' . $role->name); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Role: <?php echo e($role->name); ?></h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.roles.index')); ?>" class="text-muted">Roles</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page"><?php echo e($role->name); ?></li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Roles
  </a>
</div>

<div class="row">
  <div class="col-md-5 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Role Overview</h4>
        <h3 class="text-info font-weight-bold mb-1"><?php echo e(ucfirst($role->name)); ?></h3>
        <p class="text-muted mb-3 font-monospace">guard: <span class="badge bg-secondary"><?php echo e($role->guard_name); ?></span></p>

        <h5 class="text-white mb-2">Granted Capabilities</h5>
        <div class="d-flex flex-wrap gap-1 mb-4">
          <?php $__empty_1 = true; $__currentLoopData = $role->permissions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <span class="badge bg-dark border border-secondary text-success font-monospace"><?php echo e(is_string($perm) ? $perm : $perm->name); ?></span>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <span class="text-muted small">No permissions granted to this role.</span>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Assigned User Members</h4>
        <div class="list-wrapper">
          <ul class="list-unstyled">
            <?php $__empty_1 = true; $__currentLoopData = $role->members ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <li class="py-2 border-bottom border-dark d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="text-white mb-0"><?php echo e($member->name); ?></h6>
                  <small class="text-muted"><?php echo e($member->email); ?></small>
                </div>
                <span class="badge bg-success">Active</span>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <li class="text-muted text-center py-3">No active users assigned to this specific role.</li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/roles/show.blade.php ENDPATH**/ ?>