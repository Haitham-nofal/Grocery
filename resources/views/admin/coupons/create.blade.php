@extends('admin.layouts.app')

@section('title', 'Create Discount Coupon')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Create Promotional Coupon</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.coupons.index') }}" class="text-muted">Coupons</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Create</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-6 mx-auto">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">Coupon Specifications</h4>

        <form action="{{ route('admin.coupons.store') }}" method="POST">
          @csrf

          <div class="form-group mb-3">
            <label for="code" class="form-label text-light">Coupon Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white text-uppercase @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" placeholder="e.g. FLASH25" required>
            @error('code')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label for="discount_type" class="form-label text-light">Discount Type <span class="text-danger">*</span></label>
                <select class="form-select bg-dark text-white border-secondary @error('discount_type') is-invalid @enderror" id="discount_type" name="discount_type" required>
                  <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                  <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                </select>
                @error('discount_type')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="discount_value" class="form-label text-light">Benefit Value <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control text-white @error('discount_value') is-invalid @enderror" id="discount_value" name="discount_value" value="{{ old('discount_value') }}" placeholder="e.g., 15" required>
                @error('discount_value')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group mb-4">
            <label for="expires_at" class="form-label text-light">Expiration Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control text-white @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at" value="{{ old('expires_at', now()->addMonth()->format('Y-m-d')) }}" required>
            @error('expires_at')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-dark">Cancel</a>
            <button type="submit" class="btn btn-success px-4">
              <i class="mdi mdi-check-circle me-1"></i> Save Coupon
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
