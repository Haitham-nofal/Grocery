@extends('admin.layouts.app')

@section('title', 'Edit Promotional Banner')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Edit Promotional Banner</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.promotions.index') }}" class="text-muted">Promotions</a></li>
        <li class="breadcrumb-item active text-warning" aria-current="page">Edit Banner #{{ $promotion->id }}</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to Banners
  </a>
</div>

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

<div class="row">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">Edit Banner Details</h4>
        <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="title" class="form-label text-white">Banner Headline / Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control bg-dark text-white border-secondary @error('title') is-invalid @enderror" value="{{ old('title', $promotion->title) }}" required>
            @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="subtitle" class="form-label text-white">Subtitle / Tagline</label>
            <input type="text" name="subtitle" id="subtitle" class="form-control bg-dark text-white border-secondary @error('subtitle') is-invalid @enderror" value="{{ old('subtitle', $promotion->subtitle) }}">
            @error('subtitle')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="button_text" class="form-label text-white">Call to Action (Button Text)</label>
              <input type="text" name="button_text" id="button_text" class="form-control bg-dark text-white border-secondary @error('button_text') is-invalid @enderror" value="{{ old('button_text', $promotion->button_text) }}">
              @error('button_text')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6 mb-3">
              <label for="link" class="form-label text-white">Offer Destination Link (URL)</label>
              <input type="text" name="link" id="link" class="form-control bg-dark text-white border-secondary @error('link') is-invalid @enderror" value="{{ old('link', $promotion->link) }}" placeholder="e.g., /admin/catalog/pricing or https://store.com/offers">
              @error('link')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="image" class="form-label text-white">Replace Banner Image File <span class="text-muted small">(Laravel Storage / S3)</span></label>
              <input type="file" name="image" id="image" class="form-control bg-dark text-white border-secondary @error('image') is-invalid @enderror" accept="image/*">
              <small class="text-muted d-block mt-1">Leave empty to keep existing image</small>
              @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              @php
                $currentImage = $promotion->image_url;
                if (empty($currentImage) && !empty($promotion->image_path)) {
                    $currentImage = \Illuminate\Support\Str::startsWith($promotion->image_path, ['http://', 'https://', '//'])
                        ? $promotion->image_path
                        : \Illuminate\Support\Facades\Storage::url($promotion->image_path);
                }
              @endphp
              @if(!empty($currentImage))
                <div class="mt-2">
                  <small class="text-muted d-block mb-1">Current Stored Image:</small>
                  <img src="{{ $currentImage }}" alt="Current preview" class="rounded border border-secondary" style="max-height: 70px; object-fit: cover;">
                </div>
              @endif
            </div>

            <div class="col-md-6 mb-3">
              <label for="sort_order" class="form-label text-white">Display Order</label>
              <input type="number" name="sort_order" id="sort_order" class="form-control bg-dark text-white border-secondary @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $promotion->sort_order) }}" min="0">
              @error('sort_order')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

 

          <div class="mb-4 form-check form-switch">
            <input type="checkbox" name="active" id="active" class="form-check-input" value="1" {{ old('active', $promotion->active) ? 'checked' : '' }}>
            <label class="form-check-label text-white ms-2" for="active">Publish immediately (Active)</label>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning btn-icon-text">
              <i class="mdi mdi-check-circle-outline btn-icon-prepend"></i> Update Banner
            </button>
            <a href="{{ route('admin.promotions.index') }}" class="btn btn-dark">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
