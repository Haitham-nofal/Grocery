@extends('admin.layouts.app')

@section('title', 'AI to Human Escalation Queue')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Live AI-to-Human Escalations</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.support.overview') }}" class="text-muted">Support</a></li>
        <li class="breadcrumb-item active text-warning" aria-current="page">Handoffs</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  @forelse($handoffs as $item)
    <div class="col-md-6 grid-margin stretch-card">
      <div class="card border border-warning">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-warning text-dark font-weight-bold"><i class="mdi mdi-clock-alert"></i> {{ $item->waiting_time }}</span>
            <span class="text-muted small">Order #{{ $item->order_id }}</span>
          </div>
          <h4 class="text-white font-weight-bold mb-1">{{ $item->customer_name }}</h4>
          <p class="text-light mb-3 font-weight-medium">{{ $item->reason }}</p>

          <div class="bg-gray-dark p-3 rounded mb-3">
            <h6 class="text-info mb-1"><i class="mdi mdi-robot me-1"></i> AI Context Digest:</h6>
            <p class="text-muted small mb-0">{{ $item->ai_summary }}</p>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.orders.show', $item->order_id) }}" class="text-info small">View Associated Order</a>
            <a href="{{ route('admin.support.tickets.show', $item->id) }}" class="btn btn-success btn-icon-text">
              <i class="mdi mdi-headset btn-icon-prepend"></i> Accept & Respond
            </a>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card">
        <div class="card-body text-center py-5">
          <i class="mdi mdi-checkbox-marked-circle-outline display-3 text-success"></i>
          <h4 class="text-white mt-3">All Customer Conversations Are Up To Date</h4>
          <p class="text-muted">No pending escalations awaiting human agent intervention.</p>
        </div>
      </div>
    </div>
  @endforelse
</div>
@endsection
