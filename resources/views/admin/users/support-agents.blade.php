@extends('admin.layouts.app')

@section('title', 'Customer Support Agents')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Customer Support Agents</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Support Agents</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAgentModal">
      <i class="mdi mdi-account-plus me-1"></i> Add Support Agent
    </button>
    <a href="{{ route('admin.support.handoffs') }}" class="btn btn-outline-warning">
      <i class="mdi mdi-account-switch me-1"></i> Human Handoff Queue
    </a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Live Helpdesk Specialists</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Agent Name</th>
            <th>Contact</th>
            <th>Department</th>
            <th>Shift</th>
            <th>Capacity</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
            @php $profile = $user->supportProfile; @endphp
            <tr>
              <td class="text-white font-weight-bold">
                <div class="d-flex align-items-center">
                  <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center me-2" style="width: 34px; height: 34px; border: 1px solid #0090e7;">
                    <i class="mdi mdi-headset text-info"></i>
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
                <span class="badge bg-info text-capitalize">{{ $profile->department ?? 'General' }}</span>
                @if($profile?->internal_extension)
                  <br><small class="text-muted font-monospace">{{ $profile->internal_extension }}</small>
                @endif
              </td>
              <td>
                <span class="text-light small">
                  {{ $profile->shift_start ? substr($profile->shift_start, 0, 5) : '09:00' }} - {{ $profile->shift_end ? substr($profile->shift_end, 0, 5) : '17:00' }}
                </span>
              </td>
              <td>
                <span class="text-white font-weight-bold">{{ $profile->max_concurrent_chats ?? 4 }}</span>
                <small class="text-muted">chats</small>
              </td>
              <td>
                @php
                  $status = $profile->status ?? 'offline';
                  $badgeClass = match($status) {
                    'available' => 'bg-success',
                    'busy' => 'bg-warning',
                    'away' => 'bg-secondary',
                    default => 'bg-dark text-muted'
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
              <td colspan="7" class="text-center text-muted py-4">No support agents found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Support Agent Modal -->
<div class="modal fade" id="addAgentModal" tabindex="-1" aria-labelledby="addAgentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-white border-secondary">
      <div class="modal-header border-secondary">
        <h5 class="modal-title font-weight-bold" id="addAgentModalLabel">
          <i class="mdi mdi-headset text-info me-2"></i> Register New Customer Support Agent
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.users.support-agents.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label text-light">Full Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control text-white bg-dark border-secondary" required placeholder="e.g. Mariam Ezzat">
            </div>
            <div class="col-md-6">
              <label class="form-label text-light">Email Address <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control text-white bg-dark border-secondary" required placeholder="mariam.support@grocery.test">
            </div>
            <div class="col-md-6">
              <label class="form-label text-light">Phone Number <span class="text-danger">*</span></label>
              <input type="text" name="phone" class="form-control text-white bg-dark border-secondary" required placeholder="01012345678">
            </div>
            <div class="col-md-6">
              <label class="form-label text-light">Account Password <span class="text-danger">*</span></label>
              <input type="password" name="password" class="form-control text-white bg-dark border-secondary" required minlength="6" placeholder="At least 6 characters">
            </div>

            <hr class="border-secondary my-2">

            <div class="col-md-4">
              <label class="form-label text-light">Department <span class="text-danger">*</span></label>
              <select name="department" class="form-select text-white bg-dark border-secondary" required>
                <option value="general">General Support</option>
                <option value="complaints">Complaints & Escalations</option>
                <option value="orders">Orders & Delivery</option>
                <option value="billing">Billing & Refunds</option>
                <option value="technical">Technical Support</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Internal Extension</label>
              <input type="text" name="internal_extension" class="form-control text-white bg-dark border-secondary" placeholder="e.g. EXT-205">
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Max Concurrent Chats</label>
              <input type="number" name="max_concurrent_chats" class="form-control text-white bg-dark border-secondary" value="4" min="1" max="20">
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Shift Start</label>
              <input type="time" name="shift_start" class="form-control text-white bg-dark border-secondary" value="09:00">
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Shift End</label>
              <input type="time" name="shift_end" class="form-control text-white bg-dark border-secondary" value="17:00">
            </div>
            <div class="col-md-4">
              <label class="form-label text-light">Initial Status</label>
              <select name="status" class="form-select text-white bg-dark border-secondary">
                <option value="available">Available</option>
                <option value="busy">Busy</option>
                <option value="away">Away</option>
                <option value="offline">Offline</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer border-secondary">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-info"><i class="mdi mdi-check me-1"></i> Save Support Agent</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

