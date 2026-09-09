@extends('admin.layouts.app')

@section('title', 'SMS Gateway Settings')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">SMS Gateway & OTP Templates</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.settings.general') }}" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">SMS</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Telephony & SMS Delivery Provider</h4>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">SMS Provider Gateway</label>
        <input type="text" class="form-control text-white" value="{{ $settings['sms_provider'] }}" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Masked Sender ID</label>
        <input type="text" class="form-control text-white font-monospace" value="{{ $settings['sender_id'] }}" readonly>
      </div>
      <div class="col-md-12 mb-3">
        <label class="form-label text-light">Default OTP SMS Template</label>
        <textarea class="form-control text-white" rows="2" readonly>{{ $settings['otp_template'] }}</textarea>
      </div>
    </div>
  </div>
</div>
@endsection
