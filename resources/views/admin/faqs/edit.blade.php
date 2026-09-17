@extends('admin.layouts.app')

@section('title', 'Edit FAQ Question')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Edit FAQ Question</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.faqs.index') }}" class="text-muted">FAQs</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Edit #{{ $faq->id }}</li>
      </ol>
    </nav>
  </div>
  <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">
    <i class="mdi mdi-arrow-left me-1"></i> Back to FAQs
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
        <h4 class="card-title text-white mb-4">Update Question & Answer</h4>
        <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="question" class="form-label text-white">Question <span class="text-danger">*</span></label>
            <input type="text" name="question" id="question" class="form-control bg-dark text-white border-secondary @error('question') is-invalid @enderror" value="{{ old('question', $faq->question) }}" required autofocus>
            @error('question')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="answer" class="form-label text-white">Answer <span class="text-danger">*</span></label>
            <textarea name="answer" id="answer" rows="6" class="form-control bg-dark text-white border-secondary @error('answer') is-invalid @enderror" required>{{ old('answer', $faq->answer) }}</textarea>
            @error('answer')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted small">Created: {{ $faq->created_at ? $faq->created_at->format('M d, Y H:i') : '-' }}</span>
            <div class="d-flex gap-2">
              <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Cancel</a>
              <button type="submit" class="btn btn-success btn-icon-text">
                <i class="mdi mdi-check-circle-outline btn-icon-prepend"></i> Update FAQ
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
