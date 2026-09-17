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
  <div class="d-flex gap-2">
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addDriverModal">
      <i class="mdi mdi-account-plus me-1"></i> Add Delivery Partner
    </button>
    <a href="{{ route('admin.deliveries.partners') }}" class="btn btn-outline-primary">
      <i class="mdi mdi-moped me-1"></i> Fleet Overview
    </a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Courier Personnel</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Courier</th>
            <th>Contact</th>
            <th>Vehicle</th>
            <th>Zone</th>
            <th>Performance</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
            @php $profile = $user->deliveryProfile; @endphp
            <tr>
              <td class="text-white font-weight-bold">
                <div class="d-flex align-items-center">
                  <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center me-2" style="width: 34px; height: 34px; border: 1px solid #00d25b;">
                    <i class="mdi mdi-moped text-success"></i>
                  </div>
                  <div>
                    <span>{{ $user->name }}</span>
                    <br><small class="text-muted">#{{ $user->id }}</small>
                  </div>
                </div>
              </td>
              <td>
                <span class="text-light">{{ $user->phone ?? '-' }}</span>
                <br><small class="text-muted">{{ $user->email }}</small>
              </td>
              <td>
                <span class="text-light text-capitalize">{{ $profile->vehicle_type ?? 'N/A' }}</span>
                @if($profile?->vehicle_plate_number)
                  <br><span class="badge bg-secondary font-monospace">{{ $profile->vehicle_plate_number }}</span>
                @endif
              </td>
              <td>
                <span class="text-light">{{ $profile->current_zone ?? 'Unassigned' }}</span>
              </td>
              <td>
                <span class="text-warning"><i class="mdi mdi-star"></i> {{ number_format($profile->rating ?? 5.0, 2) }}</span>
                <br><small class="text-muted">{{ $profile->completed_trips ?? 0 }} trips</small>
              </td>
              <td>
                @php
                  $status = $profile->availability_status ?? 'offline';
                  $badgeClass = match($status) {
                    'available' => 'bg-success',
                    'busy' => 'bg-warning',
                    default => 'bg-secondary'
                  };
                @endphp
                <span class="badge {{ $badgeClass }} text-capitalize">{{ $status }}</span>
              </td>
              <td>
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-eye"></i> Details
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No delivery partners found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Delivery Partner Modal -->
<div class="modal fade" id="addDriverModal" tabindex="-1" aria-labelledby="addDriverModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-white border-secondary">
      <div class="modal-header border-secondary">
        <h5 class="modal-title font-weight-bold" id="addDriverModalLabel">
          <i class="mdi mdi-moped text-success me-2"></i> Register New Delivery Partner
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.users.delivery-partners.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label text-light">Full Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control text-white bg-dark border-secondary" required placeholder="e.g. Youssef Adel">
            </div>
            <div class="col-md-6">
              <label class="form-label text-light">Email Address <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control text-white bg-dark border-secondary" required placeholder="youssef.driver@grocery.test">
            </div>
            <div class="col-md-6">
              <label class="form-label text-light">Phone Number <span class="text-danger">*</span></label>
              <input type="text" name="phone" class="form-control text-white bg-dark border-secondary" required placeholder="01099887766">
            </div>
            <div class="col-md-6">
              <label class="form-label text-light">Account Password <span class="text-danger">*</span></label>
              <input type="password" name="password" class="form-control text-white bg-dark border-secondary" required minlength="6" placeholder="At least 6 characters">
            </div>

            <hr class="border-secondary my-2">

            <div class="col-md-4">
              <label class="form-label text-light">Vehicle Type <span class="text-danger">*</span></label>
              <select name="vehicle_type" class="form-select text-white bg-dark border-secondary" required>
                <option value="motorcycle">Motorcycle</option>
                <option value="car">Car</option>
                <option value="bicycle">Bicycle</option>
                <option value="van">Van</option>
                <option value="scooter">Electric Scooter</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Vehicle Plate Number</label>
              <input type="text" name="vehicle_plate_number" class="form-control text-white bg-dark border-secondary" placeholder="e.g. XYZ-1234">
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Driving License #</label>
              <input type="text" name="license_number" class="form-control text-white bg-dark border-secondary" placeholder="e.g. DL-987654">
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">National ID</label>
              <input type="text" name="national_id" class="form-control text-white bg-dark border-secondary" placeholder="14-digit ID">
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Operational Zone</label>
              <input type="text" name="current_zone" class="form-control text-white bg-dark border-secondary" placeholder="e.g. New Cairo, Nasr City">
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Initial Status</label>
              <select name="availability_status" class="form-select text-white bg-dark border-secondary">
                <option value="available">Available</option>
                <option value="busy">Busy</option>
                <option value="offline">Offline</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer border-secondary">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success"><i class="mdi mdi-check me-1"></i> Save Delivery Partner</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

