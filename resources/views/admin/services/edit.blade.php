@extends('layout.admin')

@section('title', 'تعديل خدمة')
@section('header', 'تعديل خدمة')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-6">
      <a href="{{ route('admin.services.index') }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i>رجوع 
      </a>

      <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.services.update', $service) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="icon" class="form-label">فئة الأيقونة</label>
            <input
              type="text"
              id="icon"
              name="icon"
              class="form-control @error('icon') is-invalid @enderror"
              value="{{ old('icon', $service->icon) }}"
              dir="ltr"
            >
            @error('icon')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input
              type="text"
              id="title"
              name="title"
              class="form-control @error('title') is-invalid @enderror"
              value="{{ old('title', $service->title) }}"
            >
            @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="description" class="form-label">الوصف</label>
            <textarea
              id="description"
              name="description"
              class="form-control @error('description') is-invalid @enderror"
              rows="4"
            >{{ old('description', $service->description) }}</textarea>
            @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary mx-3">حفظ</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
