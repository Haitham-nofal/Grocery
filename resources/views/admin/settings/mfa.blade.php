@extends('admin.layouts.app')

@section('title', 'MFA & OTP Settings')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Multi-Factor Authentication (MFA / OTP)</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.settings.general') }}" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">MFA & OTP</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Two-Step Verification Protocol</h4>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">OTP Code Length</label>
        <input type="text" class="form-control text-white" value="{{ $settings['otp_digits'] }} Digits Numeric" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">OTP Expiration Window</label>
        <input type="text" class="form-control text-white" value="{{ $settings['otp_expiry_minutes'] }} Minutes" readonly>
      </div>
      <div class="col-md-12 mb-3">
        <label class="form-label text-light">Supported Dispatch Channels</label>
        <div class="d-flex gap-2">
          @foreach($settings['channels'] as $channel)
            <span class="badge bg-success fs-6"><i class="mdi mdi-check"></i> {{ $channel }}</span>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
