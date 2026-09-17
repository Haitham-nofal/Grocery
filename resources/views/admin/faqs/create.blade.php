@extends('admin.layouts.app')

@section('title', 'Add New FAQ Question')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Add FAQ Question</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.faqs.index') }}" class="text-muted">FAQs</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Add Question</li>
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
        <h4 class="card-title text-white mb-4">Question & Answer</h4>
        <form action="{{ route('admin.faqs.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="question" class="form-label text-white">Question <span class="text-danger">*</span></label>
            <input type="text" name="question" id="question" class="form-control bg-dark text-white border-secondary @error('question') is-invalid @enderror" value="{{ old('question') }}" placeholder="e.g., How do I track my active grocery order?" required autofocus>
            @error('question')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="answer" class="form-label text-white">Answer <span class="text-danger">*</span></label>
            <textarea name="answer" id="answer" rows="6" class="form-control bg-dark text-white border-secondary @error('answer') is-invalid @enderror" placeholder="Write the complete answer that will be shown to the customer..." required>{{ old('answer') }}</textarea>
            @error('answer')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success btn-icon-text">
              <i class="mdi mdi-check-circle-outline btn-icon-prepend"></i> Save FAQ
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5 class="text-white mb-3"><i class="mdi mdi-lightbulb-on text-warning me-1"></i> Tips for helpful FAQs</h5>
        <ul class="text-muted small ps-3 mb-0">
          <li class="mb-2">Keep the question concise and written from the customer's perspective.</li>
          <li class="mb-2">Provide clear, direct steps in the answer.</li>
          <li class="mb-2">Good FAQs help reduce the volume of human support tickets!</li>
        </ul>
      </div>
    </div>
  </div>
</div>
@endsection
