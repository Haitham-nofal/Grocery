@extends('admin.layouts.app')

@section('title', 'FAQs Management')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Frequently Asked Questions (FAQs)</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item text-muted">Support</li>
        <li class="breadcrumb-item active text-success" aria-current="page">FAQs</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.faqs.create') }}" class="btn btn-success btn-icon-text">
    <i class="mdi mdi-plus-circle-outline btn-icon-prepend"></i> Add New Question
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <h4 class="card-title text-white mb-0">Help & Support Questions</h4>
      
      <form action="{{ route('admin.faqs.index') }}" method="GET" class="d-flex" style="max-width: 320px;">
        <div class="input-group">
          <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Search questions..." value="{{ $search ?? '' }}">
          <button class="btn btn-primary" type="submit">
            <i class="mdi mdi-magnify"></i>
          </button>
          @if(!empty($search))
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary" title="Clear search">
              <i class="mdi mdi-close"></i>
            </a>
          @endif
        </div>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th style="width: 70px;">ID</th>
            <th style="width: 35%;">Question</th>
            <th>Answer</th>
            <th style="width: 150px;">Created</th>
            <th style="width: 140px;" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($faqs as $faq)
            <tr>
              <td class="text-muted">#{{ $faq->id }}</td>
              <td>
                <span class="text-white font-weight-bold d-block">{{ $faq->question }}</span>
              </td>
              <td>
                <span class="text-light small text-break" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                  {{ $faq->answer }}
                </span>
              </td>
              <td class="text-muted small">
                {{ $faq->created_at ? $faq->created_at->format('M d, Y') : '-' }}
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                    <i class="mdi mdi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this FAQ?');" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                      <i class="mdi mdi-delete"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                <i class="mdi mdi-help-circle-outline fs-1 d-block mb-2 text-secondary"></i>
                No FAQs found. Click <strong>"Add New Question"</strong> to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($faqs, 'hasPages') && $faqs->hasPages())
      <div class="d-flex justify-content-end mt-4">
        {{ $faqs->appends(request()->query())->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
