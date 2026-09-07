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
  <div class="d-flex gap-2">
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-success btn-icon-text">
      <i class="mdi mdi-plus-circle-outline btn-icon-prepend"></i> Add New Banner
    </a>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title text-white mb-0">Home Carousel & Storefront Campaigns</h4>
      <span class="badge bg-secondary text-white">{{ $promotions->count() }} Banners</span>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>Banner Preview</th>
            <th>Title & Headline</th>
            <th>Button & Destination Link</th>
            <th>Display Order</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($promotions as $promo)
            <tr>
              <td>
                @php
                  $imageUrl = $promo->image_url;
                  if (empty($imageUrl) && !empty($promo->image_path)) {
                      $imageUrl = \Illuminate\Support\Str::startsWith($promo->image_path, ['http://', 'https://', '//'])
                          ? $promo->image_path
                          : \Illuminate\Support\Facades\Storage::url($promo->image_path);
                  }
                @endphp
                @if(!empty($imageUrl))
                  <img src="{{ $imageUrl }}" alt="{{ $promo->title }}" class="rounded border border-secondary" style="width: 100px; height: 50px; object-fit: cover;">
                @else
                  <div class="rounded bg-secondary d-flex align-items-center justify-content-center" style="width: 100px; height: 50px;">
                    <i class="mdi mdi-image-outline text-muted fs-4"></i>
                  </div>
                @endif
              </td>
              <td>
                <span class="text-white font-weight-bold">{{ $promo->title }}</span>
                @if(!empty($promo->subtitle))
                  <br><small class="text-muted">{{ $promo->subtitle }}</small>
                @endif
              </td>
              <td>
                <span class="badge bg-dark border border-secondary text-light">{{ $promo->button_text ?? 'Shop Now' }}</span>
                @if(!empty($promo->link))
                  <br>
                  <a href="{{ $promo->link }}" target="_blank" class="small text-info text-decoration-none mt-1 d-inline-block" title="Visit destination link">
                    <i class="mdi mdi-open-in-new me-1"></i>{{ \Illuminate\Support\Str::limit($promo->link, 30) }}
                  </a>
                @else
                  <br><small class="text-muted">No link set</small>
                @endif
              </td>
              <td class="text-white font-weight-bold">{{ $promo->sort_order ?? 0 }}</td>
              <td>
                @if($promo->active)
                  <span class="badge bg-success">Active</span>
                @else
                  <span class="badge bg-danger">Inactive</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('admin.promotions.edit', $promo->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Banner">
                    <i class="mdi mdi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.promotions.destroy', $promo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this promotional banner?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Banner">
                      <i class="mdi mdi-delete"></i> Delete
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No promotional banners configured yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
