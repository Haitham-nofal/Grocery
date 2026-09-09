@extends('admin.layouts.app')

@section('title', 'Live GPS Tracking Radar')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Real-time GPS Fleet Radar</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.deliveries.overview') }}" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Live Tracking</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex align-items-center gap-2">
    <span class="badge bg-success py-2 px-3"><i class="mdi mdi-broadcast"></i> GPS Feed Live</span>
  </div>
</div>

<div class="row">
  <!-- Live Radar Map Card Mockup with Visual Coordinates -->
  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title text-white mb-0">Interactive Dispatch Radar</h4>
          <span class="text-muted small">Zone: East Cairo Cluster (5th Settlement & Rehab)</span>
        </div>
        
        <!-- Styled Radar Canvas / Map Simulation -->
        <div class="position-relative rounded overflow-hidden" style="height: 420px; background: radial-gradient(circle at center, #1b2838 0%, #0d121d 100%); border: 1px solid #2c3e50;">
          <div class="position-absolute top-50 start-50 translate-middle text-center opacity-25">
            <i class="mdi mdi-radar display-1 text-success"></i>
            <p class="text-light">GPS Telemetry Grid Simulation</p>
          </div>

          <!-- Simulated Courier Marker 1 -->
          <div class="position-absolute p-2 bg-dark rounded shadow border border-success" style="top: 35%; left: 45%; transform: translate(-50%, -50%);">
            <div class="d-flex align-items-center">
              <span class="badge bg-success me-2 p-1"><i class="mdi mdi-moped"></i></span>
              <div class="text-start">
                <p class="mb-0 text-white font-weight-bold small">Youssef Adel (#1042)</p>
                <small class="text-warning">ETA 9m &bull; Priority</small>
              </div>
            </div>
          </div>

          <!-- Simulated Courier Marker 2 -->
          <div class="position-absolute p-2 bg-dark rounded shadow border border-info" style="top: 60%; left: 65%; transform: translate(-50%, -50%);">
            <div class="d-flex align-items-center">
              <span class="badge bg-info me-2 p-1"><i class="mdi mdi-moped"></i></span>
              <div class="text-start">
                <p class="mb-0 text-white font-weight-bold small">Ahmed Khaled (#1041)</p>
                <small class="text-muted">ETA 18m &bull; Standard</small>
              </div>
            </div>
          </div>

          <!-- Central Fulfillment Hub Marker -->
          <div class="position-absolute p-2 bg-primary rounded shadow" style="top: 48%; left: 25%; transform: translate(-50%, -50%);">
            <i class="mdi mdi-warehouse text-white me-1"></i> <span class="text-white font-weight-bold small">Central Grocery+ Hub</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Live Delivery Feed List -->
  <div class="col-lg-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Live Active Deliveries ({{ count($deliveries) }})</h4>
        <div class="list-wrapper">
          @forelse($deliveries as $item)
            <div class="card bg-gray-dark border border-secondary mb-3 p-3">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <h6 class="text-white font-weight-bold mb-0">Order #{{ $item->order_id }}</h6>
                  <small class="text-muted">{{ $item->customer_name }}</small>
                </div>
                @if($item->speed === 'priority')
                  <span class="badge badge-priority"><i class="mdi mdi-lightning-bolt"></i> Priority</span>
                @else
                  <span class="badge bg-secondary">Standard</span>
                @endif
              </div>
              <p class="text-light small mb-2"><i class="mdi mdi-map-marker text-danger"></i> {{ $item->destination }}</p>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top border-dark">
                <span class="text-muted small"><i class="mdi mdi-account text-info"></i> {{ $item->driver_name }}</span>
                <span class="text-warning font-weight-bold small"><i class="mdi mdi-clock-outline"></i> {{ $item->eta }}</span>
              </div>
            </div>
          @empty
            <p class="text-muted text-center py-4">No live dispatches currently active.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
