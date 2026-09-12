@extends('admin.layouts.app')

@section('title', 'Helpdesk Support Tickets')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h3 class="page-title text-white font-weight-bold">Customer Support Helpdesk</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.support.overview') }}" class="text-muted">Support</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Tickets</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.support.refunds') }}" class="btn btn-outline-danger">
      <i class="mdi mdi-cash-refund me-1"></i> Refunds & Compensation
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<!-- Quick Metric Cards -->
<div class="row mb-4">
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body py-3">
        <h6 class="text-muted small mb-1">Open Tickets</h6>
        <h3 class="text-white font-weight-bold mb-0">{{ $metrics['open'] ?? 0 }}</h3>
        <small class="text-info">Waiting first agent response</small>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body py-3">
        <h6 class="text-muted small mb-1">In Progress</h6>
        <h3 class="text-primary font-weight-bold mb-0">{{ $metrics['inProgress'] ?? 0 }}</h3>
        <small class="text-muted">Being actively resolved</small>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body py-3">
        <h6 class="text-muted small mb-1">Escalated Tickets</h6>
        <h3 class="text-warning font-weight-bold mb-0">{{ $metrics['escalated'] ?? 0 }}</h3>
        <small class="text-warning"><i class="mdi mdi-alert-circle-outline"></i> Requires Lead Attention</small>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card border-danger">
      <div class="card-body py-3">
        <h6 class="text-danger small mb-1 font-weight-bold">Breached SLA</h6>
        <h3 class="text-danger font-weight-bold mb-0">{{ $metrics['breached'] ?? 0 }}</h3>
        <small class="text-danger">Overdue resolution target</small>
      </div>
    </div>
  </div>
</div>

