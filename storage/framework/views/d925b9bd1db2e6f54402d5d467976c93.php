<?php $__env->startSection('title', 'Delivery Partners Fleet'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Delivery Partners & Courier Fleet</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.deliveries.overview')); ?>" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Partners</li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.deliveries.assignments')); ?>" class="btn btn-success">
    <i class="mdi mdi-clipboard-text-play-outline me-1"></i> Dispatch Assignments
  </a>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">All Active Couriers</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Driver</th>
            <th>Contact</th>
            <th>Zone Location</th>
            <th>Completed Orders</th>
            <th>Performance Rating</th>
            <th>Shift Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2" style="width: 38px; height: 38px;">
                    <i class="mdi mdi-moped text-success fs-5"></i>
                  </div>
                  <div>
                    <span class="text-white font-weight-bold"><?php echo e($partner->user->name); ?></span>
                    <br><small class="text-muted">ID #<?php echo e($partner->id); ?></small>
                  </div>
                </div>
              </td>
              <td>
                <span class="text-light"><?php echo e($partner->user->phone); ?></span>
                <br><small class="text-muted"><?php echo e($partner->user->email); ?></small>
              </td>
              <td>
                <span class="text-light"><?php echo e($partner->current_zone ?? 'Central Store'); ?></span>
              </td>
              <td class="text-white font-weight-bold"><?php echo e($partner->completed_trips ?? 0); ?> trips</td>
              <td>
                <span class="text-warning"><i class="mdi mdi-star"></i> <?php echo e($partner->rating ?? 0); ?></span>
              </td>
              <td>
                <?php
                  $status = $partner->availability_status ?? 'available';
                  $badge = match($status) {
                    'available' => 'bg-success',
                    'busy' => 'bg-warning',
                    default => 'bg-secondary'
                  };
                ?>
                <span class="badge <?php echo e($badge); ?>"><?php echo e(ucfirst($status)); ?></span>
              </td>
              <td class="text-end">
                <a href="<?php echo e(route('admin.deliveries.partners.show', $partner->id)); ?>" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-eye"></i> Profile
                </a>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No delivery partners registered in fleet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\deliveries\partners.blade.php ENDPATH**/ ?>