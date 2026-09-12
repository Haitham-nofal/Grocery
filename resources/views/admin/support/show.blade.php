@extends('admin.layouts.app')

@section('title', 'Ticket #' . $ticket->id . ' - ' . $ticket->subject)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Ticket #{{ $ticket->id }}: {{ $ticket->subject }}</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.support.tickets') }}" class="text-muted">Tickets</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">#{{ $ticket->id }}</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.support.tickets') }}" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Tickets
  </a>
</div>

<div class="row">
  <!-- Left Column: Messages Transcript -->
  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-dark">
          <div>
            <h4 class="card-title text-white mb-1">Conversation Transcript</h4>
            <span class="badge bg-outline-info">{{ $ticket->channel }}</span>
          </div>
          @if(!empty($ticket->order_id))
            <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="btn btn-sm btn-outline-primary">
              <i class="mdi mdi-cart"></i> Order #{{ $ticket->order_id }}
            </a>
          @endif
        </div>

        @if(!empty($ticket->ai_summary))
          <div class="alert alert-info mb-4">
            <h6 class="alert-heading text-white mb-1"><i class="mdi mdi-robot me-1"></i> AI Conversation Summary</h6>
            <p class="mb-0 text-light small">{{ $ticket->ai_summary }}</p>
          </div>
        @endif

        <div class="chat-container mb-4" style="max-height: 400px; overflow-y: auto;">
          @forelse($ticket->messages ?? [] as $msg)
            <div class="p-3 rounded mb-3 {{ $msg->sender === 'Customer' ? 'bg-dark border border-secondary' : ($msg->sender === 'AI Assistant' ? 'bg-gray-dark' : 'bg-primary text-white') }}">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong class="{{ $msg->sender === 'Customer' ? 'text-info' : 'text-success' }}">{{ $msg->sender }}</strong>
                <small class="text-muted">{{ $msg->time }}</small>
              </div>
              <p class="mb-0 text-light">{{ $msg->text }}</p>
            </div>
          @empty
            <p class="text-muted text-center py-3">No message turns logged yet.</p>
          @endforelse
        </div>

        <form action="{{ route('admin.support.tickets.status.update', $ticket->id) }}" method="POST">
          @csrf
          @method('PATCH')

          <div class="form-group mb-3">
            <label for="response_message" class="form-label text-light">Agent Reply to Customer</label>
            <textarea name="response_message" id="response_message" class="form-control text-white" rows="3" placeholder="Type your response to the customer..."></textarea>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <label for="status" class="text-muted small mb-0">Update Status:</label>
              <select name="status" id="status" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 140px;">
                <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success">
              <i class="mdi mdi-send me-1"></i> Send Reply & Update
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Right Column: Customer Info & Quick Refund -->
  <div class="col-lg-4">
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="text-white mb-3"><i class="mdi mdi-account text-info me-1"></i> Customer Profile</h5>
        <p class="text-light font-weight-bold mb-1">{{ $ticket->customer_name }}</p>
        <p class="text-muted small mb-1">{{ $ticket->customer_email ?? '-' }}</p>
        <p class="text-muted small mb-3">{{ $ticket->customer_phone ?? '-' }}</p>

        <h6 class="text-white mb-2">Ticket Info</h6>
        <p class="text-light small mb-1">State: <span class="badge bg-warning">{{ ucfirst($ticket->status) }}</span></p>
        <p class="text-muted small mb-0">Created: {{ $ticket->created_at }}</p>
      </div>
    </div>

    <!-- Quick Compensation Action -->
    <div class="card">
      <div class="card-body">
        <h5 class="text-white mb-2"><i class="mdi mdi-cash-refund text-danger me-1"></i> Issue Customer Refund</h5>
        <p class="text-muted small mb-3">Compensate for damaged, missing items or delivery delay.</p>

        <a href="{{ route('admin.support.refunds') }}" class="btn btn-outline-danger w-100">
          Open Compensation Form
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
