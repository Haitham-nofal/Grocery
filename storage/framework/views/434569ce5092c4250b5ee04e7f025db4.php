<?php $__env->startSection('title', 'Customer Support Agents'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Customer Support Agents</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.users.index')); ?>" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Support Agents</li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.support.handoffs')); ?>" class="btn btn-outline-warning">
    <i class="mdi mdi-account-switch me-1"></i> Human Handoff Queue
  </a>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Live Helpdesk Specialists</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Agent Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="text-white font-weight-bold"><?php echo e($user->name); ?></td>
              <td class="text-muted"><?php echo e($user->email); ?></td>
              <td><span class="badge bg-info">Support Agent</span></td>
              <td>
                <a href="<?php echo e(route('admin.users.show', $user->id)); ?>" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-eye"></i> Details
                </a>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="4" class="text-center text-muted py-4">No support agents found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\users\support-agents.blade.php ENDPATH**/ ?>