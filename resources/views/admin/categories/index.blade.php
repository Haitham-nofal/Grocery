@extends('admin.layouts.app')

@section('title', 'Categories Management')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Department Categories</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Categories</li>
      </ol>
    </nav>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.categories.subcategories') }}" class="btn btn-outline-info">
      <i class="mdi mdi-file-tree me-1"></i> Subcategories
    </a>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-success btn-icon-text">
      <i class="mdi mdi-plus-circle-outline btn-icon-prepend"></i> Add Category
    </a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title text-white mb-3">All Main Categories & Taxonomies</h4>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>English Name</th>
            <th>Arabic Name</th>
            <th>Parent Category</th>
            <th>Direct Products</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $cat)
            <tr>
              <td class="text-muted">#{{ $cat->id }}</td>
              <td>
                <span class="text-white font-weight-bold">{{ $cat->name_en ?? $cat->name }}</span>
              </td>
              <td>
                <span class="text-light" dir="rtl">{{ $cat->name_ar ?? '-' }}</span>
              </td>
              <td>
                @if(!empty($cat->parent))
                  <span class="badge bg-outline-secondary">{{ $cat->parent->name_en ?? $cat->parent->name }}</span>
                @else
                  <span class="badge bg-primary">Primary Root</span>
                @endif
              </td>
              <td>
                <span class="badge bg-dark text-light border border-secondary">
                  {{ $cat->products_count ?? count($cat->products ?? []) }} items
                </span>
              </td>
              <td class="text-end">
                <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-sm btn-outline-warning me-1">
                  <i class="mdi mdi-pencil"></i> Edit
                </a>
                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this category?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="mdi mdi-trash-can-outline"></i> Delete
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No categories created yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
