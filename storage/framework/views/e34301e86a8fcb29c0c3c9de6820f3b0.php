<?php $__env->startSection('title', 'Ticket #' . $ticket->id . ' - ' . $ticket->subject); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Ticket #<?php echo e($ticket->id); ?>: <?php echo e($ticket->subject); ?></h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.support.tickets')); ?>" class="text-muted">Tickets</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">#<?php echo e($ticket->id); ?></li>
      </ol>
    </nav>
  </div>
  <a href="<?php echo e(route('admin.support.tickets')); ?>" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Tickets
  </a>
</div>

<div class="row">
  <!-- Left Column: Messages Transcript -->
  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-dark">
          <div>
            <h4 class="card-title text-white mb-1">Conversation Transcript</h4>
            <span class="badge bg-outline-info"><?php echo e($ticket->channel); ?></span>
          </div>
          <?php if(!empty($ticket->order_id)): ?>
            <a href="<?php echo e(route('admin.orders.show', $ticket->order_id)); ?>" class="btn btn-sm btn-outline-primary">
              <i class="mdi mdi-cart"></i> Order #<?php echo e($ticket->order_id); ?>

            </a>
          <?php endif; ?>
        </div>

        <?php if(!empty($ticket->ai_summary)): ?>
          <div class="alert alert-info mb-4">
            <h6 class="alert-heading text-white mb-1"><i class="mdi mdi-robot me-1"></i> AI Conversation Summary</h6>
            <p class="mb-0 text-light small"><?php echo e($ticket->ai_summary); ?></p>
          </div>
        <?php endif; ?>

        <div class="chat-container mb-4" style="max-height: 400px; overflow-y: auto;">
          <?php $__empty_1 = true; $__currentLoopData = $ticket->messages ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="p-3 rounded mb-3 <?php echo e($msg->sender === 'Customer' ? 'bg-dark border border-secondary' : ($msg->sender === 'AI Assistant' ? 'bg-gray-dark' : 'bg-primary text-white')); ?>">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong class="<?php echo e($msg->sender === 'Customer' ? 'text-info' : 'text-success'); ?>"><?php echo e($msg->sender); ?></strong>
                <small class="text-muted"><?php echo e($msg->time); ?></small>
              </div>
              <p class="mb-0 text-light"><?php echo e($msg->text); ?></p>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted text-center py-3">No message turns logged yet.</p>
          <?php endif; ?>
        </div>

        <form action="<?php echo e(route('admin.support.tickets.status.update', $ticket->id)); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>

          <div class="form-group mb-3">
            <label for="response_message" class="form-label text-light">Agent Reply to Customer</label>
            <textarea name="response_message" id="response_message" class="form-control text-white" rows="3" placeholder="Type your response to the customer..."></textarea>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <label for="status" class="text-muted small mb-0">Update Status:</label>
              <select name="status" id="status" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 140px;">
                <option value="open" <?php echo e($ticket->status == 'open' ? 'selected' : ''); ?>>Open</option>
                <option value="pending" <?php echo e($ticket->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                <option value="resolved" <?php echo e($ticket->status == 'resolved' ? 'selected' : ''); ?>>Resolved</option>
                <option value="closed" <?php echo e($ticket->status == 'closed' ? 'selected' : ''); ?>>Closed</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success">
              <i class="mdi mdi-send me-1"></i> Send Reply & Update
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Right Column: Customer Info & Quick Refund -->
  <div class="col-lg-4">
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="text-white mb-3"><i class="mdi mdi-account text-info me-1"></i> Customer Profile</h5>
        <p class="text-light font-weight-bold mb-1"><?php echo e($ticket->customer_name); ?></p>
        <p class="text-muted small mb-1"><?php echo e($ticket->customer_email ?? '-'); ?></p>
        <p class="text-muted small mb-3"><?php echo e($ticket->customer_phone ?? '-'); ?></p>

        <h6 class="text-white mb-2">Ticket Info</h6>
        <p class="text-light small mb-1">State: <span class="badge bg-warning"><?php echo e(ucfirst($ticket->status)); ?></span></p>
        <p class="text-muted small mb-0">Created: <?php echo e($ticket->created_at); ?></p>
      </div>
    </div>

    <!-- Quick Compensation Action -->
    <div class="card">
      <div class="card-body">
        <h5 class="text-white mb-2"><i class="mdi mdi-cash-refund text-danger me-1"></i> Issue Customer Refund</h5>
        <p class="text-muted small mb-3">Compensate for damaged, missing items or delivery delay.</p>

        <a href="<?php echo e(route('admin.support.refunds')); ?>" class="btn btn-outline-danger w-100">
          Open Compensation Form
        </a>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\support\show.blade.php ENDPATH**/ ?>