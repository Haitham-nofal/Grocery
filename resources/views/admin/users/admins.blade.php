@extends('admin.layouts.app')

@section('title', 'Platform Administrators')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Platform Administrators</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-danger" aria-current="page">Administrators</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-danger">
    <i class="mdi mdi-shield-account me-1"></i> Roles & Permissions Matrix
  </a>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Superusers & Department Managers</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Administrator</th>
            <th>Email</th>
            <th>Permission Role</th>
            <th>Status</th>
            <th>Actions</th>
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
              <td><span class="badge bg-danger">Full Admin Access</span></td>
              <td><span class="badge bg-success">Active</span></td>
              <td>
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-eye"></i> Details
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No administrator accounts found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
