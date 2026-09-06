@extends('admin.layouts.app')

@section('title', 'Security & Access Policies')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Platform Security & Protection Policies</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.settings.general') }}" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Security</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Authentication & Session Rules</h4>
    <form action="{{ route('admin.settings.security.update') }}" method="POST">
      @csrf

      <div class="row mb-3">
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label text-light">Minimum Password Length</label>
            <input type="number" name="min_password_length" class="form-control text-white" value="{{ $settings['min_password_length'] }}">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label text-light">Inactivity Session Timeout (Minutes)</label>
            <input type="number" name="session_timeout_minutes" class="form-control text-white" value="{{ $settings['session_timeout_minutes'] }}">
          </div>
        </div>
      </div>

      <div class="row mb-4">
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label text-light">Max Failed Attempts Before Lockout</label>
            <input type="number" name="max_login_attempts" class="form-control text-white" value="{{ $settings['max_login_attempts'] }}">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label text-light">Lockout Duration (Minutes)</label>
            <input type="number" name="lockout_minutes" class="form-control text-white" value="{{ $settings['lockout_minutes'] }}">
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success px-4">Update Security Policies</button>
      </div>
    </form>
  </div>
</div>
@endsection
