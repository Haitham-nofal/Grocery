<?php $__env->startSection('title', 'Inventory & Stock Velocity Reports'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Inventory & Product Velocity</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.catalog.inventory.index')); ?>" class="text-muted">Inventory</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Reports</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Total SKUs in Catalog</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2"><?php echo e($report['total_skus']); ?></h2>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Optimal Stock Levels</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2"><?php echo e($report['in_stock']); ?></h2>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Low Stock Alerts</h6>
        <h2 class="text-warning font-weight-bold mb-0 mt-2"><?php echo e($report['low_stock']); ?></h2>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Stock-Outs</h6>
        <h2 class="text-danger font-weight-bold mb-0 mt-2"><?php echo e($report['out_of_stock']); ?></h2>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Fastest Moving Grocery SKUs</h4>
        <div class="table-responsive">
          <table class="table table-bordered border-dark">
            <thead>
              <tr>
                <th>Product Name</th>
                <th>Units Sold (Last 30 Days)</th>
                <th>Turnover Ratio</th>
              </tr>
            </thead>
            <tbody>
              <?php $__currentLoopData = $report['fastest_moving']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <td class="text-white font-weight-bold"><?php echo e($item->name); ?></td>
                  <td class="text-success font-weight-bold"><?php echo e($item->units_sold); ?> units</td>
                  <td><span class="badge bg-primary">Fast Mover</span></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/reports/inventory.blade.php ENDPATH**/ ?>