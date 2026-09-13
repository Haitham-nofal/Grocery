@extends('admin.layouts.app')

@section('title', 'Orders Management')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Customer Orders & Fulfillment</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Orders</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Filters Bar -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 align-items-center">
      <div class="col-md-4">
        <div class="input-group">
          <span class="input-group-text bg-dark border-secondary text-muted"><i class="mdi mdi-magnify"></i></span>
          <input type="text" name="search" class="form-control" placeholder="Search Order ID, customer, phone..." value="{{ request('search') }}">
        </div>
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select text-white bg-dark border-secondary">
          <option value="all" {{ ($status ?? 'all') == 'all' ? 'selected' : '' }}>All Order Statuses</option>
          <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="processing" {{ ($status ?? '') == 'processing' ? 'selected' : '' }}>Processing</option>
          <option value="shipped" {{ ($status ?? '') == 'shipped' ? 'selected' : '' }}>Shipped / In Transit</option>
          <option value="delivered" {{ ($status ?? '') == 'delivered' ? 'selected' : '' }}>Delivered</option>
          <option value="cancelled" {{ ($status ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
          <option value="returned" {{ ($status ?? '') == 'returned' ? 'selected' : '' }}>Returned</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="fulfillment" class="form-select text-white bg-dark border-secondary">
          <option value="all" {{ ($fulfillment ?? 'all') == 'all' ? 'selected' : '' }}>All Fulfillment Types</option>
          <option value="delivery" {{ ($fulfillment ?? '') == 'delivery' ? 'selected' : '' }}>Home Delivery</option>
          <option value="Pick-Up" {{ ($fulfillment ?? '') == 'Pick-Up' ? 'selected' : '' }}>Store Pickup</option>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
</div>

<!-- Orders Table -->
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Placed At</th>
            <th>Customer</th>
            <th>Fulfillment & SLA</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $order)
            <tr>
              <td>
                <span class="text-white font-weight-bold">#{{ $order->id }}</span>
              </td>
              <td class="text-muted">
                {{ is_string($order->created_at) ? $order->created_at : ($order->created_at?->format('M d, H:i') ?? 'Recent') }}
              </td>
              <td>
                <div>
                  <span class="text-white font-weight-bold">{{ $order->user->name ?? 'Guest User' }}</span>
                  <br><small class="text-muted">{{ $order->user->email ?? $order->user->phone ?? '-' }}</small>
                </div>
              </td>
              <td>
                @if(($order->delivery_speed ?? '') === 'priority')
                  <span class="badge badge-priority"><i class="mdi mdi-lightning-bolt"></i> 15m Priority</span>
                @else
                  <span class="badge bg-secondary">Standard</span>
                @endif
                <span class="text-muted small ms-1">{{ ucfirst($order->fulfillment_type ?? 'delivery') }}</span>
              </td>
              <td>
                <span class="text-white font-weight-bold">${{ number_format($order->total ?? 0, 2) }}</span>
                <br><small class="text-muted">{{ optional($order->payments->first())->method ?? 'Card' }}</small>
              </td>
              <td>
                @php
                  $orderStatus = $order->status ?? 'pending';
                  $badgeColor = match($orderStatus) {
                    'delivered', 'completed' => 'bg-success',
                    'shipped', 'in_transit' => 'bg-primary',
                    'processing' => 'bg-info',
                    'cancelled', 'returned' => 'bg-danger',
                    default => 'bg-warning'
                  };
                @endphp
                <span class="badge {{ $badgeColor }}">{{ ucfirst($orderStatus) }}</span>
              </td>
              <td class="text-end">
                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-inverse-info">
                  <i class="mdi mdi-eye"></i> View Details
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-5 text-muted">No orders match the selected filters.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination Links -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
  </div>
</div>
@endsection
