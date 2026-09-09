@extends('admin.layouts.app')

@section('title', 'Tax & Invoicing Settings')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Tax & VAT Configuration</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.settings.general') }}" class="text-muted">Settings</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Taxation</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-4">Statutory Tax Identification</h4>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Tax Reg. Number</label>
        <input type="text" class="form-control text-white" value="{{ $settings['tax_registration_number'] }}" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">Applicable Standard VAT %</label>
        <input type="text" class="form-control text-white" value="{{ $settings['tax_percentage'] }}%" readonly>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label text-light">VAT Status</label>
        <div>
          <span class="badge bg-success">Active & Enabled on Checkouts</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
