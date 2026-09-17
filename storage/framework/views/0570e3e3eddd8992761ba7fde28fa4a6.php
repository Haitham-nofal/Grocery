<nav class="navbar p-0 fixed-top d-flex flex-row">
  <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
    <a class="navbar-brand brand-logo-mini text-white font-weight-bold" href="<?php echo e(route('admin.dashboard')); ?>">G+</a>
  </div>
  <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
      <span class="mdi mdi-menu"></span>
    </button>
    <ul class="navbar-nav w-100">
      <li class="nav-item w-100">
        <form action="<?php echo e(route('admin.catalog.products.index')); ?>" method="GET" class="nav-link mt-2 mt-md-0 d-none d-lg-flex search">
          <input type="text" name="search" class="form-control text-white" placeholder="Search products, orders, or customers...">
        </form>
      </li>
    </ul>
    <ul class="navbar-nav navbar-nav-right">
      
      <!-- Quick Action Button -->
      <li class="nav-item dropdown d-none d-lg-block">
        <a class="nav-link btn btn-success create-new-button" id="createbuttonDropdown" data-bs-toggle="dropdown" aria-expanded="false" href="#">
          <i class="mdi mdi-plus"></i> Quick Action
        </a>
        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="createbuttonDropdown">
          <h6 class="p-3 mb-0">Store Operations</h6>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" href="<?php echo e(route('admin.catalog.products.create')); ?>">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-cube-outline text-success"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject ellipsis mb-1">Add New Product</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" href="<?php echo e(route('admin.coupons.create')); ?>">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-ticket-percent text-info"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject ellipsis mb-1">Create Coupon Code</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" href="<?php echo e(route('admin.deliveries.assignments')); ?>">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-moped text-warning"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject ellipsis mb-1">Assign Driver</p>
            </div>
          </a>
        </div>
      </li>

      <!-- SLA Status Pill -->
      <li class="nav-item d-none d-md-block me-3">
        <span class="badge badge-outline-success">
          <i class="mdi mdi-shield-check"></i> SLA 98.4%
        </span>
      </li>

      <!-- AI Handoff & Tickets Dropdown -->
      <li class="nav-item dropdown border-left">
        <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
          <i class="mdi mdi-bell"></i>
          <span class="count bg-danger"></span>
        </a>
        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
          <h6 class="p-3 mb-0">Live Alerts</h6>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" href="<?php echo e(route('admin.support.human-handoffs')); ?>">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-robot text-danger"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject mb-1">2 AI Handoffs Waiting</p>
              <p class="text-muted ellipsis mb-0">Customer needs human support</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" href="<?php echo e(route('admin.catalog.inventory.low-stock')); ?>">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-alert-circle text-warning"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject mb-1">6 Low Stock Items</p>
              <p class="text-muted ellipsis mb-0">Critical inventory replenishment</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <p class="p-3 mb-0 text-center"><a href="<?php echo e(route('admin.support.tickets')); ?>" class="text-muted">See all tickets</a></p>
        </div>
      </li>

      <!-- Admin Profile Dropdown -->
      <li class="nav-item dropdown">
        <a class="nav-link" id="profileDropdown" href="#" data-bs-toggle="dropdown">
          <div class="navbar-profile">
            <img class="img-xs rounded-circle" src="<?php echo e(asset('admin-assets/images/faces/face15.jpg')); ?>" alt="">
            <p class="mb-0 d-none d-sm-block navbar-profile-name">Admin Manager</p>
            <i class="mdi mdi-menu-down d-none d-sm-block"></i>
          </div>
        </a>
        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="profileDropdown">
          <h6 class="p-3 mb-0">Profile & Store</h6>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" href="<?php echo e(route('admin.settings.store')); ?>">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-settings text-success"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject mb-1">Store Settings</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" href="<?php echo e(route('admin.settings.security')); ?>">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-shield-lock text-info"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject mb-1">MFA & Security</p>
            </div>
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item preview-item" href="/">
            <div class="preview-thumbnail">
              <div class="preview-icon bg-dark rounded-circle">
                <i class="mdi mdi-logout text-danger"></i>
              </div>
            </div>
            <div class="preview-item-content">
              <p class="preview-subject mb-1">Exit to Storefront</p>
            </div>
          </a>
        </div>
      </li>

    </ul>
    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
      <span class="mdi mdi-format-line-spacing"></span>
    </button>
  </div>
</nav>
<?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/layouts/navbar.blade.php ENDPATH**/ ?>