@extends('admin.layouts.app')

@section('title', 'Warehouse Inventory Management')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Inventory & Warehouse Stock</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.catalog.products.index') }}" class="text-muted">Catalog</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Inventory</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.catalog.inventory.low-stock') }}" class="btn btn-outline-danger btn-icon-text">
    <i class="mdi mdi-alert-circle btn-icon-prepend"></i> View Low Stock Alerts
  </a>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Live Stock Quantities & Rapid Adjustments</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Current Units</th>
            <th>Stock Health</th>
            <th>Quick Adjustment</th>
          </tr>
        </thead>
        <tbody>
          @forelse($inventory as $item)
            @php
              $qty = $item->quantity ?? $item->stock ?? 0;
            @endphp
            <tr>
              <td class="text-muted">#{{ $item->id }}</td>
              <td>
                <div class="d-flex align-items-center">
                  @if(!empty($item->image))
                    <img src="{{ $item->image }}" alt="" class="rounded me-2" style="width: 36px; height: 36px; object-fit: cover;">
                  @endif
                  <span class="text-white font-weight-bold">{{ $item->name }}</span>
                </div>
              </td>
              <td>{{ $item->category->name_en ?? $item->category->name ?? 'General' }}</td>
              <td>
                <span class="fs-5 font-weight-bold text-white">{{ $qty }}</span>
              </td>
              <td>
                @if($qty <= 5)
                  <span class="badge bg-danger">Critical (&le; 5)</span>
                @elseif($qty <= 15)
                  <span class="badge bg-warning">Low Stock</span>
                @else
                  <span class="badge bg-success">Optimal</span>
                @endif
              </td>
              <td>
                <form action="{{ route('admin.catalog.inventory.stock.update') }}" method="POST" class="d-flex align-items-center gap-1">
                  @csrf
                  <input type="hidden" name="product_id" value="{{ $item->id }}">
                  <select name="operation" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 100px;">
                    <option value="add">+ Add</option>
                    <option value="subtract">- Cut</option>
                    <option value="set">= Set</option>
                  </select>
                  <input type="number" name="quantity" class="form-control form-control-sm text-white" style="width: 70px;" min="1" placeholder="Qty" required>
                  <button type="submit" class="btn btn-sm btn-outline-info">Save</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No inventory data available.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
