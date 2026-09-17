<?php $__env->startSection('title', 'Live GPS Tracking Radar'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Real-time GPS Fleet Radar</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.deliveries.overview')); ?>" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Live Tracking</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex align-items-center gap-2">
    <span class="badge bg-success py-2 px-3"><i class="mdi mdi-broadcast"></i> GPS Feed Live</span>
  </div>
</div>

<div class="row">
  <!-- Live Radar Map Card Mockup with Visual Coordinates -->
  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title text-white mb-0">Interactive Dispatch Radar</h4>
          <span class="text-muted small">Zone: East Cairo Cluster (5th Settlement & Rehab)</span>
        </div>
        
        <!-- Styled Radar Canvas / Map Simulation -->
        <div class="position-relative rounded overflow-hidden" style="height: 420px; background: radial-gradient(circle at center, #1b2838 0%, #0d121d 100%); border: 1px solid #2c3e50;">
          <div class="position-absolute top-50 start-50 translate-middle text-center opacity-25">
            <i class="mdi mdi-radar display-1 text-success"></i>
            <p class="text-light">GPS Telemetry Grid Simulation</p>
          </div>

          <!-- Simulated Courier Marker 1 -->
          <div class="position-absolute p-2 bg-dark rounded shadow border border-success" style="top: 35%; left: 45%; transform: translate(-50%, -50%);">
            <div class="d-flex align-items-center">
              <span class="badge bg-success me-2 p-1"><i class="mdi mdi-moped"></i></span>
              <div class="text-start">
                <p class="mb-0 text-white font-weight-bold small">Youssef Adel (#1042)</p>
                <small class="text-warning">ETA 9m &bull; Priority</small>
              </div>
            </div>
          </div>

          <!-- Simulated Courier Marker 2 -->
          <div class="position-absolute p-2 bg-dark rounded shadow border border-info" style="top: 60%; left: 65%; transform: translate(-50%, -50%);">
            <div class="d-flex align-items-center">
              <span class="badge bg-info me-2 p-1"><i class="mdi mdi-moped"></i></span>
              <div class="text-start">
                <p class="mb-0 text-white font-weight-bold small">Ahmed Khaled (#1041)</p>
                <small class="text-muted">ETA 18m &bull; Standard</small>
              </div>
            </div>
          </div>

          <!-- Central Fulfillment Hub Marker -->
          <div class="position-absolute p-2 bg-primary rounded shadow" style="top: 48%; left: 25%; transform: translate(-50%, -50%);">
            <i class="mdi mdi-warehouse text-white me-1"></i> <span class="text-white font-weight-bold small">Central Grocery+ Hub</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Live Delivery Feed List -->
  <div class="col-lg-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Live Active Deliveries (<?php echo e(count($deliveries)); ?>)</h4>
        <div class="list-wrapper">
          <?php $__empty_1 = true; $__currentLoopData = $deliveries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card bg-gray-dark border border-secondary mb-3 p-3">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <h6 class="text-white font-weight-bold mb-0">Order #<?php echo e($item->order_id); ?></h6>
                  <small class="text-muted"><?php echo e($item->customer_name); ?></small>
                </div>
                <?php if($item->speed === 'priority'): ?>
                  <span class="badge badge-priority"><i class="mdi mdi-lightning-bolt"></i> Priority</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Standard</span>
                <?php endif; ?>
              </div>
              <p class="text-light small mb-2"><i class="mdi mdi-map-marker text-danger"></i> <?php echo e($item->destination); ?></p>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top border-dark">
                <span class="text-muted small"><i class="mdi mdi-account text-info"></i> <?php echo e($item->driver_name); ?></span>
                <span class="text-warning font-weight-bold small"><i class="mdi mdi-clock-outline"></i> <?php echo e($item->eta); ?></span>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted text-center py-4">No live dispatches currently active.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/deliveries/live-tracking.blade.php ENDPATH**/ ?>