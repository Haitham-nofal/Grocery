@extends('admin.layouts.app')

@section('title', 'Registered Customers')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Registered Grocery Customers</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Customers</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Customer Directory & Purchasing Frequency</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Customer</th>
            <th>Email</th>
            <th>Total Orders</th>
            <th>Account Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
            <tr>
              <td>
                <span class="text-white font-weight-bold">{{ $user->name }}</span>
                <br><small class="text-muted">ID: #{{ $user->id }}</small>
              </td>
              <td class="text-light">{{ $user->email }}</td>
              <td class="text-info font-weight-bold">{{ $user->orders_count ?? count($user->orders ?? []) }} orders</td>
              <td><span class="badge bg-success">Active</span></td>
              <td class="text-end">
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-account-card-details"></i> Profile
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No customers found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
