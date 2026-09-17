<?php $__env->startSection('title', 'Orders Fulfillment Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Orders & Fulfillment Funnel</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.orders.index')); ?>" class="text-muted">Orders</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Reports</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Total Placed</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2"><?php echo e($report['placed']); ?></h2>
        <span class="text-muted small">All checkouts</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Delivered Successfully</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2"><?php echo e($report['delivered']); ?></h2>
        <span class="text-success small">Fulfilled</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Cancellations</h6>
        <h2 class="text-danger font-weight-bold mb-0 mt-2"><?php echo e($report['cancelled']); ?></h2>
        <span class="text-danger small">Voided / returned</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Order Completion Rate</h6>
        <h2 class="text-info font-weight-bold mb-0 mt-2"><?php echo e($report['completion_rate']); ?>%</h2>
        <span class="text-info small">High operational efficiency</span>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Fulfillment Method Distribution</h4>
        <div class="py-3 border-bottom border-dark d-flex justify-content-between">
          <span class="text-light"><i class="mdi mdi-truck-delivery text-primary me-2"></i> Doorstep Courier Delivery</span>
          <span class="text-white font-weight-bold"><?php echo e($report['fulfillment_split']['delivery']); ?>%</span>
        </div>
        <div class="py-3 d-flex justify-content-between">
          <span class="text-light"><i class="mdi mdi-store text-warning me-2"></i> Storefront Pickup</span>
          <span class="text-white font-weight-bold"><?php echo e($report['fulfillment_split']['pickup']); ?>%</span>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/reports/orders.blade.php ENDPATH**/ ?>