@extends('admin.layouts.app')

@section('title', 'Helpdesk Tickets')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Helpdesk Support Tickets</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.support.overview') }}" class="text-muted">Support</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Tickets</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.support.refunds') }}" class="btn btn-outline-danger">
    <i class="mdi mdi-cash-refund me-1"></i> Issue Refunds & Compensation
  </a>
</div>

<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" action="{{ route('admin.support.tickets') }}" class="row g-3 align-items-center">
      <div class="col-md-4">
        <select name="status" class="form-select text-white bg-dark border-secondary">
          <option value="all" {{ ($status ?? 'all') == 'all' ? 'selected' : '' }}>All Ticket Statuses</option>
          <option value="open" {{ ($status ?? '') == 'open' ? 'selected' : '' }}>Open</option>
          <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="resolved" {{ ($status ?? '') == 'resolved' ? 'selected' : '' }}>Resolved</option>
          <option value="closed" {{ ($status ?? '') == 'closed' ? 'selected' : '' }}>Closed</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Filter</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Ticket #</th>
            <th>Subject</th>
            <th>Customer</th>
            <th>Order Ref</th>
            <th>Origin Channel</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tickets as $ticket)
            <tr>
              <td class="text-white font-weight-bold">#{{ $ticket->id }}</td>
              <td class="text-light">{{ $ticket->subject }}</td>
              <td>{{ $ticket->customer_name ?? $ticket->user->name ?? 'Customer' }}</td>
              <td>
                @if(!empty($ticket->order_id))
                  <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="text-info">#{{ $ticket->order_id }}</a>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td><span class="badge bg-outline-info">{{ ucwords(str_replace('_', ' ', $ticket->channel ?? 'chat')) }}</span></td>
              <td>
                @php
                  $tStatus = $ticket->status ?? 'open';
                  $badge = match($tStatus) {
                    'resolved', 'closed' => 'bg-success',
                    'pending' => 'bg-warning',
                    default => 'bg-danger'
                  };
                @endphp
                <span class="badge {{ $badge }}">{{ ucfirst($tStatus) }}</span>
              </td>
              <td class="text-end">
                <a href="{{ route('admin.support.tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-light">
                  <i class="mdi mdi-eye"></i> View
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">No support tickets found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
