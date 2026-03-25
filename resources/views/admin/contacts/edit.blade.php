@extends('layout.admin')

@section('title', 'تعديل قناة تواصل')
@section('header', 'تعديل قناة تواصل')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-6 ">
      <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> رجوع إلى قائمة قنوات التواصل
      </a>

      <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.contacts.update', $contact) }}" method="POST">
          @csrf
          @method('PUT')

          {{-- Channel (readonly) --}}
          <div class="mb-3">
            <label class="form-label">القناة</label>
            <input
              type="text"
              readonly
              class="form-control-plaintext text-capitalize"
              value="{{ $contact->channel }}"
            >
          </div>

          {{-- Icon --}}
          <div class="mb-3">
            <label for="icon" class="form-label">فئة الأيقونة</label>
            <input
              type="text"
              id="icon"
              name="icon"
              class="form-control @error('icon') is-invalid @enderror"
              value="{{ old('icon', $contact->icon) }}"
              dir="ltr"
              required
            >
            @error('icon')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">
              استخدم أيقونات <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a>.
            </div>
          </div>

          {{-- Value --}}
          <div class="mb-4">
            <label for="value" class="form-label">القيمة</label>
            <input
              type="text"
              id="value"
              name="value"
              class="form-control @error('value') is-invalid @enderror"
              value="{{ old('value', $contact->value) }}"
              required
            >
            @error('value')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">حفظ</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
