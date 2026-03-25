<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','إيليا اكسبريس')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="icon" type="image/svg+xml" href="{{ asset('images/fav.svg') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">

  <style>
  /* Keep the color palette */
  :root {
    --prussian-blue: #003049;
    --red: #EB2125;
    --platinum: #DEE2E7;
    --powder-blue: #9CBEE0;
    --state-grey: #6A7285;
    --sky-blue: #4184BF;
  }

  body { 
    background-color: #fff; /* minimal main content background */
    direction: rtl; 
    font-family: 'Almarai', sans-serif;
    color: var(--prussian-blue);
  }

  /* Navbar */
  nav { 
    background-color: var(--prussian-blue); 
  }
  nav a { 
    color: var(--platinum); 
    margin-right: 1rem; 
    text-decoration: none; 
    padding-bottom: .25rem; 
  }
  nav a.active { 
    color: var(--sky-blue); 
    font-weight: 500; 
    border-bottom: 2px solid var(--sky-blue); 
  }

  /* Footer */
  .footer {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background-color: var(--platinum);
    border-top: 1px solid var(--state-grey);
    padding: .75rem 0;
    text-align: center;
    font-size: .875rem;
    color: var(--state-grey);
    z-index: 1000;
  }

  /* Main content padding */
  main.content {
    padding-bottom: calc(.75rem + 1px + 1rem);
  }

  /* Cards / Panels (minimal look) */
  .card {
    background-color: #f8f9fa; /* very light neutral */
    border: 1px solid var(--state-grey);
  }

  /* Buttons (minimal) */
  .btn-primary {
    background-color: var(--red);
    border-color: var(--red);
    color: #fff;
  }
  .btn-primary:hover {
    background-color: #c71a1d;
    border-color: #c71a1d;
  }

  .btn-secondary {
    background-color: var(--sky-blue);
    border-color: var(--sky-blue);
    color: #fff;
  }
  .btn-secondary:hover {
    background-color: #356fa1;
    border-color: #356fa1;
  }

  /* Inputs (minimal look) */
  input, select, textarea {
    border: 1px solid var(--state-grey);
    background-color: #fff;
    color: var(--prussian-blue);
  }
  input:focus, select:focus, textarea:focus {
    border-color: var(--sky-blue);
    box-shadow: 0 0 0 0.2rem rgba(65, 132, 191, 0.25);
  }

  /* Icons (minimal, not too loud) */
  .bi {
    color: var(--state-grey) !important;
  }
  .card .bi {
    color: var(--sky-blue) !important;
  }
</style>

</head>
<body>

  <!-- Navbar -->
  <nav class="d-flex justify-content-between align-items-center px-4 py-3 shadow-sm">
    <a href="{{ route('customer.home') }}"
       class="fs-4 fw-bold text-decoration-none">
      إيليا اكسبريس
    </a>
    <div class="d-flex align-items-center">
      <a href="{{ route('customer.services') }}"
         class="{{ request()->routeIs('customer.services') ? 'active':'' }}">
        خدماتنا
      </a>
      <a href="{{ route('customer.track-order') }}"
         class="{{ request()->routeIs('customer.track-order') ? 'active':'' }}">
        تتبع طلبك
      </a>
      <a href="{{ route('customer.contact') }}"
         class="{{ request()->routeIs('customer.contact') ? 'active':'' }}">
        قنوات التواصل
      </a>
    </div>
  </nav>

  <main class="container content">
    @yield('content')
  </main>

  <footer class="footer">
     إيليا اكسبريس {{ date('Y') }}
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
