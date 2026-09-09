@extends('admin.layouts.app')

@section('title', 'Discount Coupons & Vouchers')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Coupons & Discount Codes</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Coupons</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.coupons.promotions') }}" class="btn btn-outline-info">
      <i class="mdi mdi-image-multiple me-1"></i> Promotional Banners
    </a>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-success btn-icon-text">
      <i class="mdi mdi-plus-circle-outline btn-icon-prepend"></i> Create New Coupon
    </a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Active Promotional Codes</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Coupon Code</th>
            <th>Type</th>
            <th>Benefit Value</th>
            <th>Total Redemptions</th>
            <th>Expiration Date</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($coupons as $coupon)
            @php
              $isExpired = false;
              if (isset($coupon->expires_at)) {
                $isExpired = \Carbon\Carbon::parse($coupon->expires_at)->isPast();
              }
            @endphp
            <tr>
              <td>
                <span class="badge bg-dark border border-secondary text-info font-weight-bold fs-6">
                  {{ $coupon->code }}
                </span>
              </td>
              <td>{{ ucfirst($coupon->discount_type ?? 'percentage') }}</td>
              <td class="text-success font-weight-bold">
                @if(($coupon->discount_type ?? '') === 'percentage')
                  {{ $coupon->discount_value }}% OFF
                @else
                  ${{ number_format($coupon->discount_value ?? 0, 2) }} OFF
                @endif
              </td>
              <td class="text-white">{{ $coupon->orders_count ?? 0 }} orders</td>
              <td class="text-muted">
                {{ is_string($coupon->expires_at) ? $coupon->expires_at : $coupon->expires_at?->format('M d, Y') }}
              </td>
              <td>
                @if($isExpired)
                  <span class="badge bg-danger">Expired</span>
                @else
                  <span class="badge bg-success">Active</span>
                @endif
              </td>
              <td class="text-end">
                <a href="{{ route('admin.coupons.show', $coupon->id) }}" class="btn btn-sm btn-outline-info me-1">
                  <i class="mdi mdi-eye"></i> Details
                </a>
                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this coupon?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="mdi mdi-delete-outline"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No coupons created yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
