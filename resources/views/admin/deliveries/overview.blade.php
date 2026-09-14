@extends('admin.layouts.app')

@section('title', 'Fleet Deliveries Overview')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Fleet Deliveries & Logistics Overview</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Deliveries</li>
      </ol>
    </nav>
  </div>
  <div>
    <a href="{{ route('admin.deliveries.assignments') }}" class="btn btn-outline-success">
      <i class="mdi mdi-account-arrow-right me-1"></i> Quick Dispatch
    </a>
  </div>
</div>

<!-- Fleet KPI Grid -->
<div class="row">
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h3 class="text-white font-weight-bold mb-0">{{ $overview['active_drivers'] }}</h3>
            <p class="text-muted mb-0 mt-1">Couriers on Shift</p>
          </div>
          <div class="icon icon-box-primary">
            <i class="mdi mdi-moped icon-item"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h3 class="text-info font-weight-bold mb-0">{{ $overview['orders_in_transit'] }}</h3>
            <p class="text-muted mb-0 mt-1">Orders In Transit</p>
          </div>
          <div class="icon icon-box-info">
            <i class="mdi mdi-map-marker-distance icon-item"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h3 class="text-success font-weight-bold mb-0">{{ $overview['available_drivers'] ?? 0 }}</h3>
            <p class="text-muted mb-0 mt-1">Available Drivers</p>
          </div>
          <div class="icon icon-box-success">
            <i class="mdi mdi-account-check icon-item"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h3 class="text-warning font-weight-bold mb-0">{{ $overview['avg_driver_rating'] ?? '0' }} <i class="mdi mdi-star text-warning" style="font-size: 1.1rem;"></i></h3>
            <p class="text-muted mb-0 mt-1">Avg Partner Rating</p>
          </div>
          <div class="icon icon-box-warning">
            <i class="mdi mdi-star icon-item"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Active Live Dispatches Table -->
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title text-white mb-0">Active Dispatches & Driver Status</h4>
      <span class="text-muted small"><i class="mdi mdi-circle text-success"></i> Realtime telemetry active</span>
    </div>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Order</th>
            <th>Customer & Destination</th>
            <th>Courier Partner</th>
            <th>Tier</th>
            <th>ETA Remaining</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($liveTracking as $item)
            <tr>
              <td>
                <a href="{{ route('admin.orders.show', $item->order_id) }}" class="text-info font-weight-bold">
                  #{{ $item->order_id }}
                </a>
              </td>
              <td>
                <span class="text-white font-weight-bold">{{ $item->customer_name ?? ($item->order?->user?->name ?? 'Customer') }}</span>
                <br><small class="text-muted">{{ $item->destination ?? ($item->order?->address?->address ?? ($item->order?->address?->city ?? 'N/A')) }}</small>
              </td>
              <td>
                <span class="text-light">{{ $item->driver_name ?? ($item->user?->name ?? 'Unassigned') }}</span>
              </td>
              <td>
                @php $speed = strtolower($item->speed ?? ($item->type ?? ($item->order?->delivery_speed ?? 'standard'))); @endphp
                @if($speed === 'priority' || $speed === 'express')
                  <span class="badge badge-priority"><i class="mdi mdi-lightning-bolt"></i> Priority</span>
                @else
                  <span class="badge bg-secondary">Standard</span>
                @endif
              </td>
              <td class="text-warning font-weight-bold">
                {{ is_string($item->eta) ? $item->eta : ($item->eta ? $item->eta->diffForHumans() : 'N/A') }}
              </td>
              <td>
                <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</span>
              </td>
              <td class="text-end">
                <a href="{{ route('admin.orders.show', $item->order_id) }}" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-eye"></i> View Order
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No dispatches in transit right now.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
