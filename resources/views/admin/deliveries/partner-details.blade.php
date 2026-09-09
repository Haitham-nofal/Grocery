@extends('admin.layouts.app')

@section('title', 'Courier Profile - ' . $partner->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">{{ $partner->name }}</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.deliveries.partners') }}" class="text-muted">Partners</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Courier #{{ $partner->id }}</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.deliveries.partners') }}" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Fleet
  </a>
</div>

<div class="row">
  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body text-center">
        <div class="rounded-circle bg-dark d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; border: 2px solid #00d25b;">
          <i class="mdi mdi-moped text-success display-4"></i>
        </div>
        <h4 class="text-white font-weight-bold mb-1">{{ $partner->name }}</h4>
        <p class="text-muted mb-3">{{ $partner->vehicle_type ?? 'Motorcycle' }}</p>

        <div class="d-flex justify-content-around py-3 border-top border-bottom border-dark">
          <div>
            <h5 class="text-muted mb-0">Rating</h5>
            <h4 class="text-warning font-weight-bold mt-1"><i class="mdi mdi-star"></i> {{ $partner->rating }}</h4>
          </div>
          <div>
            <h5 class="text-muted mb-0">On-Time</h5>
            <h4 class="text-success font-weight-bold mt-1">{{ $partner->on_time_rate }}</h4>
          </div>
          <div>
            <h5 class="text-muted mb-0">Trips</h5>
            <h4 class="text-info font-weight-bold mt-1">{{ $partner->completed_trips }}</h4>
          </div>
        </div>

        <div class="text-start mt-3">
          <p class="text-light mb-1"><i class="mdi mdi-phone text-muted me-2"></i> {{ $partner->phone }}</p>
          <p class="text-light mb-0"><i class="mdi mdi-email text-muted me-2"></i> {{ $partner->email }}</p>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Live Assignment & History</h4>
        
        @if(!empty($partner->current_order))
          <div class="alert alert-info border-secondary mb-4">
            <h5 class="alert-heading text-white mb-1"><i class="mdi mdi-navigation text-primary me-2"></i> Currently Delivering Order #{{ $partner->current_order->order_id }}</h5>
            <p class="mb-1 text-light">Destination: {{ $partner->current_order->address }} ({{ $partner->current_order->customer }})</p>
            <span class="badge badge-priority me-2">{{ strtoupper($partner->current_order->speed) }}</span>
            <span class="text-white">ETA: <strong>{{ $partner->current_order->eta }}</strong></span>
          </div>
        @else
          <div class="alert alert-dark border-secondary mb-4">
            <i class="mdi mdi-check-circle text-success me-2"></i> Courier is currently available for dispatch assignment.
          </div>
        @endif

        <h5 class="text-white mb-3">Recent Completed Runs</h5>
        <div class="table-responsive">
          <table class="table table-bordered border-dark">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Delivered Time</th>
                <th>Duration</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($partner->recent_deliveries ?? [] as $run)
                <tr>
                  <td><a href="{{ route('admin.orders.show', $run->order_id) }}" class="text-info">#{{ $run->order_id }}</a></td>
                  <td class="text-muted">{{ $run->delivered_at }}</td>
                  <td class="text-success">{{ $run->duration }}</td>
                  <td><span class="badge bg-success">{{ $run->status }}</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted">No historical deliveries.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
