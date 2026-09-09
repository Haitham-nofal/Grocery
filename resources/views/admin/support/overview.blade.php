@extends('admin.layouts.app')

@section('title', 'Support & AI Operations')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Support & AI Agent Operations</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Support</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.support.handoffs') }}" class="btn btn-warning btn-icon-text">
      <i class="mdi mdi-account-switch btn-icon-prepend"></i> Human Handoffs ({{ $overview['ai_handoffs_waiting'] }})
    </a>
    <a href="{{ route('admin.support.ai') }}" class="btn btn-outline-info">
      <i class="mdi mdi-robot me-1"></i> AI Conversation Logs
    </a>
  </div>
</div>

<!-- Support KPI Cards -->
<div class="row">
  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Open Helpdesk Tickets</h6>
        <h2 class="text-white font-weight-bold mb-0 mt-2">{{ $overview['open_tickets'] }}</h2>
        <span class="text-info small">Active queue</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">AI Bot Resolution Rate</h6>
        <h2 class="text-success font-weight-bold mb-0 mt-2">{{ $overview['bot_resolution_rate'] }}</h2>
        <span class="text-muted small">Resolved without human escalation</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">Pending Agent Escalations</h6>
        <h2 class="text-warning font-weight-bold mb-0 mt-2">{{ $overview['ai_handoffs_waiting'] }}</h2>
        <span class="text-warning small"><i class="mdi mdi-clock-alert-outline"></i> Requires attention</span>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h6 class="text-muted font-weight-normal">CSAT Customer Score</h6>
        <h2 class="text-primary font-weight-bold mb-0 mt-2">{{ $overview['customer_csat'] }} / 5.0</h2>
        <span class="text-warning small"><i class="mdi mdi-star"></i> Excellent ratings</span>
      </div>
    </div>
  </div>
</div>

<!-- Human Handoffs Queue Preview -->
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title text-white mb-0">Urgent AI Handoff Queue</h4>
      <a href="{{ route('admin.support.handoffs') }}" class="btn btn-sm btn-outline-warning">Full Queue</a>
    </div>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Ticket #</th>
            <th>Customer</th>
            <th>Escalation Summary</th>
            <th>Wait Duration</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($handoffs as $item)
            <tr>
              <td><span class="text-white font-weight-bold">#{{ $item->id }}</span></td>
              <td>
                <span class="text-white">{{ $item->customer_name }}</span>
                <br><small class="text-muted">Order #{{ $item->order_id }}</small>
              </td>
              <td>
                <span class="text-light">{{ $item->reason }}</span>
                <br><small class="text-muted"><i class="mdi mdi-robot"></i> {{ Str::limit($item->ai_summary, 80) }}</small>
              </td>
              <td><span class="badge bg-warning">{{ $item->waiting_time }}</span></td>
              <td class="text-end">
                <a href="{{ route('admin.support.tickets.show', $item->id) }}" class="btn btn-sm btn-success">
                  <i class="mdi mdi-headset"></i> Take Over Chat
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No waiting handoffs in queue. AI Assistant is managing all chats smoothly.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
