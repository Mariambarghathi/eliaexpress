<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Eliaex</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/fav.svg') }}">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">
 <style>
  :root {
    --prussian-blue: #003049;
    --red: #EB2125;
    --platinum: #DEE2E7;
    --powder-blue: #9CBEE0;
    --state-grey: #6A7285;
    --sky-blue: #4184BF;
  }

  html, body { height: 100%; margin: 0; direction: rtl; font-family: 'Almarai', sans-serif; }
  body { display: flex; }

  /* Offcanvas sidebar */
  .offcanvas.offcanvas-end { --bs-offcanvas-width: 220px; }
  @media (min-width: 768px) {
    #sidebarOffcanvas {
      position: static !important;
      transform: none !important;
      visibility: visible !important;
      width: 220px !important;
    }
    .offcanvas-backdrop { display: none !important; }
  }

  /* Sidebar */
  .sidebar-content { 
    background: var(--prussian-blue); 
    border-left: 1px solid var(--state-grey); 
    display: flex; flex-direction: column; height: 100%; text-align: right; 
  }
  .sidebar-content .brand { 
    padding:1rem; font-size:1.25rem; font-weight:600; text-decoration:none; color: var(--platinum); 
  }
  .sidebar-content .panel-title { 
    padding:0 .5rem; font-size:.75rem; text-transform:uppercase; color: var(--platinum); 
  }
  .sidebar-content .nav-link { 
    padding-inline:1rem; margin-top:1rem; display:flex; align-items:center; gap:.5rem; 
    text-decoration:none; color: var(--platinum); border-radius:.375rem; 
  }
  .sidebar-content .nav-link.active { 
    background: var(--sky-blue); color: #fff; font-weight:500; 
  }
  .sidebar-content .nav-link i { color: var(--platinum); }

  /* Main container */
  .main-container { flex:1; display:flex; flex-direction:column; height:100%; }
  .topbar { 
    height:56px; background: var(--platinum); border-bottom:1px solid var(--state-grey); 
    display:flex; align-items:center; justify-content:space-between; gap:.5rem; padding:0 1rem; 
  }
  .topbar h1, .topbar button { color: var(--prussian-blue); }

  /* Main content */
  .content { 
    flex:1; overflow-y:auto; padding:1.5rem; 
    background: #fff; /* minimal content background */
    color: var(--prussian-blue);
  }
  .content .card { 
    background-color: #f8f9fa; 
    border: 1px solid var(--state-grey); 
    color: var(--prussian-blue); 
  }

  /* Buttons */
  .btn-primary { background-color: var(--red); border-color: var(--red); color:#fff; }
  .btn-primary:hover { background-color:#c71a1d; border-color:#c71a1d; }
  .btn-secondary { background-color: var(--sky-blue); border-color: var(--sky-blue); color:#fff; }
  .btn-secondary:hover { background-color:#356fa1; border-color:#356fa1; }

  /* Inputs */
  input, select, textarea { border:1px solid var(--state-grey); background:#fff; color: var(--prussian-blue); }
  input:focus, select:focus, textarea:focus { border-color: var(--sky-blue); box-shadow:0 0 0 0.2rem rgba(65,132,191,0.25); }

  /* Footer */
  .footer { background: var(--platinum); border-top:1px solid var(--state-grey); padding:.75rem 0; text-align:center; font-size:.875rem; color: var(--state-grey); }

  /* Collapsed sidebar */
  .sidebar-collapsed #sidebarOffcanvas { width: 60px !important; }
  .sidebar-collapsed .sidebar-content .brand { display: none; }
  .sidebar-collapsed .sidebar-content .nav-link { justify-content: center; padding-inline: 0; }
  .sidebar-collapsed .sidebar-content .nav-link i { margin: 0; font-size: 1.2rem; }
  .sidebar-collapsed .sidebar-content .nav-link span { display: none; }
</style>

</head>
<body>

  <!-- Offcanvas Sidebar -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sidebarOffcanvas">
    <div class="sidebar-content">
      <a href="{{ route('admin.orders.index') }}" class="brand">
        {{ config('app.name','OrderTrack') }}
      </a>
      <nav class="nav flex-column mb-auto">
        <a href="{{ route('admin.services.index') }}"
           class="nav-link {{ request()->routeIs('admin.services.*') ? 'active':'' }}">
           <i class="bi bi-gear-fill"></i> <span>الخدمات</span>
        </a>
        <a href="{{ route('admin.orders.index') }}"
           class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active':'' }}">
           <i class="bi bi-card-list"></i> <span>الطلبات</span>
        </a>
        <a href="{{ route('admin.heavy-orders.index') }}"
           class="nav-link {{ request()->routeIs('admin.heavy-orders.*') ? 'active':'' }}">
           <i class="bi bi-truck-front-fill"></i> <span>الطلبات الثقيلة</span>
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="nav-link {{ request()->routeIs('admin.users.*') ? 'active':'' }}">
           <i class="bi bi-people-fill"></i> <span>المستخدمون</span>
        </a>
        <a href="{{ route('admin.contacts.index') }}"
           class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active':'' }}">
           <i class="bi bi-envelope-fill"></i> <span>قنوات التواصل</span>
        </a>
      </nav>
    </div>
  </div>

  <!-- Main content area -->
  <div class="main-container">
    <header class="topbar">
      <!-- Mobile toggle -->
      <button class="btn btn-sm btn-outline-secondary d-md-none"
              type="button"
              data-bs-toggle="offcanvas"
              data-bs-target="#sidebarOffcanvas">
        <i class="bi bi-list"></i>
      </button>

      <!-- Desktop collapse toggle -->
      <button class="btn btn-sm btn-outline-secondary d-none d-md-inline" type="button" id="collapseToggle">
        <i class="bi bi-chevron-double-left"></i>
      </button>

      <h1 class="h5 mb-0 flex-grow-1">@yield('header')</h1>

      <form method="POST" action="{{ route('logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-secondary">
          تسجيل الخروج <i class="bi bi-box-arrow-right"></i>
        </button>
      </form>
    </header>

    <main class="content">
      @yield('content')
    </main>

    <footer class="footer">
      &copy; {{ date('Y') }}  جميع الحقوق محفوظة إيليا اكسبريس
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('collapseToggle').addEventListener('click', function () {
      document.body.classList.toggle('sidebar-collapsed');
      this.querySelector('i').classList.toggle('bi-chevron-double-left');
      this.querySelector('i').classList.toggle('bi-chevron-double-right');
    });
  </script>
</body>
</html>
