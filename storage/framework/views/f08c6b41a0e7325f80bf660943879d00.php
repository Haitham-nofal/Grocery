<?php $__env->startSection('title', 'Helpdesk Tickets'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Helpdesk Support Tickets</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.support.overview')); ?>" class="text-muted">Support</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Tickets</li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.support.refunds')); ?>" class="btn btn-outline-danger">
    <i class="mdi mdi-cash-refund me-1"></i> Issue Refunds & Compensation
  </a>
</div>

<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="<?php echo e(route('admin.support.tickets')); ?>" class="row g-3 align-items-center">
      <div class="col-md-4">
        <select name="status" class="form-select text-white bg-dark border-secondary">
          <option value="all" <?php echo e(($status ?? 'all') == 'all' ? 'selected' : ''); ?>>All Ticket Statuses</option>
          <option value="open" <?php echo e(($status ?? '') == 'open' ? 'selected' : ''); ?>>Open</option>
          <option value="pending" <?php echo e(($status ?? '') == 'pending' ? 'selected' : ''); ?>>Pending</option>
          <option value="resolved" <?php echo e(($status ?? '') == 'resolved' ? 'selected' : ''); ?>>Resolved</option>
          <option value="closed" <?php echo e(($status ?? '') == 'closed' ? 'selected' : ''); ?>>Closed</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Ticket #</th>
            <th>Subject</th>
            <th>Customer</th>
            <th>Order Ref</th>
            <th>Origin Channel</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="text-white font-weight-bold">#<?php echo e($ticket->id); ?></td>
              <td class="text-light"><?php echo e($ticket->subject); ?></td>
              <td><?php echo e($ticket->customer_name ?? $ticket->user->name ?? 'Customer'); ?></td>
              <td>
                <?php if(!empty($ticket->order_id)): ?>
                  <a href="<?php echo e(route('admin.orders.show', $ticket->order_id)); ?>" class="text-info">#<?php echo e($ticket->order_id); ?></a>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td><span class="badge bg-outline-info"><?php echo e(ucwords(str_replace('_', ' ', $ticket->channel ?? 'chat'))); ?></span></td>
              <td>
                <?php
                  $tStatus = $ticket->status ?? 'open';
                  $badge = match($tStatus) {
                    'resolved', 'closed' => 'bg-success',
                    'pending' => 'bg-warning',
                    default => 'bg-danger'
                  };
                ?>
                <span class="badge <?php echo e($badge); ?>"><?php echo e(ucfirst($tStatus)); ?></span>
              </td>
              <td class="text-end">
                <a href="<?php echo e(route('admin.support.tickets.show', $ticket->id)); ?>" class="btn btn-sm btn-outline-light">
                  <i class="mdi mdi-eye"></i> View
                </a>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No support tickets found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\support\tickets.blade.php ENDPATH**/ ?>