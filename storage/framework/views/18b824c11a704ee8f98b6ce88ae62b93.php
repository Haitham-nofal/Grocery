<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Grocery+ Admin'); ?> - Enterprise Operations</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="<?php echo e(asset('admin-assets/vendors/mdi/css/materialdesignicons.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('admin-assets/vendors/css/vendor.bundle.base.css')); ?>">
    <!-- endinject -->

    <!-- Layout styles -->
    <link rel="stylesheet" href="<?php echo e(asset('admin-assets/css/style.css')); ?>">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="<?php echo e(asset('admin-assets/images/favicon.png')); ?>" />

    <style>
      /* Grocery+ Theme Enhancements */
      .brand-grocery {
        font-weight: 800;
        letter-spacing: -0.5px;
        color: #ffffff;
      }
      .brand-grocery span {
        color: #00d25b;
      }
      .badge-priority {
        background: linear-gradient(135deg, #fc424a, #ff7278);
        color: white;
        font-weight: 700;
      }
      .table td, .table th {
        vertical-align: middle;
      }
      .navbar .navbar-brand-wrapper .navbar-brand {
        font-size: 1.4rem;
      }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
  </head>
  <body>
    <div class="container-scroller">
      
      <!-- Sidebar Navigation -->
      <?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

      <!-- Layout page container -->
      <div class="container-fluid page-body-wrapper">
        
        <!-- Top Navbar -->
        <?php echo $__env->make('admin.layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Main Content Area -->
        <div class="main-panel">
          <div class="content-wrapper">
            
            <!-- Global Flash Alerts -->
            <?php if(session('success')): ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-circle me-2"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                  <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
          </div>
          <!-- content-wrapper ends -->

          <!-- Footer -->
          <?php echo $__env->make('admin.layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <!-- plugins:js -->
    <script src="<?php echo e(asset('admin-assets/vendors/js/vendor.bundle.base.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-assets/vendors/chart.js/Chart.min.js')); ?>"></script>
    <!-- inject:js -->
    <script src="<?php echo e(asset('admin-assets/js/off-canvas.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-assets/js/hoverable-collapse.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-assets/js/misc.js')); ?>"></script>
    <!-- endinject -->

    <?php echo $__env->yieldPushContent('scripts'); ?>
  </body>
</html>
<?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>