@extends('admin.layouts.app')

@section('title', 'Fleet Delivery Accounts')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Fleet Delivery Partner Accounts</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Delivery Partners</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.deliveries.partners') }}" class="btn btn-primary">
    <i class="mdi mdi-moped me-1"></i> Fleet Management
  </a>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Courier Personnel</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Courier</th>
            <th>Email</th>
            <th>Role Key</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
            <tr>
              <td class="text-white font-weight-bold">{{ $user->name }}</td>
              <td class="text-muted">{{ $user->email }}</td>
              <td><span class="badge bg-warning">Delivery Partner</span></td>
              <td>
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-eye"></i> View Profile
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted py-4">No delivery partners found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
