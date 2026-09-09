@extends('admin.layouts.app')

@section('title', 'Notification Preferences')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Notification & Dispatch Alerts</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.settings.general') }}" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Notifications</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Operational Event Triggers</h4>
    <form action="{{ route('admin.settings.notifications.update') }}" method="POST">
      @csrf

      <div class="row">
        <div class="col-md-6">
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="order_confirmation" name="order_confirmation" value="1" {{ !empty($settings['order_confirmation']) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="order_confirmation">Instant Customer Order Confirmation</label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="order_shipped" name="order_shipped" value="1" {{ !empty($settings['order_shipped']) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="order_shipped">Order Dispatched & In-Transit Notice</label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="delivery_updates" name="delivery_updates" value="1" {{ !empty($settings['delivery_updates']) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="delivery_updates">Courier Proximity Push Alerts (Live ETA)</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="out_of_stock_alerts" name="out_of_stock_alerts" value="1" {{ !empty($settings['out_of_stock_alerts']) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="out_of_stock_alerts">Manager Low Stock Warning Alerts</label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="sla_warning_alerts" name="sla_warning_alerts" value="1" {{ !empty($settings['sla_warning_alerts']) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="sla_warning_alerts">Delivery SLA Breach Escalations</label>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn btn-success px-4">Save Notification Preferences</button>
      </div>
    </form>
  </div>
</div>
@endsection
