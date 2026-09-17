<?php $__env->startSection('title', 'Operations Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
  <div class="col-12 grid-margin stretch-card">
    <div class="card corona-gradient-card">
      <div class="card-body py-0 px-0 px-sm-3">
        <div class="row align-items-center">
          <div class="col-4 col-sm-3 col-xl-2">
            <img src="<?php echo e(asset('admin-assets/images/dashboard/Group126@2x.png')); ?>" class="gradient-corona-img img-fluid" alt="banner">
          </div>
          <div class="col-5 col-sm-7 col-xl-8 p-0">
            <h4 class="mb-1 mb-sm-0 text-white font-weight-bold">Grocery+ Real-time Dispatch & Operations</h4>
            <p class="mb-0 font-weight-normal d-none d-sm-block text-muted">
              Live monitoring of order fulfillment, 15-minute priority SLA dispatch, AI customer assistant escalations, and automated stock alerts.
            </p>
          </div>
          <div class="col-3 col-sm-2 col-xl-2 ps-0 text-center">
            <a href="<?php echo e(route('admin.deliveries.overview')); ?>" class="btn btn-outline-light btn-rounded get-started-btn">
              <i class="mdi mdi-truck-delivery me-1"></i> Deliveries
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Top KPI Cards -->
<div class="row">
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-9">
            <div class="d-flex align-items-center align-self-start">
              <h3 class="mb-0 font-weight-bold">$<?php echo e(number_format($metrics['total_revenue'], 2)); ?></h3>
              <p class="text-success ms-2 mb-0 font-weight-medium">+14.2%</p>
            </div>
          </div>
          <div class="col-3">
            <div class="icon icon-box-success">
              <span class="mdi mdi-currency-usd icon-item"></span>
            </div>
          </div>
        </div>
        <h6 class="text-muted font-weight-normal mt-2">Total Gross Revenue</h6>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-9">
            <div class="d-flex align-items-center align-self-start">
              <h3 class="mb-0 font-weight-bold"><?php echo e($metrics['orders_today']); ?></h3>
              <p class="text-success ms-2 mb-0 font-weight-medium">+8 today</p>
            </div>
          </div>
          <div class="col-3">
            <div class="icon icon-box-info">
              <span class="mdi mdi-cart-outline icon-item"></span>
            </div>
          </div>
        </div>
        <h6 class="text-muted font-weight-normal mt-2">Today's Orders</h6>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-9">
            <div class="d-flex align-items-center align-self-start">
              <h3 class="mb-0 font-weight-bold"><?php echo e($metrics['active_deliveries']); ?></h3>
              <p class="text-primary ms-2 mb-0 font-weight-medium">Fleet active</p>
            </div>
          </div>
          <div class="col-3">
            <div class="icon icon-box-primary">
              <span class="mdi mdi-moped icon-item"></span>
            </div>
          </div>
        </div>
        <h6 class="text-muted font-weight-normal mt-2">Active In-Transit</h6>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-9">
            <div class="d-flex align-items-center align-self-start">
              <h3 class="mb-0 font-weight-bold text-danger"><?php echo e($metrics['low_stock_count']); ?></h3>
              <p class="text-danger ms-2 mb-0 font-weight-medium">SKUs low</p>
            </div>
          </div>
          <div class="col-3">
            <div class="icon icon-box-danger">
              <span class="mdi mdi-alert-circle-outline icon-item"></span>
            </div>
          </div>
        </div>
        <h6 class="text-muted font-weight-normal mt-2">Low Stock Thresholds</h6>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Revenue & Velocity Chart -->
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex flex-row justify-content-between">
          <h4 class="card-title mb-1">Weekly Fulfillment Velocity</h4>
          <p class="text-muted mb-1">Priority vs Standard Orders</p>
        </div>
        <div class="row">
          <div class="col-12">
            <canvas id="fulfillmentVelocityChart" style="height: 250px;"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SLA & Dispatch Summary -->
  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Priority Delivery SLA</h4>
        <div class="text-center my-3">
          <h1 class="display-3 font-weight-bold text-success mb-0"><?php echo e($metrics['priority_sla_rate']); ?>%</h1>
          <p class="text-muted">Orders delivered within target 15-minute window</p>
        </div>
        <div class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded mt-3">
          <div class="text-md-center text-xl-left">
            <h6 class="mb-1">Active AI Chatbot Inquiries</h6>
            <p class="text-muted mb-0">Automatic order tracking & FAQ resolution</p>
          </div>
          <div class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
            <h4 class="font-weight-bold mb-0 text-info">94.2%</h4>
          </div>
        </div>
        <div class="bg-gray-dark d-flex d-md-block d-xl-flex flex-row py-3 px-4 px-md-3 px-xl-4 rounded mt-3">
          <div class="text-md-center text-xl-left">
            <h6 class="mb-1">Open Human Escalations</h6>
            <p class="text-muted mb-0">Requires agent or supervisor action</p>
          </div>
          <div class="align-self-center flex-grow text-right text-md-center text-xl-right py-md-2 py-xl-0">
            <h4 class="font-weight-bold mb-0 text-warning"><?php echo e($metrics['open_tickets']); ?></h4>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Active Orders Table & Low Stock Alerts -->
<div class="row">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title mb-0">Live Orders Stream</h4>
          <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-primary">View All Orders</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Type / Speed</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td>
                    <span class="ps-1 font-weight-bold text-light">#<?php echo e($order->id); ?></span>
                  </td>
                  <td>
                    <div class="d-flex align-items-center">
                      <i class="mdi mdi-account-circle text-muted fs-4 me-2"></i>
                      <span><?php echo e($order->user->name ?? 'Guest Customer'); ?></span>
                    </div>
                  </td>
                  <td>
                    <?php if(isset($order->delivery_speed) && $order->delivery_speed === 'priority'): ?>
                      <span class="badge badge-priority"><i class="mdi mdi-lightning-bolt"></i> Priority</span>
                    <?php else: ?>
                      <span class="badge bg-secondary">Standard</span>
                    <?php endif; ?>
                    <span class="text-muted small">(<?php echo e(ucfirst($order->fulfillment_type ?? 'delivery')); ?>)</span>
                  </td>
                  <td>$<?php echo e(number_format($order->total ?? 0, 2)); ?></td>
                  <td>
                    <span class="badge bg-outline-light"><?php echo e($order->payment_method ?? 'Card'); ?></span>
                  </td>
                  <td>
                    <?php
                      $status = $order->status ?? 'pending';
                      $badgeClass = match($status) {
                        'delivered', 'completed' => 'bg-success',
                        'shipped', 'in_transit' => 'bg-primary',
                        'processing' => 'bg-info',
                        'cancelled' => 'bg-danger',
                        default => 'bg-warning'
                      };
                    ?>
                    <span class="badge <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($status)); ?></span>
                  </td>
                  <td>
                    <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>" class="btn btn-sm btn-inverse-info">
                      <i class="mdi mdi-eye"></i> Details
                    </a>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">No recent orders registered.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title mb-0">Low Stock SKUs</h4>
          <a href="<?php echo e(route('admin.catalog.inventory.low-stock')); ?>" class="btn btn-sm btn-outline-danger">Inventory</a>
        </div>
        <p class="text-muted small">Items below minimum reorder threshold</p>
        <div class="list-wrapper">
          <ul class="d-flex flex-column list-unstyled mb-0">
            <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <li class="d-flex justify-content-between align-items-center py-2 border-bottom border-dark">
                <div>
                  <h6 class="mb-0 text-white"><?php echo e($item->name); ?></h6>
                  <small class="text-muted"><?php echo e($item->category->name ?? 'General Grocery'); ?> &bull; SKU: #<?php echo e($item->id); ?></small>
                </div>
                <div class="text-end">
                  <span class="badge bg-danger font-weight-bold"><?php echo e($item->quantity ?? $item->stock); ?> in stock</span>
                  <div class="mt-1">
                    <a href="<?php echo e(route('admin.catalog.products.edit', $item->id)); ?>" class="text-info small">Restock <i class="mdi mdi-arrow-right"></i></a>
                  </div>
                </div>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <li class="text-center text-muted py-3">All warehouse inventories are currently healthy.</li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('fulfillmentVelocityChart');
    if (ctx) {
      new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
          labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
          datasets: [
            {
              label: 'Priority (15 Min Express)',
              data: [35, 42, 55, 63, 78, 92, 85],
              backgroundColor: 'rgba(0, 210, 91, 0.8)',
              borderColor: '#00d25b',
              borderWidth: 1
            },
            {
              label: 'Standard Scheduled Delivery',
              data: [50, 65, 70, 80, 110, 130, 125],
              backgroundColor: 'rgba(143, 95, 232, 0.8)',
              borderColor: '#8f5fe8',
              borderWidth: 1
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            yAxes: [{
              gridLines: {
                color: 'rgba(255, 255, 255, 0.08)'
              },
              ticks: {
                fontColor: '#6c7293'
              }
            }],
            xAxes: [{
              gridLines: {
                display: false
              },
              ticks: {
                fontColor: '#6c7293'
              }
            }]
          },
          legend: {
            labels: {
              fontColor: '#ffffff'
            }
          }
        }
      });
    }
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\dashboard\index.blade.php ENDPATH**/ ?>