@extends('admin.layouts.app')

@section('title', 'Role Details - ' . $role->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Role: {{ $role->name }}</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}" class="text-muted">Roles</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">{{ $role->name }}</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Roles
  </a>
</div>

<div class="row">
  <div class="col-md-5 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Role Overview</h4>
        <h3 class="text-info font-weight-bold mb-1">{{ ucfirst($role->name) }}</h3>
        <p class="text-muted mb-3 font-monospace">guard: <span class="badge bg-secondary">{{ $role->guard_name }}</span></p>

        <h5 class="text-white mb-2">Granted Capabilities</h5>
        <div class="d-flex flex-wrap gap-1 mb-4">
          @forelse($role->permissions ?? [] as $perm)
            <span class="badge bg-dark border border-secondary text-success font-monospace">{{ is_string($perm) ? $perm : $perm->name }}</span>
          @empty
            <span class="text-muted small">No permissions granted to this role.</span>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Assigned User Members</h4>
        <div class="list-wrapper">
          <ul class="list-unstyled">
            @forelse($role->members ?? [] as $member)
              <li class="py-2 border-bottom border-dark d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="text-white mb-0">{{ $member->name }}</h6>
                  <small class="text-muted">{{ $member->email }}</small>
                </div>
                <span class="badge bg-success">Active</span>
              </li>
            @empty
              <li class="text-muted text-center py-3">No active users assigned to this specific role.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
