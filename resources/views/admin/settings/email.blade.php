@extends('admin.layouts.app')

@section('title', 'Email Gateway Settings')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Email Gateway & SMTP Settings</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.settings.general') }}" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Email</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">SMTP Mailer Configurations</h4>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Mail Driver</label>
        <input type="text" class="form-control text-white" value="{{ $settings['mail_mailer'] }}" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">SMTP Host Server</label>
        <input type="text" class="form-control text-white" value="{{ $settings['mail_host'] }}" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">SMTP Port</label>
        <input type="text" class="form-control text-white" value="{{ $settings['mail_port'] }}" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">System 'From' Address</label>
        <input type="text" class="form-control text-white" value="{{ $settings['mail_from_address'] }} ({{ $settings['mail_from_name'] }})" readonly>
      </div>
    </div>
  </div>
</div>
@endsection
