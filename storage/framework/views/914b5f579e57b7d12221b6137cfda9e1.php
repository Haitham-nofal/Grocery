<?php $__env->startSection('title', 'Refunds & Customer Compensation'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Refunds & SLA Compensation Management</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.support.overview')); ?>" class="text-muted">Support</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Refunds</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <!-- Refund Form -->
  <div class="col-lg-5 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Authorize Customer Compensation</h4>
        <p class="text-muted small mb-4">Grant instant store wallet credit or initiate Stripe card refund for damaged or delayed deliveries.</p>

        <form action="<?php echo e(route('admin.support.refunds.process')); ?>" method="POST">
          <?php echo csrf_field(); ?>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label for="order_id" class="form-label text-light">Order ID <span class="text-danger">*</span></label>
                <input type="number" class="form-control text-white <?php $__errorArgs = ['order_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="order_id" name="order_id" value="<?php echo e(old('order_id')); ?>" placeholder="1032" required>
                <?php $__errorArgs = ['order_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="ticket_id" class="form-label text-light">Ticket ID (Opt.)</label>
                <input type="number" class="form-control text-white" id="ticket_id" name="ticket_id" value="<?php echo e(old('ticket_id')); ?>" placeholder="201">
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label for="amount" class="form-label text-light">Amount ($) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control text-white <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="amount" name="amount" value="<?php echo e(old('amount')); ?>" placeholder="18.00" required>
                <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="refund_type" class="form-label text-light">Refund Destination <span class="text-danger">*</span></label>
                <select class="form-select bg-dark text-white border-secondary" id="refund_type" name="refund_type" required>
                  <option value="wallet">Customer App Wallet</option>
                  <option value="original_payment">Original Card (Stripe)</option>
                  <option value="voucher">Discount Voucher Code</option>
                </select>
              </div>
            </div>
          </div>

          <div class="form-group mb-4">
            <label for="reason" class="form-label text-light">Audit Reason <span class="text-danger">*</span></label>
            <textarea class="form-control text-white <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="reason" name="reason" rows="3" placeholder="e.g., Missing Hass Avocados in delivered box" required><?php echo e(old('reason')); ?></textarea>
            <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <button type="submit" class="btn btn-danger w-100 py-2">
            <i class="mdi mdi-cash-refund me-1"></i> Issue Compensation
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Historical Compensation Ledger -->
  <div class="col-lg-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Recent Compensation Disbursals</h4>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Refund #</th>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $refunds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="text-muted">#<?php echo e($item->id); ?></td>
                  <td><a href="<?php echo e(route('admin.orders.show', $item->order_id)); ?>" class="text-info font-weight-bold">#<?php echo e($item->order_id); ?></a></td>
                  <td class="text-white"><?php echo e($item->customer_name); ?></td>
                  <td class="text-danger font-weight-bold">$<?php echo e(number_format($item->amount, 2)); ?></td>
                  <td><span class="badge bg-secondary"><?php echo e(ucwords(str_replace('_', ' ', $item->refund_type ?? 'wallet'))); ?></span></td>
                  <td><span class="badge bg-success">Disbursed</span></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">No compensation ledger records.</td>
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

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\support\refunds.blade.php ENDPATH**/ ?>