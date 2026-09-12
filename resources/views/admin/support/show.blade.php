@extends('admin.layouts.app')

@section('title', 'Ticket #' . $ticket->id . ' - ' . $ticket->subject)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h3 class="page-title text-white font-weight-bold">
      Ticket #{{ $ticket->id }}: {{ $ticket->subject }}
    </h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.support.tickets') }}" class="text-muted">Tickets</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">#{{ $ticket->id }}</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.support.tickets') }}" class="btn btn-outline-secondary">
      <i class="mdi mdi-arrow-left me-1"></i> Back to Tickets
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@php
  $slaInfo = $ticket->sla_status ?? ['status' => 'no_sla', 'label' => 'No SLA', 'badge' => 'bg-secondary'];
  $isBreached = $ticket->isSlaBreached();
  $priorityBadge = match($ticket->priority ?? 'medium') {
    'urgent' => 'bg-danger',
    'high' => 'bg-warning text-dark',
    'low' => 'bg-secondary',
    default => 'bg-primary'
  };
@endphp

@if($isBreached)
  <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
    <i class="mdi mdi-alert-octagon fs-3 me-3"></i>
    <div>
      <h6 class="alert-heading text-white font-weight-bold mb-1">SLA Resolution Target Breached!</h6>
      <p class="mb-0 small text-light">This ticket has exceeded its target response deadline. Immediate agent resolution or supervisor escalation is required.</p>
    </div>
  </div>
@endif

