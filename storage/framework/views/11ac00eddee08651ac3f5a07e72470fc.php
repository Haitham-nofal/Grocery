<?php $__env->startSection('title', 'User Accounts Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">User Accounts Management</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Users</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Filters Bar -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="<?php echo e(route('admin.users.index')); ?>" class="row g-3 align-items-center">
      <div class="col-md-6">
        <div class="input-group">
          <span class="input-group-text bg-dark border-secondary text-muted"><i class="mdi mdi-magnify"></i></span>
          <input type="text" name="search" class="form-control" placeholder="Search by name, email..." value="<?php echo e(request('search')); ?>">
        </div>
      </div>
      <div class="col-md-4">
        <select name="role" class="form-select text-white bg-dark border-secondary">
          <option value="all" <?php echo e(($role ?? 'all') == 'all' ? 'selected' : ''); ?>>All Roles</option>
          <option value="customer" <?php echo e(($role ?? '') == 'customer' ? 'selected' : ''); ?>>Customers</option>
          <option value="delivery_partner" <?php echo e(($role ?? '') == 'delivery_partner' ? 'selected' : ''); ?>>Delivery Partners</option>
          <option value="support_agent" <?php echo e(($role ?? '') == 'support_agent' ? 'selected' : ''); ?>>Support Agents</option>
          <option value="admin" <?php echo e(($role ?? '') == 'admin' ? 'selected' : ''); ?>>Admins</option>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
        <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">All System Users</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>User</th>
            <th>Email</th>
            <th>Role</th>
            <th>Joined</th>
            <th>Orders Placed</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2 text-white font-weight-bold" style="width: 36px; height: 36px;">
                    <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                  </div>
                  <div>
                    <span class="text-white font-weight-bold"><?php echo e($user->name); ?></span>
                    <br><small class="text-muted">ID: #<?php echo e($user->id); ?></small>
                  </div>
                </div>
              </td>
              <td class="text-light"><?php echo e($user->email); ?></td>
              <td>
                <?php
                  $roleName = strtolower($user->role->name ?? $user->role_name ?? 'customer');
                  $badge = match(true) {
                    str_contains($roleName, 'admin') => 'bg-danger',
                    str_contains($roleName, 'delivery') => 'bg-warning',
                    str_contains($roleName, 'support') => 'bg-info',
                    default => 'bg-success'
                  };
                ?>
                <span class="badge <?php echo e($badge); ?>"><?php echo e(ucwords(str_replace('_', ' ', $roleName))); ?></span>
              </td>
              <td class="text-muted">
                <?php echo e(isset($user->created_at) ? (is_string($user->created_at) ? $user->created_at : $user->created_at?->format('M d, Y')) : 'Active'); ?>

              </td>
              <td class="text-white font-weight-bold">
                <?php echo e($user->orders_count ?? count($user->orders ?? [])); ?>

              </td>
              <td class="text-end">
                <a href="<?php echo e(route('admin.users.show', $user->id)); ?>" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-eye"></i> Details
                </a>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No users found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\users\index.blade.php ENDPATH**/ ?>