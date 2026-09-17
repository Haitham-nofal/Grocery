<?php $__env->startSection('title', 'Driver Dispatch Assignments'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Order Dispatch & Driver Assignments</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.deliveries.overview')); ?>" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Assignments</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <!-- Assignment Dispatcher Form -->
  <div class="col-lg-5 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Assign Driver to Order</h4>
        <p class="text-muted small mb-4">Dispatch orders immediately to available on-duty delivery fleet couriers.</p>

        <form action="<?php echo e(route('admin.deliveries.assign')); ?>" method="POST">
          <?php echo csrf_field(); ?>

          <div class="form-group mb-3">
            <label for="order_id" class="form-label text-light">Order ID <span class="text-danger">*</span></label>
            <input type="number" class="form-control text-white <?php $__errorArgs = ['order_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="order_id" name="order_id" placeholder="e.g., 1045" value="<?php echo e(old('order_id')); ?>" required>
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

          <div class="form-group mb-3">
            <label for="user_id" class="form-label text-light">Select Available Driver <span class="text-danger">*</span></label>
            <select class="form-select bg-dark text-white border-secondary <?php $__errorArgs = ['user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="user_id" name="user_id" required>
              <option value="">Choose Driver</option>
              <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($driver->user?->id); ?>" <?php echo e(old('user_id') == $driver->user?->id ? 'selected' : ''); ?>>
                  <?php echo e($driver->user?->name); ?> (<?php echo e($driver->current_zone ?? 'Available'); ?>)
                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['user_id'];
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

          <div class="form-group mb-3">
            <label for="delivery_speed" class="form-label text-light">Delivery Tier Speed <span class="text-danger">*</span></label>
            <select class="form-select bg-dark text-white border-secondary" id="delivery_speed" name="delivery_speed">
              <option value="standard">Standard Delivery (30-45 mins)</option>
              <option value="priority">Express Priority (15-min Guaranteed SLA)</option>
            </select>
          </div>

          <div class="form-group mb-4">
            <label for="eta_minutes" class="form-label text-light">Committed ETA (Minutes)</label>
            <input type="number" class="form-control text-white" id="eta_minutes" name="eta_minutes" value="<?php echo e(old('eta_minutes', 15)); ?>" min="5" max="120" required>
          </div>

          <button type="submit" class="btn btn-success w-100 py-2">
            <i class="mdi mdi-send me-1"></i> Confirm Dispatch Assignment
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Available Fleet Couriers -->
  <div class="col-lg-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Currently Available Fleet Drivers</h4>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Driver Name</th>
                <th>Phone</th>
                <th>Zone / Proximity</th>
                <th>Rating</th>
                <th>Shift State</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="text-white font-weight-bold"><?php echo e($driver->user?->name); ?></td>
                  <td class="text-muted"><?php echo e($driver->user?->phone); ?></td>
                  <td class="text-light"><?php echo e($driver->current_zone ?? 'Central Store'); ?></td>
                  <td><span class="text-warning"><i class="mdi mdi-star"></i> <?php echo e($driver->rating ?? 0); ?></span></td>
                  <td><span class="badge bg-success"><?php echo e(ucfirst($driver->availability_status)); ?></span></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">All couriers are presently engaged in delivery trips.</td>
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

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\deliveries\assignments.blade.php ENDPATH**/ ?>