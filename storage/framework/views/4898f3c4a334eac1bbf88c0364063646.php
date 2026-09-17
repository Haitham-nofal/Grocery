<?php $__env->startSection('title', 'User Profile - ' . $user->name); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">User: <?php echo e($user->name); ?></h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.users.index')); ?>" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Profile #<?php echo e($user->id); ?></li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Users
  </a>
</div>

<div class="row">
  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body text-center">
        <div class="rounded-circle bg-dark d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; border: 2px solid #00d25b;">
          <span class="display-4 text-success font-weight-bold"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
        </div>
        <h4 class="text-white font-weight-bold mb-1"><?php echo e($user->name); ?></h4>
        <p class="text-muted mb-3"><?php echo e($user->role_name ?? 'Customer'); ?></p>

        <div class="d-flex justify-content-around py-3 border-top border-bottom border-dark">
          <div>
            <h5 class="text-muted mb-0">Orders</h5>
            <h4 class="text-white font-weight-bold mt-1"><?php echo e($user->orders_count ?? 0); ?></h4>
          </div>
          <div>
            <h5 class="text-muted mb-0">Total Spent</h5>
            <h4 class="text-success font-weight-bold mt-1">$<?php echo e(number_format($user->total_spent ?? 0, 2)); ?></h4>
          </div>
        </div>

        <div class="text-start mt-3">
          <p class="text-light mb-1"><i class="mdi mdi-email text-muted me-2"></i> <?php echo e($user->email); ?></p>
          <p class="text-light mb-1"><i class="mdi mdi-phone text-muted me-2"></i> <?php echo e($user->phone ?? 'Not provided'); ?></p>
          <p class="text-muted small mb-0"><i class="mdi mdi-calendar text-muted me-2"></i> <?php echo e($user->created_at ?? 'Registered'); ?></p>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Saved Delivery Addresses</h4>
        <div class="list-wrapper mb-4">
          <?php $__empty_1 = true; $__currentLoopData = $user->addresses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="p-3 bg-dark rounded border border-secondary mb-2 d-flex justify-content-between align-items-center">
              <div>
                <span class="badge bg-primary me-2"><?php echo e($addr->type ?? 'Address'); ?></span>
                <span class="text-light"><?php echo e($addr->street ?? $addr->address ?? '-'); ?></span>
              </div>
              <?php if(!empty($addr->is_default)): ?>
                <span class="badge bg-success">Default</span>
              <?php endif; ?>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted">No addresses saved on file.</p>
          <?php endif; ?>
        </div>

        <h4 class="card-title text-white mb-3">Recent Orders</h4>
        <div class="table-responsive">
          <table class="table table-bordered border-dark">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $user->recent_orders ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td><a href="<?php echo e(route('admin.orders.show', $ord->id)); ?>" class="text-info font-weight-bold">#<?php echo e($ord->id); ?></a></td>
                  <td class="text-white">$<?php echo e(number_format($ord->total ?? 0, 2)); ?></td>
                  <td><span class="badge bg-info"><?php echo e(ucfirst($ord->status ?? 'processing')); ?></span></td>
                  <td class="text-muted"><?php echo e($ord->date ?? 'Recent'); ?></td>
                  <td>
                    <a href="<?php echo e(route('admin.orders.show', $ord->id)); ?>" class="btn btn-sm btn-outline-light">View</a>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="5" class="text-center text-muted">No orders recorded for this user.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\users\show.blade.php ENDPATH**/ ?>