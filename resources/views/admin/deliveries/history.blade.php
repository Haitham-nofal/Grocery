@extends('admin.layouts.app')

@section('title', 'Delivery Fulfillment History')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Delivery Fulfillment History & Logs</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.deliveries.overview') }}" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">History</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Completed Fleet Delivery Runs</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Delivery ID</th>
            <th>Order #</th>
            <th>Customer</th>
            <th>Driver / Courier</th>
            <th>Speed Tier</th>
            <th>Actual Duration</th>
            <th>Delivered At</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($history as $item)
            <tr>
              <td class="text-muted">#{{ $item->id }}</td>
              <td><a href="{{ route('admin.orders.show', $item->order_id) }}" class="text-info font-weight-bold">#{{ $item->order_id }}</a></td>
              <td class="text-white">{{ $item->order?->user?->name ?? 'Customer' }}</td>
              <td class="text-light">{{ $item->user?->name ?? 'Courier' }}</td>
              <td>
                @php $speed = strtolower($item->type ?? ($item->order?->delivery_speed ?? 'standard')); @endphp
                @if($speed === 'priority' || $speed === 'express')
                  <span class="badge badge-priority">Priority</span>
                @else
                  <span class="badge bg-secondary">Standard</span>
                @endif
              </td>
              <td class="text-success font-weight-bold">{{ $item->type ?? 'Standard' }}</td>
              <td class="text-muted">{{ $item->updated_at ? $item->updated_at->format('M d, Y h:i A') : 'Completed' }}</td>
              <td><span class="badge bg-success">{{ ucfirst($item->status) }}</span></td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-4">No historical delivery records.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
