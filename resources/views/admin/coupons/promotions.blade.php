@extends('admin.layouts.app')

@section('title', 'Promotions & Hero Banners')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Promotions & Marketing Banners</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.coupons.index') }}" class="text-muted">Coupons</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Promotions</li>
      </ol>
    </nav>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">Home Carousel & Storefront Campaigns</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Banner Preview</th>
            <th>Title & Headline</th>
            <th>Linked URL</th>
            <th>Display Order</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($promotions as $promo)
            <tr>
              <td>
                @if(!empty($promo->image))
                  <img src="{{ $promo->image }}" alt="" class="rounded" style="width: 90px; height: 48px; object-fit: cover;">
                @else
                  <div class="rounded bg-secondary d-flex align-items-center justify-content-center" style="width: 90px; height: 48px;">
                    <i class="mdi mdi-image-outline text-muted fs-4"></i>
                  </div>
                @endif
              </td>
              <td>
                <span class="text-white font-weight-bold">{{ $promo->title ?? 'Seasonal Promo' }}</span>
                <br><small class="text-muted">{{ $promo->subtitle ?? 'Featured offer' }}</small>
              </td>
              <td class="text-muted">{{ $promo->link ?? '/' }}</td>
              <td class="text-white font-weight-bold">{{ $promo->order ?? 1 }}</td>
              <td><span class="badge bg-success">Active</span></td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">No promotional banners configured.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
