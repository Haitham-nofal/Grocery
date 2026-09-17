<?php $__env->startSection('title', 'Courier Profile - ' . ($partner->user?->name ?? 'Courier')); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold"><?php echo e($partner->user?->name ?? 'Courier'); ?></h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.deliveries.partners')); ?>" class="text-muted">Partners</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Courier #<?php echo e($partner->id); ?></li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.deliveries.partners')); ?>" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Fleet
  </a>
</div>

<div class="row">
  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body text-center">
        <div class="rounded-circle bg-dark d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; border: 2px solid #00d25b;">
          <i class="mdi mdi-moped text-success display-4"></i>
        </div>
        <h4 class="text-white font-weight-bold mb-1"><?php echo e($partner->user?->name ?? 'Courier'); ?></h4>
        <p class="text-muted mb-3"><?php echo e(ucfirst($partner->vehicle_type ?? 'Motorcycle')); ?> <?php if($partner->vehicle_plate_number): ?> (<?php echo e($partner->vehicle_plate_number); ?>) <?php endif; ?></p>

        <div class="d-flex justify-content-around py-3 border-top border-bottom border-dark">
          <div>
            <h5 class="text-muted mb-0">Rating</h5>
            <h4 class="text-warning font-weight-bold mt-1"><i class="mdi mdi-star"></i> <?php echo e($partner->rating ?? '5.0'); ?></h4>
          </div>
          <div>
            <h5 class="text-muted mb-0">Status</h5>
            <?php
              $status = $partner->availability_status ?? 'available';
              $statusColor = match($status) {
                'available' => 'text-success',
                'busy' => 'text-warning',
                default => 'text-secondary'
              };
            ?>
            <h4 class="<?php echo e($statusColor); ?> font-weight-bold mt-1"><?php echo e(ucfirst($status)); ?></h4>
          </div>
          <div>
            <h5 class="text-muted mb-0">Trips</h5>
            <h4 class="text-info font-weight-bold mt-1"><?php echo e($partner->completed_trips ?? 0); ?></h4>
          </div>
        </div>

        <div class="text-start mt-3">
          <p class="text-light mb-1"><i class="mdi mdi-phone text-muted me-2"></i> <?php echo e($partner->user?->phone ?? 'N/A'); ?></p>
          <p class="text-light mb-0"><i class="mdi mdi-email text-muted me-2"></i> <?php echo e($partner->user?->email ?? 'N/A'); ?></p>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Live Assignment & History</h4>
        
        <?php
          $allDeliveries = $partner->user?->deliveries ?? collect();
          $currentDelivery = $allDeliveries->whereIn('status', ['assigned', 'on_the_way'])->first();
          $recentDeliveries = $allDeliveries->where('status', 'delivered')->take(5);
        ?>

        <?php if(!empty($currentDelivery)): ?>
          <div class="alert alert-info border-secondary mb-4">
            <h5 class="alert-heading text-white mb-1"><i class="mdi mdi-navigation text-primary me-2"></i> Currently Delivering Order #<?php echo e($currentDelivery->order_id); ?></h5>
            <p class="mb-1 text-light">Destination: <?php echo e($currentDelivery->order?->address?->address ?? ($currentDelivery->order?->address?->city ?? 'N/A')); ?> (<?php echo e($currentDelivery->order?->user?->name ?? 'Customer'); ?>)</p>
            <?php $speed = strtolower($currentDelivery->type ?? ($currentDelivery->order?->delivery_speed ?? 'standard')); ?>
            <span class="badge badge-priority me-2"><?php echo e(strtoupper($speed)); ?></span>
            <span class="text-white">ETA: <strong><?php echo e(is_string($currentDelivery->eta) ? $currentDelivery->eta : ($currentDelivery->eta ? $currentDelivery->eta->diffForHumans() : 'N/A')); ?></strong></span>
          </div>
        <?php else: ?>
          <div class="alert alert-dark border-secondary mb-4">
            <i class="mdi mdi-check-circle text-success me-2"></i> Courier is currently available for dispatch assignment.
          </div>
        <?php endif; ?>

        <h5 class="text-white mb-3">Recent Completed Runs</h5>
        <div class="table-responsive">
          <table class="table table-bordered border-dark">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Delivered Time</th>
                <th>Duration / Type</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $recentDeliveries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $run): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td><a href="<?php echo e(route('admin.orders.show', $run->order_id)); ?>" class="text-info">#<?php echo e($run->order_id); ?></a></td>
                  <td class="text-muted"><?php echo e($run->updated_at ? $run->updated_at->format('M d, h:i A') : 'Delivered'); ?></td>
                  <td class="text-success"><?php echo e(ucfirst($run->type ?? 'Standard')); ?></td>
                  <td><span class="badge bg-success"><?php echo e(ucfirst($run->status)); ?></span></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted">No historical deliveries.</td>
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

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\deliveries\partner-details.blade.php ENDPATH**/ ?>