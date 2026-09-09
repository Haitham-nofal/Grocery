<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Grocery+ Admin') - Enterprise Operations</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('admin-assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/vendors/css/vendor.bundle.base.css') }}">
    <!-- endinject -->

    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('admin-assets/css/style.css') }}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.png') }}" />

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

    @stack('styles')
  </head>
  <body>
    <div class="container-scroller">
      
      <!-- Sidebar Navigation -->
      @include('admin.layouts.sidebar')

      <!-- Layout page container -->
      <div class="container-fluid page-body-wrapper">
        
        <!-- Top Navbar -->
        @include('admin.layouts.navbar')

        <!-- Main Content Area -->
        <div class="main-panel">
          <div class="content-wrapper">
            
            <!-- Global Flash Alerts -->
            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            @yield('content')
          </div>
          <!-- content-wrapper ends -->

          <!-- Footer -->
          @include('admin.layouts.footer')
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <!-- plugins:js -->
    <script src="{{ asset('admin-assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('admin-assets/vendors/chart.js/Chart.min.js') }}"></script>
    <!-- inject:js -->
    <script src="{{ asset('admin-assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('admin-assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('admin-assets/js/misc.js') }}"></script>
    <!-- endinject -->

    @stack('scripts')
  </body>
</html>
