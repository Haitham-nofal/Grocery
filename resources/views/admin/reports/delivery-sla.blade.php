@extends('admin.layouts.app')

@section('title', 'Delivery SLA Performance Reports')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Delivery & SLA Performance Analytics</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.deliveries.overview') }}" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Reports</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">On-Time Orders</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2">{{ $report['on_time_deliveries'] }}</h2>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Delayed Deliveries</h6>
        <h2 class="text-danger font-weight-bold mb-0 mt-2">{{ $report['delayed_deliveries'] }}</h2>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">SLA Compliance Rate</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2">{{ $report['compliance_rate'] }}%</h2>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Priority Avg Time</h6>
        <h2 class="text-info font-weight-bold mb-0 mt-2">{{ $report['priority_avg_minutes'] }} mins</h2>
      </div>
    </div>
  </div>
</div>
@endsection
