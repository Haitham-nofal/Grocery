@extends('admin.layouts.app')

@section('title', 'Create New Role')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Create New Role</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}" class="text-muted">Roles</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Create</li>
      </ol>
    </nav>
  </div>
  <div>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
      <i class="mdi mdi-arrow-left me-1"></i> Back to Roles
    </a>
  </div>
</div>

<form action="{{ route('admin.roles.store') }}" method="POST">
  @csrf

  <div class="row">
    <!-- Role Basic Information -->
    <div class="col-lg-4 grid-margin stretch-card">
      <div class="card h-100">
        <div class="card-body">
          <h4 class="card-title text-white mb-3">Role Details</h4>
          <p class="text-muted small mb-4">Define the role identity and internal metadata.</p>

          <div class="form-group mb-4">
            <label for="name" class="form-label text-light">Role Name <span class="text-danger">*</span></label>
            <input type="text" 
                   class="form-control text-white @error('name') is-invalid @enderror" 
                   id="name" 
                   name="name" 
                   value="{{ old('name') }}" 
                   placeholder="e.g. inventory_manager" 
                   required>
            <small class="text-muted">Unique identifier for this role (e.g., manager, accountant, driver).</small>
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <hr class="border-secondary my-4">

          <div class="d-flex flex-column gap-2">
            <button type="submit" class="btn btn-success btn-lg w-100">
              <i class="mdi mdi-check me-1"></i> Save & Create Role
            </button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-light w-100">Cancel</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Permissions Assignment -->
    <div class="col-lg-8 grid-margin stretch-card">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h4 class="card-title text-white mb-1">Assign Permissions</h4>
              <p class="text-muted small mb-0">Select the actions and capabilities this role will be granted.</p>
            </div>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-sm btn-outline-info" id="btn-select-all">Select All</button>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-deselect-all">Deselect All</button>
            </div>
          </div>

          @if($permissions->isEmpty())
            <div class="alert alert-warning text-white">
              No permissions found in the database.
            </div>
          @else
            @php
              $groupedPermissions = $permissions->groupBy(function($perm) {
                return str_contains($perm->name, '.') ? explode('.', $perm->name)[0] : 'General';
              });
            @endphp

            <div class="row">
              @foreach($groupedPermissions as $module => $modulePermissions)
                <div class="col-md-6 mb-4">
                  <div class="card bg-gray-dark border border-secondary p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-secondary">
                      <span class="text-info font-weight-bold text-uppercase small">
                        <i class="mdi mdi-shield-check me-1"></i> {{ ucfirst($module) }}
                      </span>
                      <span class="badge bg-dark border border-secondary text-muted">{{ $modulePermissions->count() }}</span>
                    </div>

                    <div class="d-flex flex-column gap-2">
                      @foreach($modulePermissions as $perm)
                        <div class="form-check mb-0">
                          <input class="form-check-input permission-checkbox" 
                                 type="checkbox" 
                                 name="permissions[]" 
                                 value="{{ $perm->name }}" 
                                 id="perm_{{ $perm->id }}"
                                 {{ (is_array(old('permissions')) && in_array($perm->name, old('permissions'))) ? 'checked' : '' }}>
                          <label class="form-check-label text-light small font-monospace cursor-pointer" for="perm_{{ $perm->id }}">
                            {{ $perm->name }}
                          </label>
                        </div>
                      @endforeach
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const selectAllBtn = document.getElementById('btn-select-all');
    const deselectAllBtn = document.getElementById('btn-deselect-all');
    const checkboxes = document.querySelectorAll('.permission-checkbox');

    if (selectAllBtn) {
      selectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(cb => cb.checked = true);
      });
    }

    if (deselectAllBtn) {
      deselectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(cb => cb.checked = false);
      });
    }
  });
</script>
@endsection
