@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Add Category</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}" class="text-muted">Categories</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Create</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-6 mx-auto">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">New Category Information</h4>

        <form action="{{ route('admin.categories.store') }}" method="POST">
          @csrf

          <div class="form-group mb-3">
            <label for="name_en" class="form-label text-light">Category Name (English) <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white @error('name_en') is-invalid @enderror" id="name_en" name="name_en" value="{{ old('name_en') }}" placeholder="e.g., Dairy & Eggs" required>
            @error('name_en')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-3">
            <label for="name_ar" class="form-label text-light">Category Name (Arabic) <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white @error('name_ar') is-invalid @enderror" id="name_ar" name="name_ar" value="{{ old('name_ar') }}" placeholder="e.g., ألبان وبيض" dir="rtl" required>
            @error('name_ar')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-4">
            <label for="parent_id" class="form-label text-light">Parent Category (Optional)</label>
            <select class="form-select text-white bg-dark border-secondary" id="parent_id" name="parent_id">
              <option value="">None (Top-level Category)</option>
              @foreach($parents as $parent)
                <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                  {{ $parent->name_en ?? $parent->name }}
                </option>
              @endforeach
            </select>
            <small class="form-text text-muted">Select a parent if this category serves as a subcategory.</small>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-dark">Cancel</a>
            <button type="submit" class="btn btn-success px-4">Create Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
