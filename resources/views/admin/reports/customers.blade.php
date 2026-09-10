@extends('admin.layouts.app')

@section('title', 'Customer Acquisition & Retention Reports')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Customer Retention & Loyalty Insights</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Customer Reports</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Total Registered Accounts</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2">{{ number_format($report['total_customers']) }}</h2>
        <span class="text-muted small">Active customer accounts</span>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Repeat Purchasing Customers</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2">{{ number_format($report['repeat_customers']) }}</h2>
        <span class="text-success small">Retention: {{ $report['retention_rate'] }}%</span>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Active Smart Lists</h6>
        <h2 class="text-info font-weight-bold mb-0 mt-2">{{ $report['smart_lists_active'] }}</h2>
        <span class="text-muted small">Predictive weekly baskets configured</span>
      </div>
    </div>
  </div>
</div>
@endsection
