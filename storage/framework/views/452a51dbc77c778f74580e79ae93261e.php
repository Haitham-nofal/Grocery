<?php $__env->startSection('title', 'Customer Acquisition & Retention Reports'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Customer Retention & Loyalty Insights</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.users.index')); ?>" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Customer Reports</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Total Registered Accounts</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2"><?php echo e(number_format($report['total_customers'])); ?></h2>
        <span class="text-muted small">Active customer accounts</span>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Repeat Purchasing Customers</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2"><?php echo e(number_format($report['repeat_customers'])); ?></h2>
        <span class="text-success small">Retention: <?php echo e($report['retention_rate']); ?>%</span>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Active Smart Lists</h6>
        <h2 class="text-info font-weight-bold mb-0 mt-2"><?php echo e($report['smart_lists_active']); ?></h2>
        <span class="text-muted small">Predictive weekly baskets configured</span>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/reports/customers.blade.php ENDPATH**/ ?>