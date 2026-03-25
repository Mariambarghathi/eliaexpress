<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>تسجيل الدخول – {{ config('app.name') }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-light">
  <div class="card p-4 shadow-sm" style="width:100%;max-width:400px;">
    <h2 class="mb-4 text-center">تسجيل الدخول للإدارة</h2>
   <form method="POST" action="{{ route('login.submit') }}">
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
          autofocus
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

      <div class="mb-3 form-check">
        <input
          type="checkbox"
          id="remember"
          name="remember"
          class="form-check-input"
          {{ old('remember') ? 'checked' : '' }}
        >
        <label for="remember" class="form-check-label">تذكرني</label>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
