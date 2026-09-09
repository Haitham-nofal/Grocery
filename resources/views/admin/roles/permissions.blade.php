@extends('admin.layouts.app')

@section('title', 'System Permissions Matrix')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">System Permissions Matrix</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}" class="text-muted">Roles</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Permissions</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Modular Granular Permissions</h4>
    <div class="row">
      @foreach($permissionsMatrix as $group => $abilities)
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card bg-gray-dark border border-secondary h-100 p-3">
            <h5 class="text-info font-weight-bold mb-3"><i class="mdi mdi-shield-check me-1"></i> {{ $group }}</h5>
            <ul class="list-unstyled mb-0">
              @foreach($abilities as $ability)
                <li class="py-1 text-light small d-flex align-items-center">
                  <i class="mdi mdi-check-circle text-success me-2"></i>
                  <span class="font-monospace">{{ $ability }}</span>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
