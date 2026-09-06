@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Edit Category: {{ $category->name_en ?? $category->name }}</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}" class="text-muted">Categories</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Edit</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-6 mx-auto">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">Edit Category Information</h4>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="form-group mb-3">
            <label for="name_en" class="form-label text-light">Category Name (English) <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white @error('name_en') is-invalid @enderror" id="name_en" name="name_en" value="{{ old('name_en', $category->name_en ?? $category->name) }}" required>
            @error('name_en')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-3">
            <label for="name_ar" class="form-label text-light">Category Name (Arabic) <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white @error('name_ar') is-invalid @enderror" id="name_ar" name="name_ar" value="{{ old('name_ar', $category->name_ar) }}" dir="rtl" required>
            @error('name_ar')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group mb-4">
            <label for="parent_id" class="form-label text-light">Parent Category (Optional)</label>
            <select class="form-select text-white bg-dark border-secondary" id="parent_id" name="parent_id">
              <option value="">None (Top-level Category)</option>
              @foreach($parents as $parent)
                @if($parent->id != $category->id)
                  <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                    {{ $parent->name_en ?? $parent->name }}
                  </option>
                @endif
              @endforeach
            </select>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-dark">Cancel</a>
            <button type="submit" class="btn btn-primary px-4">Update Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
