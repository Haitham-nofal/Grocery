@extends('admin.layouts.app')

@section('title', 'Add New Product')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Add New Catalog Product</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.catalog.products.index') }}" class="text-muted">Products</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Create</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-8 mx-auto">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">Product Specifications & Inventory</h4>
        
        <form action="{{ route('admin.catalog.products.store') }}" method="POST" class="forms-sample">
          @csrf

          <div class="form-group mb-3">
            <label for="name" class="form-label text-light">Product Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g., Organic Hass Avocados 4pcs" required>
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label for="category_id" class="form-label text-light">Category <span class="text-danger">*</span></label>
                <select class="form-select text-white bg-dark border-secondary @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                  <option value="">Select Category</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                      {{ $cat->name_en ?? $cat->name }}
                    </option>
                  @endforeach
                </select>
                @error('category_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="quantity" class="form-label text-light">Initial Stock Units <span class="text-danger">*</span></label>
                <input type="number" class="form-control text-white @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity', 25) }}" min="0" required>
                @error('quantity')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <div class="form-group">
                <label for="price" class="form-label text-light">Regular Base Price ($) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control text-white @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" placeholder="29.99" required>
                @error('price')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="discount_price" class="form-label text-light">Promotional Sale Price ($)</label>
                <input type="number" step="0.01" class="form-control text-white @error('discount_price') is-invalid @enderror" id="discount_price" name="discount_price" value="{{ old('discount_price') }}" placeholder="Optional sale price">
                @error('discount_price')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group mb-3">
            <label for="image" class="form-label text-light">Image URL</label>
            <input type="url" class="form-control text-white @error('image') is-invalid @enderror" id="image" name="image" value="{{ old('image') }}" placeholder="https://images.unsplash.com/photo-...">
            @error('image')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-3">
            <label for="descreption" class="form-label text-light">Full Product Description</label>
            <textarea class="form-control text-white @error('descreption') is-invalid @enderror" id="descreption" name="descreption" rows="4" placeholder="Detailed product specifications, source, packaging...">{{ old('descreption') }}</textarea>
            @error('descreption')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-4">
            <label for="how_to_use" class="form-label text-light">Storage & Usage Instructions</label>
            <textarea class="form-control text-white @error('how_to_use') is-invalid @enderror" id="how_to_use" name="how_to_use" rows="2" placeholder="Storage instructions, temperature, best before recommendations...">{{ old('how_to_use') }}</textarea>
            @error('how_to_use')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.catalog.products.index') }}" class="btn btn-dark">Cancel</a>
            <button type="submit" class="btn btn-success px-4">
              <i class="mdi mdi-check-circle me-1"></i> Save Product
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
