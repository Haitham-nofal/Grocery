@extends('admin.layouts.app')

@section('title', 'Low Stock & Critical Inventory Alerts')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Low Stock & Critical Alerts</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.catalog.inventory.index') }}" class="text-muted">Inventory</a></li>
        <li class="breadcrumb-item active text-danger" aria-current="page">Low Stock Alerts</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.catalog.inventory.index') }}" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Full Inventory
  </a>
</div>

<div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
  <i class="mdi mdi-alert-octagon fs-3 me-3"></i>
  <div>
    <h5 class="alert-heading mb-1">Critical Reorder Notice</h5>
    The following items have dipped below the safety stock threshold (15 units) and risk order fulfillment delays. Immediate warehouse replenishment recommended.
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>SKU</th>
            <th>Product</th>
            <th>Category</th>
            <th>Remaining Qty</th>
            <th>Status</th>
            <th>Immediate Restock</th>
          </tr>
        </thead>
        <tbody>
          @forelse($lowStockProducts as $prod)
            @php
              $qty = $prod->quantity ?? $prod->stock ?? 0;
            @endphp
            <tr>
              <td class="text-muted">#{{ $prod->id }}</td>
              <td>
                <div class="d-flex align-items-center">
                  @if(!empty($prod->image))
                    <img src="{{ $prod->image }}" alt="" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                  @endif
                  <span class="text-white font-weight-bold">{{ $prod->name }}</span>
                </div>
              </td>
              <td>{{ $prod->category->name_en ?? $prod->category->name ?? 'General' }}</td>
              <td>
                <span class="badge bg-danger fs-6">{{ $qty }} left</span>
              </td>
              <td>
                <span class="text-danger font-weight-bold">
                  <i class="mdi mdi-fire"></i> Urgent Restock
                </span>
              </td>
              <td>
                <form action="{{ route('admin.catalog.inventory.stock.update') }}" method="POST" class="d-flex align-items-center gap-2">
                  @csrf
                  <input type="hidden" name="product_id" value="{{ $prod->id }}">
                  <input type="hidden" name="operation" value="add">
                  <input type="number" name="quantity" class="form-control form-control-sm text-white" style="width: 90px;" min="1" placeholder="+ Qty" required>
                  <button type="submit" class="btn btn-sm btn-success">
                    <i class="mdi mdi-plus"></i> Restock
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No low stock items. All inventory levels are above thresholds!</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
