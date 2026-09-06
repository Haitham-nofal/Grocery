@extends('admin.layouts.app')

@section('title', 'Roles & Access Control')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Roles & Access Control (RBAC)</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Roles</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.roles.permissions') }}" class="btn btn-outline-info">
      <i class="mdi mdi-key-chain me-1"></i> Permissions Matrix
    </a>
    <a href="{{ route('admin.roles.admins') }}" class="btn btn-outline-danger">
      <i class="mdi mdi-shield-crown me-1"></i> Admin Users
    </a>
  </div>
</div>

<div class="row">
  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">System Roles</h4>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Role</th>
                <th>Slug Key</th>
                <th>Assigned Users</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($roles as $role)
                <tr>
                  <td>
                    <span class="text-white font-weight-bold">{{ $role->display_name ?? ucfirst($role->name) }}</span>
                    <br><small class="text-muted">{{ $role->description ?? 'System Role' }}</small>
                  </td>
                  <td><span class="badge bg-secondary font-monospace">{{ $role->name }}</span></td>
                  <td><span class="badge bg-primary">{{ $role->users_count ?? 0 }} users</span></td>
                  <td>
                    <a href="{{ route('admin.roles.show', $role->id) }}" class="btn btn-sm btn-outline-light">
                      <i class="mdi mdi-eye"></i> Details
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted">No roles defined.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Create Role Form -->
  <div class="col-lg-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Add Custom Role</h4>
        <form action="{{ route('admin.roles.store') }}" method="POST">
          @csrf

          <div class="form-group mb-3">
            <label for="name" class="form-label text-light">Role Key Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white" id="name" name="name" placeholder="e.g., warehouse_clerk" required>
          </div>

          <div class="form-group mb-3">
            <label for="display_name" class="form-label text-light">Display Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white" id="display_name" name="display_name" placeholder="e.g., Warehouse Clerk" required>
          </div>

          <div class="form-group mb-4">
            <label for="description" class="form-label text-light">Description</label>
            <textarea class="form-control text-white" id="description" name="description" rows="3" placeholder="Summary of responsibilities..."></textarea>
          </div>

          <button type="submit" class="btn btn-success w-100">Create Role</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
