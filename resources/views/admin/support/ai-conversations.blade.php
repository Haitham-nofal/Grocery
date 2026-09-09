@extends('admin.layouts.app')

@section('title', 'AI Conversations History')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">AI Customer Bot Conversations</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.support.overview') }}" class="text-muted">Support</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">AI Logs</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Live Bot Session Audits</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Session Key</th>
            <th>Customer</th>
            <th>Subject / Intent</th>
            <th>Interaction Outcome</th>
            <th>Dialogue Turns</th>
            <th>Timestamp</th>
          </tr>
        </thead>
        <tbody>
          @forelse($conversations as $item)
            <tr>
              <td class="text-muted font-monospace">{{ $item->session_id }}</td>
              <td class="text-white font-weight-bold">{{ $item->customer_name }}</td>
              <td class="text-light">{{ $item->topic }}</td>
              <td>
                @if($item->ai_status === 'escalated_to_human')
                  <span class="badge bg-warning">Escalated to Agent</span>
                @else
                  <span class="badge bg-success">Resolved by AI</span>
                @endif
              </td>
              <td class="text-white">{{ $item->turns_count }} turns</td>
              <td class="text-muted">{{ $item->started_at }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No conversation sessions recorded.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
