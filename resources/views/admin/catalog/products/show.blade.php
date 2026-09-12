@extends('admin.layouts.app')

@section('title', 'Product Details - ' . $product->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">{{ $product->name }}</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.catalog.products.index') }}" class="text-muted">Products</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Details #{{ $product->id }}</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.catalog.products.edit', $product->id) }}" class="btn btn-warning btn-icon-text">
      <i class="mdi mdi-pencil btn-icon-prepend"></i> Edit
    </a>
    <a href="{{ route('admin.catalog.products.index') }}" class="btn btn-outline-secondary">Back to List</a>
  </div>
</div>

<div class="row">
  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body text-center">
        @if(!empty($product->image))
          <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded mb-3" style="max-height: 260px; width: 100%; object-fit: cover;">
        @else
          <div class="rounded mb-3 bg-secondary d-flex align-items-center justify-content-center" style="height: 220px;">
            <i class="mdi mdi-image-outline text-muted display-4"></i>
          </div>
        @endif
        <h4 class="text-white font-weight-bold mb-1">{{ $product->name }}</h4>
        <p class="text-muted mb-3">{{ $product->category->name_en ?? $product->category->name ?? 'Category Unassigned' }}</p>

        <div class="d-flex justify-content-around py-3 border-top border-bottom border-dark">
          <div>
            <h5 class="text-muted mb-0">Base Price</h5>
            <h4 class="text-white font-weight-bold mt-1">${{ number_format($product->price ?? 0, 2) }}</h4>
          </div>
          <div>
            <h5 class="text-muted mb-0">Sale Price</h5>
            <h4 class="text-success font-weight-bold mt-1">
              {{ !empty($product->discount_price) ? '$' . number_format($product->discount_price, 2) : 'None' }}
            </h4>
          </div>
          <div>
            <h5 class="text-muted mb-0">Stock Units</h5>
            <h4 class="text-info font-weight-bold mt-1">{{ $product->quantity ?? $product->stock ?? 0 }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-3">Product Specifications</h4>
        <div class="table-responsive">
          <table class="table table-bordered border-dark">
            <tbody>
              <tr>
                <th style="width: 25%;" class="text-muted">SKU Identifier</th>
                <td class="text-white">PROD-{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</td>
              </tr>
              <tr>
                <th class="text-muted">Category</th>
                <td class="text-info font-weight-bold">{{ $product->category->name_en ?? $product->category->name ?? 'General' }}</td>
              </tr>
              <tr>
                <th class="text-muted">Description</th>
                <td class="text-light">{{ $product->descreption ?? $product->description ?? 'No description provided.' }}</td>
              </tr>
              <tr>
                <th class="text-muted">Storage / How to Use</th>
                <td class="text-light">{{ $product->how_to_use ?? 'Standard room temperature or fresh refrigeration.' }}</td>
              </tr>
              <tr>
                <th class="text-muted">Customer Rating</th>
                <td>
                  <span class="text-warning"><i class="mdi mdi-star"></i> {{ $product->rating ?? 4.8 }}</span>
                  <span class="text-muted small">({{ $product->views_count ?? 120 }} views)</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <h5 class="text-white mt-4 mb-3">Quick Stock Adjust</h5>
        <form action="{{ route('admin.catalog.inventory.stock.update', $product->id) }}" method="POST" class="row g-2 align-items-center">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">
          <div class="col-auto">
            <select name="operation" class="form-select bg-dark text-white border-secondary">
              <option value="add">Add Inward Stock (+)</option>
              <option value="subtract">Deduct Damaged/Sold (-)</option>
              <option value="set">Set Exact Quantity (=)</option>
            </select>
          </div>
          <div class="col-auto">
            <input type="number" name="quantity" class="form-control text-white" placeholder="Amount" min="0" required style="width: 110px;">
          </div>
          <div class="col-auto">
            <input type="text" name="reason" class="form-control text-white" placeholder="Reason (e.g. Inward batch #41)">
          </div>
          <div class="col-auto">
            <button type="submit" class="btn btn-outline-success">Update Stock</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
