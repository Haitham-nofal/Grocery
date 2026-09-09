@extends('admin.layouts.app')

@section('title', 'User Profile - ' . $user->name)

@php
  $roleKey = strtolower($user->role->name ?? $user->role_name ?? 'customer');
  $roleBadge = match($roleKey) {
      'delivery_partner' => 'bg-warning text-dark',
      'support_agent' => 'bg-info text-white',
      'admin' => 'bg-danger text-white',
      default => 'bg-success text-white'
  };
  $roleTitle = match($roleKey) {
      'delivery_partner' => 'Delivery Partner / Courier',
      'support_agent' => 'Customer Support Agent',
      'admin' => 'System Administrator',
      default => 'Customer'
  };
@endphp

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">
      User: {{ $user->name }}
      <span class="badge {{ $roleBadge }} fs-6 ms-2">{{ $roleTitle }}</span>
    </h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Profile #{{ $user->id }}</li>
      </ol>
    </nav>
  </div>
  <div>
    @if($roleKey === 'delivery_partner')
      <a href="{{ route('admin.users.delivery-partners') }}" class="btn btn-outline-warning me-2">
        <i class="mdi mdi-moped me-1"></i> Fleet List
      </a>
    @elseif($roleKey === 'support_agent')
      <a href="{{ route('admin.users.support-agents') }}" class="btn btn-outline-info me-2">
        <i class="mdi mdi-headset me-1"></i> Agents List
      </a>
    @endif
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
      <i class="mdi mdi-arrow-left me-1"></i> Back to Users
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
    <i class="mdi mdi-alert-circle me-1"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="row">
  {{-- Left Column: User Identity Card --}}
  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body text-center">
        <div class="rounded-circle bg-dark d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; border: 2px solid {{ $roleKey === 'delivery_partner' ? '#ffab00' : ($roleKey === 'support_agent' ? '#0090e7' : '#00d25b') }};">
          <span class="display-4 font-weight-bold {{ $roleKey === 'delivery_partner' ? 'text-warning' : ($roleKey === 'support_agent' ? 'text-info' : 'text-success') }}">
            {{ strtoupper(substr($user->name, 0, 1)) }}
          </span>
        </div>
        <h4 class="text-white font-weight-bold mb-1">{{ $user->name }}</h4>
        <span class="badge {{ $roleBadge }} mb-3">{{ $roleTitle }}</span>

        {{-- Dynamic Stats Box Based on Role --}}
        <div class="d-flex justify-content-around py-3 border-top border-bottom border-dark">
          @if($roleKey === 'customer')
            <div>
              <h5 class="text-muted mb-0">Total Orders</h5>
              <h4 class="text-white font-weight-bold mt-1">{{ $user->orders_count ?? 0 }}</h4>
            </div>
            <div>
              <h5 class="text-muted mb-0">Total Spent</h5>
              <h4 class="text-success font-weight-bold mt-1">${{ number_format($user->total_spent ?? 0, 2) }}</h4>
            </div>
          @elseif($roleKey === 'delivery_partner')
            @php $profile = $user->deliveryProfile; @endphp
            <div>
              <h5 class="text-muted mb-0">Completed Trips</h5>
              <h4 class="text-white font-weight-bold mt-1">{{ $profile->completed_trips ?? 0 }}</h4>
            </div>
            <div>
              <h5 class="text-muted mb-0">Driver Rating</h5>
              <h4 class="text-warning font-weight-bold mt-1"><i class="mdi mdi-star"></i> {{ number_format($profile->rating ?? 5.0, 2) }}</h4>
            </div>
          @elseif($roleKey === 'support_agent')
            @php $profile = $user->supportProfile; @endphp
            <div>
              <h5 class="text-muted mb-0">Max Capacity</h5>
              <h4 class="text-white font-weight-bold mt-1">{{ $profile->max_concurrent_chats ?? 4 }} <small class="text-muted fs-6">chats</small></h4>
            </div>
            <div>
              <h5 class="text-muted mb-0">Department</h5>
              <h5 class="text-info font-weight-bold mt-2 text-capitalize">{{ $profile->department ?? 'General' }}</h5>
            </div>
          @else
            <div>
              <h5 class="text-muted mb-0">Role</h5>
              <h4 class="text-danger font-weight-bold mt-1">Admin</h4>
            </div>
            <div>
              <h5 class="text-muted mb-0">MFA Status</h5>
              <h4 class="text-white font-weight-bold mt-1">{{ $user->mfa_enabled ? 'Active' : 'Disabled' }}</h4>
            </div>
          @endif
        </div>

        {{-- Contact Details --}}
        <div class="text-start mt-3">
          <p class="text-light mb-2"><i class="mdi mdi-email text-muted me-2"></i> {{ $user->email }}</p>
          <p class="text-light mb-2"><i class="mdi mdi-phone text-muted me-2"></i> {{ $user->phone ?? 'Not provided' }}</p>
          <p class="text-muted small mb-0"><i class="mdi mdi-calendar text-muted me-2"></i> Joined: {{ $user->created_at ? $user->created_at->format('M d, Y') : 'Registered' }}</p>
        </div>

        {{-- Assign / Change Role --}}
        <div class="mt-4 pt-3 border-top border-dark text-start">
          <label class="text-white small font-weight-bold mb-2 d-block">
            <i class="mdi mdi-shield-account text-warning me-1"></i> Assign / Change Role
          </label>
          <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="input-group input-group-sm">
              <select name="role_id" class="form-select bg-dark text-white border-secondary">
                @foreach($roles ?? [] as $r)
                  <option value="{{ $r->id }}" {{ $user->hasRole($r->name) ? 'selected' : '' }}>
                    {{ ucwords(str_replace('_', ' ', $r->name)) }}
                  </option>
                @endforeach
              </select>
              <button type="submit" class="btn btn-primary">
                <i class="mdi mdi-check"></i> Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- Right Column: Dynamic Role-Specific Body --}}
  <div class="col-md-8 grid-margin">

    {{-- 1. CUSTOMER SPECIFIC VIEW --}}
    @if($roleKey === 'customer')
      <div class="card mb-4">
        <div class="card-body">
          <h4 class="card-title text-white mb-3"><i class="mdi mdi-map-marker-multiple text-success me-2"></i> Saved Delivery Addresses</h4>
          <div class="list-wrapper">
            @forelse($user->addresses ?? [] as $addr)
              <div class="p-3 bg-dark rounded border border-secondary mb-2 d-flex justify-content-between align-items-center">
                <div>
                  <span class="badge bg-primary me-2">{{ $addr->type ?? 'Address' }}</span>
                  <span class="text-light">{{ $addr->street ?? $addr->address ?? '-' }}</span>
                </div>
                @if(!empty($addr->is_default))
                  <span class="badge bg-success">Default</span>
                @endif
              </div>
            @empty
              <p class="text-muted mb-0">No addresses saved on file.</p>
            @endforelse
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h4 class="card-title text-white mb-3"><i class="mdi mdi-cart text-success me-2"></i> Recent Orders History</h4>
          <div class="table-responsive">
            <table class="table table-bordered border-dark">
              <thead>
                <tr>
                  <th>Order #</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($user->recent_orders ?? [] as $ord)
                  <tr>
                    <td><a href="{{ route('admin.orders.show', $ord->id) }}" class="text-info font-weight-bold">#{{ $ord->id }}</a></td>
                    <td class="text-white font-weight-bold">${{ number_format($ord->total ?? 0, 2) }}</td>
                    <td><span class="badge bg-info">{{ ucfirst($ord->status ?? 'processing') }}</span></td>
                    <td class="text-muted">{{ $ord->date ?? ($ord->created_at ? $ord->created_at->format('Y-m-d') : 'Recent') }}</td>
                    <td>
                      <a href="{{ route('admin.orders.show', $ord->id) }}" class="btn btn-sm btn-outline-light">View</a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center text-muted py-3">No orders recorded for this customer.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

    {{-- 2. DELIVERY PARTNER SPECIFIC VIEW --}}
    @elseif($roleKey === 'delivery_partner')
      @php $profile = $user->deliveryProfile; @endphp
      <div class="card mb-4">
        <div class="card-body">
          <h4 class="card-title text-white mb-3"><i class="mdi mdi-moped text-warning me-2"></i> Fleet Courier Profile Details</h4>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <small class="text-muted d-block mb-1">Vehicle Type & Plate</small>
                <div class="d-flex align-items-center justify-content-between">
                  <span class="text-white font-weight-bold text-capitalize fs-6">{{ $profile->vehicle_type ?? 'N/A' }}</span>
                  <span class="badge bg-secondary font-monospace">{{ $profile->vehicle_plate_number ?? 'No Plate' }}</span>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <small class="text-muted d-block mb-1">Availability Status</small>
                @php
                  $status = $profile->availability_status ?? 'offline';
                  $badgeClass = match($status) {
                    'available' => 'bg-success',
                    'busy' => 'bg-warning',
                    default => 'bg-secondary'
                  };
                @endphp
                <span class="badge {{ $badgeClass }} text-capitalize fs-6">{{ $status }}</span>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <small class="text-muted d-block mb-1">Assigned Zone</small>
                <span class="text-white font-weight-bold">{{ $profile->current_zone ?? 'All Zones / Central Hub' }}</span>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <small class="text-muted d-block mb-1">Driver License / National ID</small>
                <span class="text-white font-monospace">{{ $profile->license_number ?? 'DL-Pending' }}</span>
                <br><small class="text-muted font-monospace">NID: {{ $profile->national_id ?? 'N/A' }}</small>
              </div>
            </div>
            @if($profile && $profile->current_lat && $profile->current_lng)
              <div class="col-12">
                <div class="p-3 bg-dark rounded border border-secondary d-flex justify-content-between align-items-center">
                  <div>
                    <small class="text-muted d-block">Live GPS Telemetry</small>
                    <span class="text-light font-monospace">{{ $profile->current_lat }}, {{ $profile->current_lng }}</span>
                  </div>
                  <a href="https://www.google.com/maps?q={{ $profile->current_lat }},{{ $profile->current_lng }}" target="_blank" class="btn btn-sm btn-outline-warning">
                    <i class="mdi mdi-map-marker-radius me-1"></i> Live Map
                  </a>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h4 class="card-title text-white mb-3"><i class="mdi mdi-truck-delivery text-warning me-2"></i> Recent Deliveries & Assignments</h4>
          <div class="table-responsive">
            <table class="table table-bordered border-dark">
              <thead>
                <tr>
                  <th>Delivery #</th>
                  <th>Order #</th>
                  <th>Service Type</th>
                  <th>Status</th>
                  <th>ETA</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($user->recent_deliveries ?? [] as $del)
                  <tr>
                    <td><span class="text-light font-weight-bold">#{{ $del->id }}</span></td>
                    <td>
                      @if($del->order)
                        <a href="{{ route('admin.orders.show', $del->order_id) }}" class="text-info font-weight-bold">#{{ $del->order_id }}</a>
                      @else
                        <span class="text-muted">#{{ $del->order_id }}</span>
                      @endif
                    </td>
                    <td><span class="badge bg-secondary text-uppercase">{{ $del->type ?? 'Standard' }}</span></td>
                    <td>
                      @php
                        $delBadge = match($del->status) {
                          'delivered' => 'bg-success',
                          'on_the_way' => 'bg-warning',
                          'picked_up' => 'bg-info',
                          default => 'bg-secondary'
                        };
                      @endphp
                      <span class="badge {{ $delBadge }}">{{ ucfirst(str_replace('_', ' ', $del->status ?? 'assigned')) }}</span>
                    </td>
                    <td class="text-muted">{{ $del->eta ? $del->eta->format('H:i A') : 'N/A' }}</td>
                    <td>
                      @if($del->order_id)
                        <a href="{{ route('admin.orders.show', $del->order_id) }}" class="btn btn-sm btn-outline-light">Order</a>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-3">No active or past deliveries assigned yet.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

    {{-- 3. SUPPORT AGENT SPECIFIC VIEW --}}
    @elseif($roleKey === 'support_agent')
      @php $profile = $user->supportProfile; @endphp
      <div class="card mb-4">
        <div class="card-body">
          <h4 class="card-title text-white mb-3"><i class="mdi mdi-headset text-info me-2"></i> Support Agent Desk Details</h4>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <small class="text-muted d-block mb-1">Helpdesk Department</small>
                <span class="badge bg-info text-capitalize fs-6">{{ $profile->department ?? 'General Support' }}</span>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <small class="text-muted d-block mb-1">Internal Extension</small>
                <span class="text-white font-monospace font-weight-bold fs-6">{{ $profile->internal_extension ?? 'EXT-None' }}</span>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <small class="text-muted d-block mb-1">Shift Schedule</small>
                <span class="text-light font-weight-bold">
                  {{ $profile->shift_start ? substr($profile->shift_start, 0, 5) : '09:00' }} - {{ $profile->shift_end ? substr($profile->shift_end, 0, 5) : '17:00' }}
                </span>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <small class="text-muted d-block mb-1">Agent Status</small>
                @php
                  $status = $profile->status ?? 'offline';
                  $badgeClass = match($status) {
                    'available' => 'bg-success',
                    'busy' => 'bg-warning',
                    'away' => 'bg-secondary',
                    default => 'bg-dark text-muted'
                  };
                @endphp
                <span class="badge {{ $badgeClass }} text-capitalize fs-6">{{ $status }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h4 class="card-title text-white mb-3"><i class="mdi mdi-ticket text-info me-2"></i> Handled Support Tickets</h4>
          <div class="table-responsive">
            <table class="table table-bordered border-dark">
              <thead>
                <tr>
                  <th>Ticket #</th>
                  <th>Subject</th>
                  <th>Channel</th>
                  <th>Status</th>
                  <th>Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($user->recent_tickets ?? [] as $ticket)
                  <tr>
                    <td><span class="text-info font-weight-bold">#{{ $ticket->id }}</span></td>
                    <td class="text-white">{{ $ticket->subject ?? 'Inquiry' }}</td>
                    <td><span class="badge bg-secondary text-capitalize">{{ $ticket->channel ?? 'Chat' }}</span></td>
                    <td>
                      @php
                        $tBadge = match($ticket->status) {
                          'resolved' => 'bg-success',
                          'in_progress' => 'bg-warning',
                          'closed' => 'bg-secondary',
                          default => 'bg-danger'
                        };
                      @endphp
                      <span class="badge {{ $tBadge }}">{{ ucfirst($ticket->status ?? 'open') }}</span>
                    </td>
                    <td class="text-muted">{{ $ticket->created_at ? $ticket->created_at->format('Y-m-d') : 'Recent' }}</td>
                    <td>
                      <a href="{{ route('admin.support.tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-info">View</a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-3">No support tickets assigned to this specialist.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

    {{-- 4. ADMINISTRATOR VIEW --}}
    @else
      <div class="card">
        <div class="card-body">
          <h4 class="card-title text-white mb-3"><i class="mdi mdi-shield-account text-danger me-2"></i> System Administrator Privileges</h4>
          <p class="text-muted">This user possesses full root management privileges across all Grocery+ operational modules.</p>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <span class="text-white font-weight-bold d-block"><i class="mdi mdi-check-circle text-success me-1"></i> Catalog & Inventory</span>
                <small class="text-muted">Full read/write on products, pricing, categories.</small>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <span class="text-white font-weight-bold d-block"><i class="mdi mdi-check-circle text-success me-1"></i> Fleet & Logistics</span>
                <small class="text-muted">Dispatch, partner assignment, and SLA monitors.</small>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <span class="text-white font-weight-bold d-block"><i class="mdi mdi-check-circle text-success me-1"></i> User Administration</span>
                <small class="text-muted">Manage all customers, couriers, and support specialists.</small>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="p-3 bg-dark rounded border border-secondary">
                <span class="text-white font-weight-bold d-block"><i class="mdi mdi-check-circle text-success me-1"></i> Finance & BI Reports</span>
                <small class="text-muted">Sales KPIs, order metrics, and store configurations.</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif

  </div>
</div>
@endsection

