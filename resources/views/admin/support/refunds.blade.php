@extends('admin.layouts.app')

@section('title', 'Refunds & Customer Compensation')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Refunds & SLA Compensation Management</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.support.overview') }}" class="text-muted">Support</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Refunds</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <!-- Refund Form -->
  <div class="col-lg-5 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Authorize Customer Compensation</h4>
        <p class="text-muted small mb-4">Grant instant store wallet credit or initiate Stripe card refund for damaged or delayed deliveries.</p>

        <form action="{{ route('admin.support.refunds.process') }}" method="POST">
          @csrf

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label for="order_id" class="form-label text-light">Order ID <span class="text-danger">*</span></label>
                <input type="number" class="form-control text-white @error('order_id') is-invalid @enderror" id="order_id" name="order_id" value="{{ old('order_id') }}" placeholder="1032" required>
                @error('order_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="ticket_id" class="form-label text-light">Ticket ID (Opt.)</label>
                <input type="number" class="form-control text-white" id="ticket_id" name="ticket_id" value="{{ old('ticket_id') }}" placeholder="201">
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label for="amount" class="form-label text-light">Amount ($) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control text-white @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" placeholder="18.00" required>
                @error('amount')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="refund_type" class="form-label text-light">Refund Destination <span class="text-danger">*</span></label>
                <select class="form-select bg-dark text-white border-secondary" id="refund_type" name="refund_type" required>
                  <option value="wallet">Customer App Wallet</option>
                  <option value="original_payment">Original Card (Stripe)</option>
                  <option value="voucher">Discount Voucher Code</option>
                </select>
              </div>
            </div>
          </div>

          <div class="form-group mb-4">
            <label for="reason" class="form-label text-light">Audit Reason <span class="text-danger">*</span></label>
            <textarea class="form-control text-white @error('reason') is-invalid @enderror" id="reason" name="reason" rows="3" placeholder="e.g., Missing Hass Avocados in delivered box" required>{{ old('reason') }}</textarea>
            @error('reason')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <button type="submit" class="btn btn-danger w-100 py-2">
            <i class="mdi mdi-cash-refund me-1"></i> Issue Compensation
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Historical Compensation Ledger -->
  <div class="col-lg-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Recent Compensation Disbursals</h4>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Refund #</th>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($refunds as $item)
                <tr>
                  <td class="text-muted">#{{ $item->id }}</td>
                  <td><a href="{{ route('admin.orders.show', $item->order_id) }}" class="text-info font-weight-bold">#{{ $item->order_id }}</a></td>
                  <td class="text-white">{{ $item->customer_name }}</td>
                  <td class="text-danger font-weight-bold">${{ number_format($item->amount, 2) }}</td>
                  <td><span class="badge bg-secondary">{{ ucwords(str_replace('_', ' ', $item->refund_type ?? 'wallet')) }}</span></td>
                  <td><span class="badge bg-success">Disbursed</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">No compensation ledger records.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
