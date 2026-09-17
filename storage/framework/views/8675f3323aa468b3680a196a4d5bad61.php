<?php $__env->startSection('title', 'Roles & Access Control'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Roles & Access Control (RBAC)</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Roles</li>
      </ol>
    </nav>
  </div>
  <div>
    <a href="<?php echo e(route('admin.roles.create')); ?>" class="btn btn-success btn-icon-text">
      <i class="mdi mdi-plus-circle-outline btn-icon-prepend"></i> Add New Role
    </a>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="mdi mdi-check-circle me-1"></i> <?php echo e(session('success')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<?php if(session('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="mdi mdi-alert-circle me-1"></i> <?php echo e(session('error')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">System Roles</h4>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Role Name</th>
                <th>Guard</th>
                <th>Assigned Users</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td>
                    <span class="text-white font-weight-bold"><?php echo e(ucfirst($role->name)); ?></span>
                    <?php if($role->is_system): ?>
                      <span class="badge bg-danger ms-1" style="font-size: 10px;">Core System</span>
                    <?php endif; ?>
                  </td>
                  <td><span class="badge bg-secondary font-monospace"><?php echo e($role->guard_name); ?></span></td>
                  <td><span class="badge bg-primary"><?php echo e($role->users_count ?? 0); ?> users</span></td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-1">
                      <a href="<?php echo e(route('admin.roles.show', $role->id)); ?>" class="btn btn-sm btn-outline-info" title="Details">
                        <i class="mdi mdi-eye"></i> Details
                      </a>
                      <a href="<?php echo e(route('admin.roles.edit', $role->id)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                        <i class="mdi mdi-pencil"></i> Edit
                      </a>
                      <?php if(!$role->is_system): ?>
                        <form action="<?php echo e(route('admin.roles.destroy', $role->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete role <?php echo e($role->name); ?>?');">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                            <i class="mdi mdi-delete"></i>
                          </button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted">No roles defined.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>