<?php $__env->startSection('title', 'Sales & Revenue Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Sales & Revenue Reports</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Sales Reports</li>
      </ol>
    </nav>
  </div>
  <div class="btn-group">
    <a href="<?php echo e(route('admin.reports.sales', ['period' => 'weekly'])); ?>" class="btn btn-sm <?php echo e(($period ?? '') === 'weekly' ? 'btn-primary' : 'btn-outline-secondary'); ?>">Weekly</a>
    <a href="<?php echo e(route('admin.reports.sales', ['period' => 'monthly'])); ?>" class="btn btn-sm <?php echo e(($period ?? '') === 'monthly' ? 'btn-primary' : 'btn-outline-secondary'); ?>">Monthly</a>
    <a href="<?php echo e(route('admin.reports.sales', ['period' => 'yearly'])); ?>" class="btn btn-sm <?php echo e(($period ?? '') === 'yearly' ? 'btn-primary' : 'btn-outline-secondary'); ?>">Yearly</a>
  </div>
</div>

<div class="row">
  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Total Gross Volume</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2">$<?php echo e(number_format($report['total_sales'], 2)); ?></h2>
        <span class="text-muted small">All settled transactions</span>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Paid Orders</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2"><?php echo e(number_format($report['total_orders'])); ?></h2>
        <span class="text-muted small">Completed checkouts</span>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Average Basket Size (AOV)</h6>
        <h2 class="text-info font-weight-bold mb-0 mt-2">$<?php echo e(number_format($report['avg_order_value'], 2)); ?></h2>
        <span class="text-muted small">Per order average</span>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Monthly Revenue Progression</h4>
        <div class="table-responsive">
          <table class="table table-bordered border-dark">
            <thead>
              <tr>
                <th>Month</th>
                <th>Revenue Generated</th>
                <th>Velocity Indicator</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $report['monthly_trend']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="text-white font-weight-bold"><?php echo e($item->month); ?></td>
                  <td class="text-success font-weight-bold">$<?php echo e(number_format($item->revenue, 2)); ?></td>
                  <td>
                    <div class="progress" style="height: 10px;">
                      <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo e(min(100, round(($item->revenue / 35000) * 100))); ?>%"></div>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Payment Gateways</h4>
        <div class="p-3 bg-gray-dark rounded mb-3">
          <h6 class="text-muted mb-1">Stripe Online Cards</h6>
          <h4 class="text-white font-weight-bold mb-0">$<?php echo e(number_format($report['payment_breakdown']['stripe_cards'], 2)); ?></h4>
        </div>
        <div class="p-3 bg-gray-dark rounded">
          <h6 class="text-muted mb-1">Cash On Delivery (COD)</h6>
          <h4 class="text-white font-weight-bold mb-0">$<?php echo e(number_format($report['payment_breakdown']['cash_on_delivery'], 2)); ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/reports/sales.blade.php ENDPATH**/ ?>