<!-- Filters Bar -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('admin.support.tickets') }}" class="row g-2 align-items-center">
      <div class="col-lg-3 col-md-4">
        <div class="input-group">
          <span class="input-group-text bg-dark border-secondary text-muted"><i class="mdi mdi-magnify"></i></span>
          <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Search ticket #, customer, subject..." value="{{ $filters['search'] ?? '' }}">
        </div>
      </div>

      <div class="col-lg-2 col-md-3">
        <select name="status" class="form-select bg-dark text-white border-secondary">
          <option value="all" {{ ($filters['status'] ?? 'all') == 'all' ? 'selected' : '' }}>All Statuses</option>
          <option value="open" {{ ($filters['status'] ?? '') == 'open' ? 'selected' : '' }}>Open</option>
          <option value="in_progress" {{ ($filters['status'] ?? '') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
          <option value="escalated" {{ ($filters['status'] ?? '') == 'escalated' ? 'selected' : '' }}>Escalated</option>
          <option value="breached" {{ ($filters['status'] ?? '') == 'breached' ? 'selected' : '' }}>🔴 Breached SLA</option>
          <option value="resolved" {{ ($filters['status'] ?? '') == 'resolved' ? 'selected' : '' }}>Resolved</option>
          <option value="closed" {{ ($filters['status'] ?? '') == 'closed' ? 'selected' : '' }}>Closed</option>
        </select>
      </div>

      <div class="col-lg-2 col-md-3">
        <select name="priority" class="form-select bg-dark text-white border-secondary">
          <option value="all" {{ ($filters['priority'] ?? 'all') == 'all' ? 'selected' : '' }}>All Priorities</option>
          <option value="urgent" {{ ($filters['priority'] ?? '') == 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
          <option value="high" {{ ($filters['priority'] ?? '') == 'high' ? 'selected' : '' }}>🟠 High</option>
          <option value="medium" {{ ($filters['priority'] ?? '') == 'medium' ? 'selected' : '' }}>🔵 Medium</option>
          <option value="low" {{ ($filters['priority'] ?? '') == 'low' ? 'selected' : '' }}>⚪ Low</option>
        </select>
      </div>

      <div class="col-lg-3 col-md-4">
        <select name="assigned_to" class="form-select bg-dark text-white border-secondary">
          <option value="all" {{ ($filters['assigned_to'] ?? 'all') == 'all' ? 'selected' : '' }}>All Agents</option>
          <option value="unassigned" {{ ($filters['assigned_to'] ?? '') == 'unassigned' ? 'selected' : '' }}>Unassigned Tickets</option>
          @foreach($agents ?? [] as $agent)
            <option value="{{ $agent->id }}" {{ ($filters['assigned_to'] ?? '') == $agent->id ? 'selected' : '' }}>
              {{ $agent->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-lg-2 col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
        @if(!empty($filters['search']) || ($filters['status'] ?? 'all') !== 'all' || ($filters['priority'] ?? 'all') !== 'all' || ($filters['assigned_to'] ?? 'all') !== 'all')
          <a href="{{ route('admin.support.tickets') }}" class="btn btn-outline-secondary" title="Reset filters">
            <i class="mdi mdi-close"></i>
          </a>
        @endif
      </div>
    </form>
  </div>
</div>

<!-- Tickets Table -->
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th style="width: 80px;">Ticket</th>
            <th>Subject</th>
            <th>Customer</th>
            <th>Order Ref</th>
            <th>Priority</th>
            <th>SLA Deadline</th>
            <th>Assigned To</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tickets as $ticket)
            @php
              $slaInfo = $ticket->sla_status ?? ['status' => 'no_sla', 'label' => 'No SLA', 'badge' => 'bg-secondary'];
              $priorityBadge = match($ticket->priority ?? 'medium') {
                'urgent' => 'bg-danger',
                'high' => 'bg-warning text-dark',
                'low' => 'bg-secondary',
                default => 'bg-primary'
              };
              $statusBadge = match($ticket->status ?? 'open') {
                'resolved', 'closed' => 'bg-success',
                'in_progress' => 'bg-info',
                'escalated' => 'bg-danger text-white',
                default => 'bg-warning text-dark'
              };
            @endphp
            <tr>
              <td class="text-white font-weight-bold">#{{ $ticket->id }}</td>
              <td>
                <span class="text-white font-weight-bold d-block">{{ $ticket->subject }}</span>
                <small class="text-muted">
                  <i class="mdi mdi-message-outline me-1"></i> {{ $ticket->messages_count ?? count($ticket->messages ?? []) }} messages
                </small>
              </td>
              <td>
                <span class="text-light d-block">{{ $ticket->user->name ?? $ticket->customer_name ?? 'Customer' }}</span>
                <small class="text-muted">{{ $ticket->user->phone ?? $ticket->user->email ?? '' }}</small>
              </td>
              <td>
                @if(!empty($ticket->order_id))
                  <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                    <i class="mdi mdi-cart"></i> #{{ $ticket->order_id }}
                  </a>
                @else
                  <span class="text-muted small">General Inquiry</span>
                @endif
              </td>
              <td>
                <span class="badge {{ $priorityBadge }}">{{ ucfirst($ticket->priority ?? 'Medium') }}</span>
              </td>
              <td>
                <span class="badge {{ $slaInfo['badge'] }}">
                  @if($slaInfo['status'] === 'breached')
                    <i class="mdi mdi-alert-octagon me-1"></i>
                  @endif
                  {{ $slaInfo['label'] }}
                </span>
              </td>
              <td>
                @if(!empty($ticket->assignedAgent))
                  <span class="badge bg-dark text-light border border-secondary">
                    <i class="mdi mdi-account-tie me-1"></i> {{ $ticket->assignedAgent->name }}
                  </span>
                @else
                  <span class="badge bg-outline-warning text-warning">Unassigned</span>
                @endif
              </td>
              <td>
                <span class="badge {{ $statusBadge }}">{{ ucfirst(str_replace('_', ' ', $ticket->status ?? 'open')) }}</span>
              </td>
              <td class="text-end">
                <a href="{{ route('admin.support.tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-light">
                  <i class="mdi mdi-eye"></i> View & Reply
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center text-muted py-5">
                <i class="mdi mdi-ticket-outline fs-1 d-block mb-2 text-secondary"></i>
                No support tickets found matching current filters.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($tickets, 'hasPages') && $tickets->hasPages())
      <div class="d-flex justify-content-end mt-4">
        {{ $tickets->appends(request()->query())->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
