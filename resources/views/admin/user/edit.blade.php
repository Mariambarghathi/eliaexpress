@extends('layout.admin')

@section('title','تعديل مستخدم')
@section('header','تعديل مستخدم')

@section('content')
  <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mb-3">
    <i class="bi bi-arrow-left"></i> رجوع إلى المستخدمون
  </a>

  <div class="card p-4 shadow-sm">
    <form action="{{ route('admin.users.update',$user) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="username" class="form-label">اسم المستخدم</label>
        <input
          type="text"
          id="username"
          name="username"
          class="form-control @error('username') is-invalid @enderror"
          value="{{ old('username',$user->username) }}"
          required
        >
        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">تغيير كلمة المرور (اختياري)</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control @error('password') is-invalid @enderror"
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
        >
      </div>

      <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">تحديث</button>
      </div>
    </form>
  </div>
@endsection
