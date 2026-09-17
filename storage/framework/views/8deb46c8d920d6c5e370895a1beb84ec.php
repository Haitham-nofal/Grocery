<?php $__env->startSection('title', 'SLA Performance & Breach Analysis'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Delivery SLA Compliance & Analytics</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.deliveries.overview')); ?>" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">SLA Performance</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Overall Compliance</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2"><?php echo e($sla['overall_compliance']); ?>%</h2>
        <span class="text-success small"><i class="mdi mdi-check-circle"></i> On-target</span>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Priority 15-Min SLA</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2"><?php echo e($sla['priority_compliance']); ?>%</h2>
        <span class="text-muted small">Guaranteed express dispatch</span>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">SLA Breaches (Today)</h6>
        <h2 class="text-danger font-weight-bold mb-0 mt-2"><?php echo e($sla['sla_breaches_today']); ?></h2>
        <span class="text-danger small">Late delivery compensation triggered</span>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Service Level Commitments & Policies</h4>
        <div class="row">
          <div class="col-md-4 py-2 border-end border-dark">
            <div class="d-flex align-items-center mb-2">
              <i class="mdi mdi-lightning-bolt text-success fs-4 me-2"></i>
              <strong class="text-light">Priority Speed Policy</strong>
            </div>
            <p class="text-muted mb-0">Maximum 15 minutes window from checkout to doorstep within the delivery cluster.</p>
          </div>
          <div class="col-md-4 py-2 border-end border-dark">
            <div class="d-flex align-items-center mb-2">
              <i class="mdi mdi-clock-check-outline text-info fs-4 me-2"></i>
              <strong class="text-light">Standard Scheduled Policy</strong>
            </div>
            <p class="text-muted mb-0">Maximum 45 minutes door-to-door fulfillment timeline for standard delivery runs.</p>
          </div>
          <div class="col-md-4 py-2">
            <div class="d-flex align-items-center mb-2">
              <i class="mdi mdi-gift-outline text-warning fs-4 me-2"></i>
              <strong class="text-light">Compensation Clause</strong>
            </div>
            <p class="text-muted mb-0">Automated store credit voucher issued immediately if delivery exceeds promised SLA.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\deliveries\sla-performance.blade.php ENDPATH**/ ?>