@extends('admin.layouts.app')

@section('title', 'Notification Settings')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Admin Notifications</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.settings.general') }}" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Notifications</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-8 mx-auto">
    @if(session('success'))
      <div class="alert alert-success mb-4">
        {{ session('success') }}
      </div>
    @endif

    <div class="card mb-4">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">Notification Settings</h4>
        <form action="{{ route('admin.settings.notifications.update') }}" method="POST">
          @csrf

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="out_of_stock_alerts" name="out_of_stock_alerts" value="1" {{ old('out_of_stock_alerts', $settings->out_of_stock_alerts ?? true) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="out_of_stock_alerts">Out Of Stock Alerts</label>
          </div>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="email_notifications" name="email_notifications" value="1" {{ old('email_notifications', $settings->email_notifications ?? true) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="email_notifications">Email Notifications</label>
          </div>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="sms_notifications" name="sms_notifications" value="1" {{ old('sms_notifications', $settings->sms_notifications ?? true) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="sms_notifications">Sms Notifications</label>
          </div>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="push_notifications" name="push_notifications" value="1" {{ old('push_notifications', $settings->push_notifications ?? true) ? 'checked' : '' }}>
            <label class="form-check-label text-light" for="push_notifications">Push Notifications</label>
          </div>

          <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-success px-4 font-weight-bold">Save Notification Preferences</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
