@extends('admin.layouts.app')

@section('title', 'Pricing & Promotional Offers')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Pricing & Promotional Discounts</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.catalog.products.index') }}" class="text-muted">Catalog</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Pricing & Offers</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-2">Active SKUs Price & Discount Matrix</h4>
    <p class="text-muted mb-4">Manage baseline prices, sale offers, and instant margin calculations across the grocery catalogue.</p>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Product</th>
            <th>Regular Price</th>
            <th>Discount / Sale Price</th>
            <th>Savings</th>
            <th>Update Pricing</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $prod)
            @php
              $regular = (float) ($prod->price ?? 0);
              $discount = (float) ($prod->discount_price ?? 0);
              $hasDiscount = $discount > 0 && $discount < $regular;
              $savingPct = $hasDiscount ? round((($regular - $discount) / $regular) * 100) : 0;
            @endphp
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  @if(!empty($prod->image))
                    <img src="{{ $prod->image }}" alt="" class="rounded me-2" style="width: 36px; height: 36px; object-fit: cover;">
                  @endif
                  <div>
                    <span class="text-white font-weight-bold">{{ $prod->name }}</span>
                    <br><small class="text-muted">SKU: {{ $prod->id }}</small>
                  </div>
                </div>
              </td>
              <td>${{ number_format($regular, 2) }}</td>
              <td>
                @if($hasDiscount)
                  <span class="text-success font-weight-bold">${{ number_format($discount, 2) }}</span>
                @else
                  <span class="text-muted">Standard</span>
                @endif
              </td>
              <td>
                @if($hasDiscount)
                  <span class="badge bg-success">-{{ $savingPct }}% OFF</span>
                @else
                  <span class="text-muted">No discount</span>
                @endif
              </td>
              <td>
                <form action="{{ route('admin.catalog.pricing.update',$prod->id) }}" method="POST" class="d-flex align-items-center gap-2">
                  @csrf
                  <input type="hidden" name="product_id" value="{{ $prod->id }}">
                  <div class="input-group input-group-sm" style="width: 120px;">
                    <span class="input-group-text bg-dark border-secondary text-muted">$</span>
                    <input type="number" step="0.01" name="price" value="{{ $regular }}" class="form-control text-white" placeholder="Base" required>
                  </div>
                  <div class="input-group input-group-sm" style="width: 120px;">
                    <span class="input-group-text bg-dark border-secondary text-muted">$</span>
                    <input type="number" step="0.01" name="discount_price" value="{{ $hasDiscount ? $discount : '' }}" class="form-control text-white" placeholder="Offer">
                  </div>
                  <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No products found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