<div class="row">
  <!-- Left Column: Live Message Thread & Reply Box -->
  <div class="col-lg-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2">
            <h4 class="card-title text-white mb-0">Direct Customer Thread</h4>
            <span class="badge {{ $priorityBadge }}">{{ ucfirst($ticket->priority ?? 'Medium') }}</span>
            <span class="badge {{ $slaInfo['badge'] }}">{{ $slaInfo['label'] }}</span>
          </div>
          @if(!empty($ticket->order_id))
            <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="btn btn-sm btn-outline-primary">
              <i class="mdi mdi-cart"></i> Order #{{ $ticket->order_id }}
            </a>
          @endif
        </div>

        <!-- Conversation Messages History -->
        <div class="chat-container mb-4 p-3 bg-dark rounded border border-secondary" style="max-height: 480px; overflow-y: auto;">
          @forelse($ticket->messages ?? [] as $msg)
            @php
              $isCustomer = ($msg->sender_type ?? '') === 'customer';
              $senderName = $isCustomer ? ($msg->user->name ?? $ticket->user->name ?? 'Customer') : ($msg->user->name ?? 'Support Agent');
            @endphp
            <div class="p-3 rounded mb-3 {{ $isCustomer ? 'bg-secondary text-white ms-0 me-5' : 'bg-primary text-white ms-5 me-0' }}">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <div>
                  <i class="mdi {{ $isCustomer ? 'mdi-account' : 'mdi-headset' }} me-1"></i>
                  <strong>{{ $senderName }}</strong>
                  <span class="badge {{ $isCustomer ? 'bg-dark' : 'bg-success' }} ms-1" style="font-size: 10px;">
                    {{ $isCustomer ? 'Customer' : 'Support Agent' }}
                  </span>
                </div>
                <small class="text-light opacity-75">
                  {{ $msg->created_at ? $msg->created_at->format('M d, H:i') : '' }}
                </small>
              </div>
              <p class="mb-0 text-white" style="white-space: pre-wrap;">{{ $msg->message }}</p>
            </div>
          @empty
            <div class="text-center text-muted py-4">
              <i class="mdi mdi-message-text-outline fs-2 d-block mb-1"></i>
              No messages logged in this ticket thread yet.
            </div>
          @endforelse
        </div>

        <!-- Reply Form -->
        <form action="{{ route('admin.support.tickets.reply', $ticket->id) }}" method="POST">
          @csrf

          <div class="form-group mb-3">
            <label for="message" class="form-label text-light font-weight-bold">
              <i class="mdi mdi-reply me-1"></i> Send Reply to Customer
            </label>
            <textarea name="message" id="message" class="form-control text-white bg-dark border-secondary @error('message') is-invalid @enderror" rows="4" placeholder="Write your direct response to the customer here..." required>{{ old('message') }}</textarea>
            @error('message')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <label for="reply_status" class="text-muted small mb-0">Status After Reply:</label>
              <select name="status" id="reply_status" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 150px;">
                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Mark Resolved</option>
                <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Mark Closed</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-icon-text">
              <i class="mdi mdi-send btn-icon-prepend"></i> Send Reply
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Right Column: Customer Info, SLA, Assignment, Escalation -->
  <div class="col-lg-4">
    <!-- Customer Profile Card -->
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="text-white mb-3">
          <i class="mdi mdi-account text-info me-1"></i> Customer Profile
        </h5>
        <h6 class="text-light font-weight-bold mb-1">{{ $ticket->user->name ?? $ticket->customer_name ?? 'Customer' }}</h6>
        <p class="text-muted small mb-2">{{ $ticket->user->email ?? '-' }}</p>
        
        @if(!empty($ticket->user->phone))
          <div class="p-2 bg-dark rounded border border-secondary mb-3 d-flex justify-content-between align-items-center">
            <span class="text-white small"><i class="mdi mdi-phone me-1 text-success"></i> {{ $ticket->user->phone }}</span>
            <a href="tel:{{ $ticket->user->phone }}" class="btn btn-sm btn-outline-success py-0 px-2" title="Call customer directly">
              <i class="mdi mdi-phone-outgoing"></i> Call
            </a>
          </div>
        @endif

        <h6 class="text-white mb-2 pt-2 border-top border-secondary">Ticket Info</h6>
        <div class="d-flex justify-content-between small text-muted mb-1">
          <span>Current State:</span>
          <span class="text-white font-weight-bold">{{ ucfirst(str_replace('_', ' ', $ticket->status ?? 'open')) }}</span>
        </div>
        <div class="d-flex justify-content-between small text-muted mb-1">
          <span>Priority:</span>
          <span class="text-white font-weight-bold">{{ ucfirst($ticket->priority ?? 'medium') }}</span>
        </div>
        <div class="d-flex justify-content-between small text-muted mb-1">
          <span>SLA Target:</span>
          <span class="text-white">{{ $ticket->sla_due_at ? $ticket->sla_due_at->format('M d, H:i') : 'None' }}</span>
        </div>
        <div class="d-flex justify-content-between small text-muted mb-0">
          <span>Opened At:</span>
          <span class="text-white">{{ $ticket->created_at ? $ticket->created_at->format('M d, H:i') : '-' }}</span>
        </div>
      </div>
    </div>

    <!-- Agent Assignment Card -->
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="text-white mb-3">
          <i class="mdi mdi-account-switch text-warning me-1"></i> Assign Support Agent
        </h5>
        <form action="{{ route('admin.support.tickets.assign', $ticket->id) }}" method="POST">
          @csrf
          @method('PATCH')

          <div class="mb-3">
            <select name="agent_id" class="form-select bg-dark text-white border-secondary">
              <option value="">-- Unassigned --</option>
              @foreach($agents ?? [] as $agent)
                <option value="{{ $agent->id }}" {{ $ticket->assigned_to == $agent->id ? 'selected' : '' }}>
                  {{ $agent->name }}
                </option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="btn btn-outline-warning btn-sm w-100">
            <i class="mdi mdi-check me-1"></i> Update Assigned Agent
          </button>
        </form>
      </div>
    </div>

    <!-- Escalation & Direct Actions Card -->
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="text-white mb-3">
          <i class="mdi mdi-alert-circle text-danger me-1"></i> Escalation Workflow
        </h5>
        <p class="text-muted small mb-3">
          Escalate this ticket to Operations Management with urgent SLA priority if unresolved or upon customer request.
        </p>

        @if($ticket->status === 'escalated')
          <div class="alert alert-warning py-2 mb-0 small">
            <i class="mdi mdi-check-circle me-1"></i> This ticket is currently <strong>Escalated</strong>.
          </div>
        @else
          <form action="{{ route('admin.support.tickets.escalate', $ticket->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to escalate this ticket to Operations Manager?');">
            @csrf
            @method('PATCH')
            <input type="hidden" name="reason" value="Escalated from ticket details by support agent.">
            <button type="submit" class="btn btn-danger btn-sm w-100">
              <i class="mdi mdi-arrow-up-bold-circle-outline me-1"></i> Escalate Issue to Manager
            </button>
          </form>
        @endif
      </div>
    </div>

    <!-- Quick Compensation Action -->
    <div class="card">
      <div class="card-body">
        <h5 class="text-white mb-2">
          <i class="mdi mdi-cash-refund text-success me-1"></i> Issue Customer Refund
        </h5>
        <p class="text-muted small mb-3">Compensate for damaged, missing items or delivery delay.</p>
        <a href="{{ route('admin.support.refunds') }}" class="btn btn-outline-success w-100">
          Open Compensation Form
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
