

<?php $__env->startSection('title', 'Edit Role - ' . $role->name); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Edit Role: <span class="text-info"><?php echo e(ucfirst($role->name)); ?></span></h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.roles.index')); ?>" class="text-muted">Roles</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Edit</li>
      </ol>
    </nav>
  </div>
  <div>
    <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-outline-secondary">
      <i class="mdi mdi-arrow-left me-1"></i> Back to Roles
    </a>
  </div>
</div>

<form action="<?php echo e(route('admin.roles.update', $role->id)); ?>" method="POST">
  <?php echo csrf_field(); ?>
  <?php echo method_field('PUT'); ?>

  <div class="row">
    <!-- Role Basic Information -->
    <div class="col-lg-4 grid-margin stretch-card">
      <div class="card h-100">
        <div class="card-body">
          <h4 class="card-title text-white mb-3">Role Details</h4>
          <p class="text-muted small mb-4">Update the role name and assigned capabilities.</p>

          <div class="form-group mb-4">
            <label for="name" class="form-label text-light">Role Name <span class="text-danger">*</span></label>
            <input type="text" 
                   class="form-control text-white <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                   id="name" 
                   name="name" 
                   value="<?php echo e(old('name', $role->name)); ?>" 
                   placeholder="e.g. inventory_manager" 
                   required>
            <small class="text-muted">Unique identifier for this role (e.g., manager, accountant, driver).</small>
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="form-group mb-4">
            <label class="form-label text-light">Guard</label>
            <input type="text" class="form-control text-muted bg-dark" value="<?php echo e($role->guard_name); ?>" disabled>
            <small class="text-muted">Guard is locked to web for cross-platform session/token consistency.</small>
          </div>

          <hr class="border-secondary my-4">

          <div class="d-flex flex-column gap-2">
            <button type="submit" class="btn btn-success btn-lg w-100">
              <i class="mdi mdi-content-save me-1"></i> Update Role
            </button>
            <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-outline-light w-100">Cancel</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Permissions Assignment -->
    <div class="col-lg-8 grid-margin stretch-card">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h4 class="card-title text-white mb-1">Assigned Capabilities</h4>
              <p class="text-muted small mb-0">Select or modify the capabilities granted to this role.</p>
            </div>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-sm btn-outline-info" id="btn-select-all">Select All</button>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-deselect-all">Deselect All</button>
            </div>
          </div>

          <?php if($permissions->isEmpty()): ?>
            <div class="alert alert-warning text-white">
              No permissions found in the database.
            </div>
          <?php else: ?>
            <?php
              $assignedPermissions = old('permissions', $role->permissions->pluck('name')->toArray());
              $groupedPermissions = $permissions->groupBy(function($perm) {
                return str_contains($perm->name, '.') ? explode('.', $perm->name)[0] : 'General';
              });
            ?>

            <div class="row">
              <?php $__currentLoopData = $groupedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module => $modulePermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 mb-4">
                  <div class="card bg-gray-dark border border-secondary p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-secondary">
                      <span class="text-info font-weight-bold text-uppercase small">
                        <i class="mdi mdi-shield-check me-1"></i> <?php echo e(ucfirst($module)); ?>

                      </span>
                      <span class="badge bg-dark border border-secondary text-muted"><?php echo e($modulePermissions->count()); ?></span>
                    </div>

                    <div class="d-flex flex-column gap-2">
                      <?php $__currentLoopData = $modulePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="form-check mb-0">
                          <input class="form-check-input permission-checkbox" 
                                 type="checkbox" 
                                 name="permissions[]" 
                                 value="<?php echo e($perm->name); ?>" 
                                 id="perm_<?php echo e($perm->id); ?>"
                                 <?php echo e(in_array($perm->name, $assignedPermissions) ? 'checked' : ''); ?>>
                          <label class="form-check-label text-light small font-monospace cursor-pointer" for="perm_<?php echo e($perm->id); ?>">
                            <?php echo e($perm->name); ?>

                          </label>
                        </div>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const selectAllBtn = document.getElementById('btn-select-all');
    const deselectAllBtn = document.getElementById('btn-deselect-all');
    const checkboxes = document.querySelectorAll('.permission-checkbox');

    if (selectAllBtn) {
      selectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(cb => cb.checked = true);
      });
    }

    if (deselectAllBtn) {
      deselectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(cb => cb.checked = false);
      });
    }
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/roles/edit.blade.php ENDPATH**/ ?>