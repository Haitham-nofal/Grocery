@extends('admin.layouts.app')

@section('title', 'User Profile - ' . $user->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">User: {{ $user->name }}</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Profile #{{ $user->id }}</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Users
  </a>
</div>

<div class="row">
  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body text-center">
        <div class="rounded-circle bg-dark d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; border: 2px solid #00d25b;">
          <span class="display-4 text-success font-weight-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
        </div>
        <h4 class="text-white font-weight-bold mb-1">{{ $user->name }}</h4>
        <p class="text-muted mb-3">{{ $user->role_name ?? 'Customer' }}</p>

        <div class="d-flex justify-content-around py-3 border-top border-bottom border-dark">
          <div>
            <h5 class="text-muted mb-0">Orders</h5>
            <h4 class="text-white font-weight-bold mt-1">{{ $user->orders_count ?? 0 }}</h4>
          </div>
          <div>
            <h5 class="text-muted mb-0">Total Spent</h5>
            <h4 class="text-success font-weight-bold mt-1">${{ number_format($user->total_spent ?? 0, 2) }}</h4>
          </div>
        </div>

        <div class="text-start mt-3">
          <p class="text-light mb-1"><i class="mdi mdi-email text-muted me-2"></i> {{ $user->email }}</p>
          <p class="text-light mb-1"><i class="mdi mdi-phone text-muted me-2"></i> {{ $user->phone ?? 'Not provided' }}</p>
          <p class="text-muted small mb-0"><i class="mdi mdi-calendar text-muted me-2"></i> {{ $user->created_at ?? 'Registered' }}</p>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Saved Delivery Addresses</h4>
        <div class="list-wrapper mb-4">
          @forelse($user->addresses ?? [] as $addr)
            <div class="p-3 bg-dark rounded border border-secondary mb-2 d-flex justify-content-between align-items-center">
              <div>
                <span class="badge bg-primary me-2">{{ $addr->type ?? 'Address' }}</span>
                <span class="text-light">{{ $addr->street ?? $addr->address ?? '-' }}</span>
              </div>
              @if(!empty($addr->is_default))
                <span class="badge bg-success">Default</span>
              @endif
            </div>
          @empty
            <p class="text-muted">No addresses saved on file.</p>
          @endforelse
        </div>

        <h4 class="card-title text-white mb-3">Recent Orders</h4>
        <div class="table-responsive">
          <table class="table table-bordered border-dark">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($user->recent_orders ?? [] as $ord)
                <tr>
                  <td><a href="{{ route('admin.orders.show', $ord->id) }}" class="text-info font-weight-bold">#{{ $ord->id }}</a></td>
                  <td class="text-white">${{ number_format($ord->total ?? 0, 2) }}</td>
                  <td><span class="badge bg-info">{{ ucfirst($ord->status ?? 'processing') }}</span></td>
                  <td class="text-muted">{{ $ord->date ?? 'Recent' }}</td>
                  <td>
                    <a href="{{ route('admin.orders.show', $ord->id) }}" class="btn btn-sm btn-outline-light">View</a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted">No orders recorded for this user.</td>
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
