<?php $__env->startSection('title', 'Orders Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Customer Orders & Fulfillment</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Orders</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Filters Bar -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" class="row g-3 align-items-center">
      <div class="col-md-4">
        <div class="input-group">
          <span class="input-group-text bg-dark border-secondary text-muted"><i class="mdi mdi-magnify"></i></span>
          <input type="text" name="search" class="form-control" placeholder="Search Order ID, customer, phone..." value="<?php echo e(request('search')); ?>">
        </div>
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select text-white bg-dark border-secondary">
          <option value="all" <?php echo e(($status ?? 'all') == 'all' ? 'selected' : ''); ?>>All Order Statuses</option>
          <option value="pending" <?php echo e(($status ?? '') == 'pending' ? 'selected' : ''); ?>>Pending</option>
          <option value="processing" <?php echo e(($status ?? '') == 'processing' ? 'selected' : ''); ?>>Processing</option>
          <option value="shipped" <?php echo e(($status ?? '') == 'shipped' ? 'selected' : ''); ?>>Shipped / In Transit</option>
          <option value="delivered" <?php echo e(($status ?? '') == 'delivered' ? 'selected' : ''); ?>>Delivered</option>
          <option value="cancelled" <?php echo e(($status ?? '') == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
          <option value="returned" <?php echo e(($status ?? '') == 'returned' ? 'selected' : ''); ?>>Returned</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="fulfillment" class="form-select text-white bg-dark border-secondary">
          <option value="all" <?php echo e(($fulfillment ?? 'all') == 'all' ? 'selected' : ''); ?>>All Fulfillment Types</option>
          <option value="delivery" <?php echo e(($fulfillment ?? '') == 'delivery' ? 'selected' : ''); ?>>Home Delivery</option>
          <option value="Pick-Up" <?php echo e(($fulfillment ?? '') == 'Pick-Up' ? 'selected' : ''); ?>>Store Pickup</option>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
</div>

<!-- Orders Table -->
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Placed At</th>
            <th>Customer</th>
            <th>Fulfillment & SLA</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td>
                <span class="text-white font-weight-bold">#<?php echo e($order->id); ?></span>
              </td>
              <td class="text-muted">
                <?php echo e(is_string($order->created_at) ? $order->created_at : ($order->created_at?->format('M d, H:i') ?? 'Recent')); ?>

              </td>
              <td>
                <div>
                  <span class="text-white font-weight-bold"><?php echo e($order->user->name ?? 'Guest User'); ?></span>
                  <br><small class="text-muted"><?php echo e($order->user->email ?? $order->user->phone ?? '-'); ?></small>
                </div>
              </td>
              <td>
                <?php if(($order->delivery_speed ?? '') === 'priority'): ?>
                  <span class="badge badge-priority"><i class="mdi mdi-lightning-bolt"></i> 15m Priority</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Standard</span>
                <?php endif; ?>
                <span class="text-muted small ms-1"><?php echo e(ucfirst($order->fulfillment_type ?? 'delivery')); ?></span>
              </td>
              <td>
                <span class="text-white font-weight-bold">$<?php echo e(number_format($order->total ?? 0, 2)); ?></span>
                <br><small class="text-muted"><?php echo e(optional($order->payments->first())->method ?? 'Card'); ?></small>
              </td>
              <td>
                <?php
                  $orderStatus = $order->status ?? 'pending';
                  $badgeColor = match($orderStatus) {
                    'delivered', 'completed' => 'bg-success',
                    'shipped', 'in_transit' => 'bg-primary',
                    'processing' => 'bg-info',
                    'cancelled', 'returned' => 'bg-danger',
                    default => 'bg-warning'
                  };
                ?>
                <span class="badge <?php echo e($badgeColor); ?>"><?php echo e(ucfirst($orderStatus)); ?></span>
              </td>
              <td class="text-end">
                <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>" class="btn btn-sm btn-inverse-info">
                  <i class="mdi mdi-eye"></i> View Details
                </a>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="7" class="text-center py-5 text-muted">No orders match the selected filters.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination Links -->
    <div class="mt-4 d-flex justify-content-center">
        <?php echo e($orders->links('pagination::bootstrap-5')); ?>

    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\orders\index.blade.php ENDPATH**/ ?>