@extends('layout.admin')

@section('title','إضافة مستخدم')
@section('header','إضافة مستخدم')

@section('content')
  <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mb-3">
    <i class="bi bi-arrow-left"></i> رجوع إلى المستخدمون
  </a>

  <div class="card p-4 shadow-sm">
    <form action="{{ route('admin.users.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label for="username" class="form-label">اسم المستخدم</label>
        <input
          type="text"
          id="username"
          name="username"
          class="form-control @error('username') is-invalid @enderror"
          value="{{ old('username') }}"
          required
        >
        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">كلمة المرور</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control @error('password') is-invalid @enderror"
          required
        >
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
        <input
          type="password"
          id="password_confirmation"
          name="password_confirmation"
          class="form-control"
          required
        >
      </div>

      <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">حفظ</button>
      </div>
    </form>
  </div>
@endsection
