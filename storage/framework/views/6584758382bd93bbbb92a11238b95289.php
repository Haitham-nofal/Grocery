<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
    <a class="sidebar-brand brand-logo text-decoration-none brand-grocery" href="<?php echo e(route('admin.dashboard')); ?>">
      GROCERY<span>+</span> <span class="badge bg-success text-dark ms-1" style="font-size: 10px;">PRO</span>
    </a>
    <a class="sidebar-brand brand-logo-mini text-decoration-none text-white font-weight-bold" href="<?php echo e(route('admin.dashboard')); ?>">G+</a>
  </div>
  <ul class="nav">
    
    <!-- Profile Info Header -->
    <li class="nav-item profile">
      <div class="profile-desc">
        <div class="profile-pic">
          <div class="count-indicator">
            <img class="img-xs rounded-circle" src="<?php echo e(asset('admin-assets/images/faces/face15.jpg')); ?>" alt="">
            <span class="count bg-success"></span>
          </div>
          <div class="profile-name">
            <h5 class="mb-0 font-weight-normal text-white">Admin Manager</h5>
            <span class="text-success"><i class="mdi mdi-shield-check"></i> Super Administrator</span>
          </div>
        </div>
      </div>
    </li>

    <li class="nav-item nav-category">
      <span class="nav-link">Main Navigation</span>
    </li>

    <!-- 1. Dashboard -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
      <a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-speedometer text-primary"></i>
        </span>
        <span class="menu-title">Dashboard Overview</span>
      </a>
    </li>

    <!-- 2. Catalog -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.catalog.*') ? 'active' : ''); ?>">
      <a class="nav-link" data-bs-toggle="collapse" href="#catalog-menu" aria-expanded="<?php echo e(request()->routeIs('admin.catalog.*') ? 'true' : 'false'); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-cube-outline text-success"></i>
        </span>
        <span class="menu-title">Catalog & Inventory</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo e(request()->routeIs('admin.catalog.*') ? 'show' : ''); ?>" id="catalog-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.catalog.products.index')); ?>">Products List</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.catalog.products.create')); ?>">Add Product</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.catalog.inventory.index')); ?>">Inventory Stock</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.catalog.inventory.low-stock')); ?>">Low Stock Alerts <span class="badge bg-danger ms-1">6</span></a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.catalog.pricing.index')); ?>">Pricing & Offers</a></li>
        </ul>
      </div>
    </li>

    <!-- 3. Categories -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">
      <a class="nav-link" data-bs-toggle="collapse" href="#categories-menu" aria-expanded="<?php echo e(request()->routeIs('admin.categories.*') ? 'true' : 'false'); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-shape-plus text-info"></i>
        </span>
        <span class="menu-title">Categories</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo e(request()->routeIs('admin.categories.*') ? 'show' : ''); ?>" id="categories-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.categories.index')); ?>">All Categories</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.categories.create')); ?>">Add Category</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.categories.subcategories')); ?>">Subcategories</a></li>
        </ul>
      </div>
    </li>

    <!-- 4. Orders -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">
      <a class="nav-link" href="<?php echo e(route('admin.orders.index')); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-cart-outline text-warning"></i>
        </span>
        <span class="menu-title">Orders Fulfillment</span>
        <span class="badge bg-warning text-dark ms-auto">Live</span>
      </a>
    </li>

    <!-- 5. Deliveries & Fleet -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.deliveries.*') ? 'active' : ''); ?>">
      <a class="nav-link" data-bs-toggle="collapse" href="#deliveries-menu" aria-expanded="<?php echo e(request()->routeIs('admin.deliveries.*') ? 'true' : 'false'); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-moped text-danger"></i>
        </span>
        <span class="menu-title">Deliveries & SLA</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo e(request()->routeIs('admin.deliveries.*') ? 'show' : ''); ?>" id="deliveries-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.deliveries.overview')); ?>">Delivery Overview</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.deliveries.partners')); ?>">Delivery Partners</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.deliveries.live-tracking')); ?>">Live Tracking</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.deliveries.assignments')); ?>">Assignments</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.deliveries.sla-performance')); ?>">SLA Performance</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.deliveries.history')); ?>">Delivery History</a></li>
        </ul>
      </div>
    </li>

    <!-- 6. Coupons & Promotions -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.coupons.*', 'admin.promotions.*') ? 'active' : ''); ?>">
      <a class="nav-link" data-bs-toggle="collapse" href="#coupons-menu" aria-expanded="<?php echo e(request()->routeIs('admin.coupons.*', 'admin.promotions.*') ? 'true' : 'false'); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-ticket-percent text-success"></i>
        </span>
        <span class="menu-title">Coupons & Deals</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo e(request()->routeIs('admin.coupons.*', 'admin.promotions.*') ? 'show' : ''); ?>" id="coupons-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.coupons.index')); ?>">Coupons List</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.coupons.create')); ?>">Add Coupon</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.coupons.promotions')); ?>">Promotions & Banners</a></li>
        </ul>
      </div>
    </li>

    <!-- 7. Users -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
      <a class="nav-link" data-bs-toggle="collapse" href="#users-menu" aria-expanded="<?php echo e(request()->routeIs('admin.users.*') ? 'true' : 'false'); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-account-group text-primary"></i>
        </span>
        <span class="menu-title">Users & Stakeholders</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo e(request()->routeIs('admin.users.*') ? 'show' : ''); ?>" id="users-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.users.index')); ?>">All Users</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.users.customers')); ?>">Customers</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.users.delivery-partners')); ?>">Delivery Partners</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.users.support-agents')); ?>">Support Agents</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.users.admins')); ?>">Admins</a></li>
        </ul>
      </div>
    </li>

    <!-- 8. Support & Helpdesk -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.support.*') || request()->routeIs('admin.faqs.*') ? 'active' : ''); ?>">
      <a class="nav-link" data-bs-toggle="collapse" href="#support-menu" aria-expanded="<?php echo e(request()->routeIs('admin.support.*') || request()->routeIs('admin.faqs.*') ? 'true' : 'false'); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-headset text-danger"></i>
        </span>
        <span class="menu-title">Support & Helpdesk</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo e(request()->routeIs('admin.support.*') || request()->routeIs('admin.faqs.*') ? 'show' : ''); ?>" id="support-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.support.overview')); ?>">Support Overview</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.faqs.index')); ?>">FAQs Management</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.support.tickets')); ?>">Support Tickets</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.support.refunds')); ?>">Refunds & Compensation</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.support.human-handoffs')); ?>">Human Handoffs <span class="badge bg-danger ms-1">2</span></a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.support.ai-conversations')); ?>">AI Conversations</a></li>
        </ul>
      </div>
    </li>

    <!-- 9. Reports -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?>">
      <a class="nav-link" data-bs-toggle="collapse" href="#reports-menu" aria-expanded="<?php echo e(request()->routeIs('admin.reports.*') ? 'true' : 'false'); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-chart-areaspline text-info"></i>
        </span>
        <span class="menu-title">Reports & BI</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo e(request()->routeIs('admin.reports.*') ? 'show' : ''); ?>" id="reports-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.reports.sales')); ?>">Sales Reports</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.reports.orders')); ?>">Orders Reports</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.reports.inventory')); ?>">Inventory Reports</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.reports.delivery-sla')); ?>">Delivery & SLA</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.reports.customers')); ?>">Customer Reports</a></li>
        </ul>
      </div>
    </li>

    <!-- 10. Roles & Access -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>">
      <a class="nav-link" href="<?php echo e(route('admin.roles.index')); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-shield-account text-warning"></i>
        </span>
        <span class="menu-title">Roles & Access</span>
      </a>
    </li>

    <!-- 11. Settings -->
    <li class="nav-item menu-items <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
      <a class="nav-link" data-bs-toggle="collapse" href="#settings-menu" aria-expanded="<?php echo e(request()->routeIs('admin.settings.*') ? 'true' : 'false'); ?>">
        <span class="menu-icon">
          <i class="mdi mdi-cog-outline text-secondary"></i>
        </span>
        <span class="menu-title">Store Settings</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo e(request()->routeIs('admin.settings.*') ? 'show' : ''); ?>" id="settings-menu">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.general')); ?>">General Settings</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.store')); ?>">Store Hubs</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.delivery')); ?>">Delivery & SLA Settings</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.tax')); ?>">Tax & VAT</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.notifications')); ?>">Notification Channels</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.security')); ?>">Security Policies</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.mfa')); ?>">MFA & OTP Settings</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.email')); ?>">Email (SMTP)</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo e(route('admin.settings.sms')); ?>">SMS Gateway</a></li>
        </ul>
      </div>
    </li>

  </ul>
</nav>
<?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/layouts/sidebar.blade.php ENDPATH**/ ?>