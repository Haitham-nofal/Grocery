@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Edit Product: {{ $product->name }}</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.catalog.products.index') }}" class="text-muted">Products</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Edit #{{ $product->id }}</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-8 mx-auto">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">Edit Product Information</h4>
        
        <form action="{{ route('admin.catalog.products.update', $product->id) }}" method="POST" class="forms-sample">
          @csrf
          @method('PUT')

          <div class="form-group mb-3">
            <label for="name" class="form-label text-light">Product Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>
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
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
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
                <label for="quantity" class="form-label text-light">Stock Units <span class="text-danger">*</span></label>
                <input type="number" class="form-control text-white @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity', $product->quantity ?? $product->stock ?? 0) }}" min="0" required>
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
                <input type="number" step="0.01" class="form-control text-white @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                @error('price')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="discount_price" class="form-label text-light">Promotional Sale Price ($)</label>
                <input type="number" step="0.01" class="form-control text-white @error('discount_price') is-invalid @enderror" id="discount_price" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}">
                @error('discount_price')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="form-group mb-3">
            <label for="image" class="form-label text-light">Image URL</label>
            <input type="url" class="form-control text-white @error('image') is-invalid @enderror" id="image" name="image" value="{{ old('image', $product->image) }}">
            @error('image')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-3">
            <label for="descreption" class="form-label text-light">Full Product Description</label>
            <textarea class="form-control text-white @error('descreption') is-invalid @enderror" id="descreption" name="descreption" rows="4">{{ old('descreption', $product->descreption ?? $product->description) }}</textarea>
            @error('descreption')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-4">
            <label for="how_to_use" class="form-label text-light">Storage & Usage Instructions</label>
            <textarea class="form-control text-white @error('how_to_use') is-invalid @enderror" id="how_to_use" name="how_to_use" rows="2">{{ old('how_to_use', $product->how_to_use) }}</textarea>
            @error('how_to_use')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.catalog.products.index') }}" class="btn btn-dark">Cancel</a>
            <button type="submit" class="btn btn-primary px-4">
              <i class="mdi mdi-content-save me-1"></i> Update Product
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
