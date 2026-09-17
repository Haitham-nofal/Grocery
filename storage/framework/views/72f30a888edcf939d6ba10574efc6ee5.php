<?php $__env->startSection('title', 'AI Conversations History'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">AI Customer Bot Conversations</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.support.overview')); ?>" class="text-muted">Support</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">AI Logs</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Live Bot Session Audits</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Session Key</th>
            <th>Customer</th>
            <th>Subject / Intent</th>
            <th>Interaction Outcome</th>
            <th>Dialogue Turns</th>
            <th>Timestamp</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="text-muted font-monospace"><?php echo e($item->session_id); ?></td>
              <td class="text-white font-weight-bold"><?php echo e($item->customer_name); ?></td>
              <td class="text-light"><?php echo e($item->topic); ?></td>
              <td>
                <?php if($item->ai_status === 'escalated_to_human'): ?>
                  <span class="badge bg-warning">Escalated to Agent</span>
                <?php else: ?>
                  <span class="badge bg-success">Resolved by AI</span>
                <?php endif; ?>
              </td>
              <td class="text-white"><?php echo e($item->turns_count); ?> turns</td>
              <td class="text-muted"><?php echo e($item->started_at); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No conversation sessions recorded.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\admin\support\ai-conversations.blade.php ENDPATH**/ ?>