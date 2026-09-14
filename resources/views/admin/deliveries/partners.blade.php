@extends('admin.layouts.app')

@section('title', 'Delivery Partners Fleet')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Delivery Partners & Courier Fleet</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.deliveries.overview') }}" class="text-muted">Deliveries</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Partners</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.deliveries.assignments') }}" class="btn btn-success">
    <i class="mdi mdi-clipboard-text-play-outline me-1"></i> Dispatch Assignments
  </a>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">All Active Couriers</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Driver</th>
            <th>Contact</th>
            <th>Zone Location</th>
            <th>Completed Orders</th>
            <th>Performance Rating</th>
            <th>Shift Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($partners as $partner)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2" style="width: 38px; height: 38px;">
                    <i class="mdi mdi-moped text-success fs-5"></i>
                  </div>
                  <div>
                    <span class="text-white font-weight-bold">{{ $partner->user->name }}</span>
                    <br><small class="text-muted">ID #{{ $partner->id }}</small>
                  </div>
                </div>
              </td>
              <td>
                <span class="text-light">{{ $partner->user->phone }}</span>
                <br><small class="text-muted">{{ $partner->user->email }}</small>
              </td>
              <td>
                <span class="text-light">{{ $partner->current_zone ?? 'Central Store' }}</span>
              </td>
              <td class="text-white font-weight-bold">{{ $partner->completed_trips ?? 0 }} trips</td>
              <td>
                <span class="text-warning"><i class="mdi mdi-star"></i> {{ $partner->rating ?? 0 }}</span>
              </td>
              <td>
                @php
                  $status = $partner->availability_status ?? 'available';
                  $badge = match($status) {
                    'available' => 'bg-success',
                    'busy' => 'bg-warning',
                    default => 'bg-secondary'
                  };
                @endphp
                <span class="badge {{ $badge }}">{{ ucfirst($status) }}</span>
              </td>
              <td class="text-end">
                <a href="{{ route('admin.deliveries.partners.show', $partner->id) }}" class="btn btn-sm btn-outline-info">
                  <i class="mdi mdi-eye"></i> Profile
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No delivery partners registered in fleet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
