<?php $__env->startSection('title', 'Order Details #' . $order->id); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Order #<?php echo e($order->id); ?></h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.orders.index')); ?>" class="text-muted">Orders</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">#<?php echo e($order->id); ?></li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Orders
  </a>
</div>

<div class="row">
  <!-- Left Column: Order Items & Delivery Assignment -->
  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-dark">
          <div>
            <h4 class="card-title text-white mb-1">Order Items (<?php echo e(count($order->items ?? [])); ?>)</h4>
            <p class="text-muted small mb-0">Fulfillment Type: <strong class="text-info"><?php echo e(strtoupper($order->fulfillment_type ?? 'delivery')); ?></strong></p>
          </div>
          <div>
            <?php if(($order->delivery_speed ?? '') === 'priority'): ?>
              <span class="badge badge-priority px-3 py-2 fs-6"><i class="mdi mdi-lightning-bolt"></i> 15 Min Priority Dispatch</span>
            <?php else: ?>
              <span class="badge bg-secondary px-3 py-2 fs-6">Standard Scheduled</span>
            <?php endif; ?>
          </div>
        </div>

        <div class="table-responsive mb-4">
          <table class="table table-bordered border-dark">
            <thead class="bg-dark text-white">
              <tr>
                <th>Product Description</th>
                <th class="text-center">Quantity</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $order->items ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td>
                    <span class="text-white font-weight-bold"><?php echo e($item->product->name ?? 'Grocery Item'); ?></span>
                  </td>
                  <td class="text-center text-white"><?php echo e($item->quantity); ?></td>
                  <td class="text-end">$<?php echo e(number_format($item->unit_price ?? 0, 2)); ?></td>
                  <td class="text-end text-success font-weight-bold">$<?php echo e(number_format(($item->unit_price ?? 0) * $item->quantity, 2)); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="4" class="text-center py-3 text-muted">No items in this order.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Assigned Courier / Driver -->
        <?php $delivery = $order->deliveries->first(); ?>
        <?php if($delivery): ?>
          <div class="card bg-gray-dark border border-secondary p-3 mt-4">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5 class="text-white mb-1"><i class="mdi mdi-moped text-primary me-2"></i> Assigned Delivery Partner</h5>
                <p class="text-light mb-0 font-weight-bold"><?php echo e($delivery->user->name ?? 'Courier Partner'); ?> &bull; <?php echo e($delivery->user->phone ?? 'No phone'); ?></p>
                <small class="text-muted">Status: <?php echo e(ucfirst($delivery->status ?? 'in_transit')); ?> | ETA: <?php echo e($delivery->eta ? \Carbon\Carbon::parse($delivery->eta)->diffForHumans() : 'Pending'); ?></small>
              </div>
              <a href="#" class="btn btn-outline-info btn-sm">
                <i class="mdi mdi-map-marker-radius"></i> Live Radar
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right Column: Status Transition & Customer / Payment Information -->
  <div class="col-lg-4">
    <!-- Status Card -->
    <div class="card mb-4">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Order Status & Lifecycle</h4>
        <div class="mb-3">
          <span class="text-muted small">Current State:</span>
          <?php
            $statusColors = [
              'pending' => 'text-warning',
              'processing' => 'text-info',
              'shipped' => 'text-primary',
              'delivered' => 'text-success',
              'cancelled' => 'text-danger',
              'returned' => 'text-danger'
            ];
            $colorClass = $statusColors[$order->status] ?? 'text-white';
          ?>
          <h4 class="<?php echo e($colorClass); ?> font-weight-bold text-uppercase mt-1"><?php echo e($order->status); ?></h4>
        </div>

        <form action="<?php echo e(route('admin.orders.status.update', $order->id)); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>

          <div class="form-group mb-3">
            <label for="status" class="form-label text-light">Update Order State</label>
            <select class="form-select bg-dark text-white border-secondary" id="status" name="status" required>
              <option value="pending" <?php echo e($order->status == 'pending' ? 'selected' : ''); ?>>Pending Verification</option>
              <option value="processing" <?php echo e($order->status == 'processing' ? 'selected' : ''); ?>>Processing / Packing</option>
              <option value="shipped" <?php echo e($order->status == 'shipped' ? 'selected' : ''); ?>>Shipped / Dispatched</option>
              <option value="delivered" <?php echo e($order->status == 'delivered' ? 'selected' : ''); ?>>Delivered / Completed</option>
              <option value="cancelled" <?php echo e($order->status == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
              <option value="returned" <?php echo e($order->status == 'returned' ? 'selected' : ''); ?>>Returned / Refunded</option>
            </select>
          </div>

          <div class="form-group mb-3">
            <label for="note" class="form-label text-light">Operational Audit Note (Optional)</label>
            <textarea name="note" id="note" class="form-control text-white" rows="2" placeholder="e.g., Driver dispatched from warehouse A"></textarea>
          </div>

          <button type="submit" class="btn btn-success w-100">
            <i class="mdi mdi-check-circle me-1"></i> Update Status
          </button>
        </form>
      </div>
    </div>

    <!-- Customer & Payment Summary -->
    <div class="card">
      <div class="card-body">
        <h5 class="text-white mb-3"><i class="mdi mdi-account text-info me-1"></i> Customer Information</h5>
        <p class="text-light font-weight-bold mb-0"><?php echo e($order->user->name ?? 'Guest User'); ?></p>
        <p class="text-muted small mb-0"><?php echo e($order->user->email ?? 'No email'); ?></p>
        <p class="text-muted small mb-3"><?php echo e($order->user->phone ?? 'No phone'); ?></p>

        <h6 class="text-white mb-2"><i class="mdi mdi-map-marker text-danger me-1"></i> Delivery Address</h6>
        <p class="text-light small mb-4">
          <?php if($order->address): ?>
            <?php echo e($order->address->address); ?>, <?php echo e($order->address->city); ?>

          <?php else: ?>
            Store Pickup Selected (Central Hub)
          <?php endif; ?>
        </p>

        <h5 class="text-white mb-3"><i class="mdi mdi-receipt text-warning me-1"></i> Payment Summary</h5>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Subtotal</span>
          <span class="text-white">$<?php echo e(number_format($order->subtotal ?? 0, 2)); ?></span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Tax & VAT</span>
          <span class="text-white">$<?php echo e(number_format($order->tax ?? 0, 2)); ?></span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted">Delivery Fee</span>
          <span class="text-white">$<?php echo e(number_format($order->delivery_fee ?? 0, 2)); ?></span>
        </div>
        <?php if($order->coupon): ?>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-success">Coupon Applied (<?php echo e($order->coupon->code); ?>)</span>
            <span class="text-success">
              <?php if($order->coupon->discount_type === 'percentage'): ?>
                -<?php echo e(number_format($order->coupon->discount_value, 0)); ?>%
              <?php else: ?>
                -$<?php echo e(number_format($order->coupon->discount_value, 2)); ?>

              <?php endif; ?>
            </span>
          </div>
        <?php endif; ?>
        <hr class="border-secondary my-2">
        <div class="d-flex justify-content-between mb-2">
          <span class="text-white font-weight-bold fs-5">Total Paid</span>
          <span class="text-success font-weight-bold fs-5">$<?php echo e(number_format($order->total ?? 0, 2)); ?></span>
        </div>
        <?php $payment = $order->payments->first(); ?>
        <p class="text-muted small mb-0">Payment Method: <?php echo e($payment->method ?? 'Cash'); ?> (<?php echo e(ucfirst($payment->status ?? 'pending')); ?>)</p>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\orders\show.blade.php ENDPATH**/ ?>