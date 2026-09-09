@extends('admin.layouts.app')

@section('title', 'SLA Performance & Breach Analysis')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Delivery SLA Compliance & Analytics</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.deliveries.overview') }}" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">SLA Performance</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Overall Compliance</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2">{{ $sla['overall_compliance'] }}%</h2>
        <span class="text-success small"><i class="mdi mdi-check-circle"></i> On-target</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Priority 15-Min SLA</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2">{{ $sla['priority_compliance'] }}%</h2>
        <span class="text-muted small">Guaranteed express dispatch</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Average Trip Duration</h6>
        <h2 class="text-info font-weight-bold mb-0 mt-2">{{ $sla['average_minutes'] }} mins</h2>
        <span class="text-muted small">From checkout to doorstep</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">SLA Breaches (Today)</h6>
        <h2 class="text-danger font-weight-bold mb-0 mt-2">{{ $sla['sla_breaches_today'] }}</h2>
        <span class="text-danger small">Late delivery compensation triggered</span>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">SLA Variance & Delay Root Causes</h4>
        <div class="table-responsive">
          <table class="table table-bordered border-dark">
            <thead>
              <tr>
                <th>Factor / Delay Category</th>
                <th>Breach Incidents</th>
                <th>Mitigation Policy</th>
              </tr>
            </thead>
            <tbody>
              @forelse($sla['breach_reasons'] as $item)
                <tr>
                  <td class="text-light">{{ $item->reason }}</td>
                  <td class="text-danger font-weight-bold">{{ $item->occurrences }} times</td>
                  <td><span class="badge bg-secondary">Reroute GPS waypoint</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="3" class="text-center text-muted">No breach events recorded.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-5 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Service Level Commitments</h4>
        <ul class="list-unstyled text-muted">
          <li class="py-2 border-bottom border-dark">
            <i class="mdi mdi-lightning-bolt text-success me-2"></i>
            <strong class="text-light">Priority Speed:</strong> Maximum 15 minutes window within cluster.
          </li>
          <li class="py-2 border-bottom border-dark">
            <i class="mdi mdi-clock-check-outline text-info me-2"></i>
            <strong class="text-light">Standard Scheduled:</strong> Maximum 45 minutes door-to-door.
          </li>
          <li class="py-2">
            <i class="mdi mdi-gift-outline text-warning me-2"></i>
            <strong class="text-light">Compensation Clause:</strong> Automated $5 credit voucher issued if delivery exceeds promised SLA.
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
@endsection
