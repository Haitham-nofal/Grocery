<?php $__env->startSection('title', 'Delivery Fulfillment History'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Delivery Fulfillment History & Logs</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.deliveries.overview')); ?>" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">History</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Completed Fleet Delivery Runs</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Delivery ID</th>
            <th>Order #</th>
            <th>Customer</th>
            <th>Driver / Courier</th>
            <th>Speed Tier</th>
            <th>Actual Duration</th>
            <th>Delivered At</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="text-muted">#<?php echo e($item->id); ?></td>
              <td><a href="<?php echo e(route('admin.orders.show', $item->order_id)); ?>" class="text-info font-weight-bold">#<?php echo e($item->order_id); ?></a></td>
              <td class="text-white"><?php echo e($item->order?->user?->name ?? 'Customer'); ?></td>
              <td class="text-light"><?php echo e($item->user?->name ?? 'Courier'); ?></td>
              <td>
                <?php $speed = strtolower($item->type ?? ($item->order?->delivery_speed ?? 'standard')); ?>
                <?php if($speed === 'priority' || $speed === 'express'): ?>
                  <span class="badge badge-priority">Priority</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Standard</span>
                <?php endif; ?>
              </td>
              <td class="text-success font-weight-bold"><?php echo e($item->type ?? 'Standard'); ?></td>
              <td class="text-muted"><?php echo e($item->updated_at ? $item->updated_at->format('M d, Y h:i A') : 'Completed'); ?></td>
              <td><span class="badge bg-success"><?php echo e(ucfirst($item->status)); ?></span></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="8" class="text-center text-muted py-4">No historical delivery records.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\deliveries\history.blade.php ENDPATH**/ ?>