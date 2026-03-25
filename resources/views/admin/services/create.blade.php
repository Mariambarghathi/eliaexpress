@extends('layout.admin')

@section('title', 'إضافة خدمة')
@section('header', 'إضافة خدمة')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-6">
      <a href="{{ route('admin.services.index') }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> رجوع
      </a>

      <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.services.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="icon" class="form-label">فئة الأيقونة</label>
            <input
              type="text"
              id="icon"
              name="icon"
              class="form-control @error('icon') is-invalid @enderror"
              value="{{ old('icon') }}"
              placeholder="مثال: bi-truck-flatbed"
              dir="ltr"
            >
            @error('icon')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">
              استخدم أيقونات <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap</a>.
            </div>
          </div>

          <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input
              type="text"
              id="title"
              name="title"
              class="form-control @error('title') is-invalid @enderror"
              value="{{ old('title') }}"
              placeholder="مثال: توصيل سريع"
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
              placeholder="أدخل وصف الخدمة"
            >{{ old('description') }}</textarea>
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
