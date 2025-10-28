<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Financial Metrics Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --brand1:#5b7cfa; --brand2:#7f5cf0;
      --title:#5978f3;
      --pill-idle:#eef1f6; --pill-active:#5d6efc;
    }

    html,body{background:#f6f7fb}

    .header-shell{background:linear-gradient(90deg,var(--brand1),var(--brand2));padding:18px 0 14px;}
    .header-card{
      background:#fff;border-radius:18px;padding:12px 18px;
      box-shadow:0 10px 22px rgba(67,89,113,.12);
      display:flex;align-items:center;justify-content:space-between;gap:12px;
    }
    .brand-title{color:var(--title);font-weight:800;font-size:clamp(18px,2.2vw,28px);}
    .pill-btn{
      display:inline-block;border-radius:999px;padding:.5rem 1rem;font-weight:700;
      background:var(--pill-idle);color:#111;text-decoration:none;border:0;transition:.15s ease;
    }
    .pill-btn:hover{filter:brightness(.97)}
    .pill-btn.active{background:var(--pill-active);color:#fff;box-shadow:0 6px 16px rgba(93,110,252,.35)}
    .dropdown-menu .active{background:var(--pill-active);color:#fff}

    .box{background:#fff;border-radius:16px;padding:20px;box-shadow:0 8px 20px rgba(67,89,113,.08)}
    @media (max-width: 768px){ .col-hide-md{display:none} .box{padding:16px} }

    .chart-wrap{position:relative}
    .chart-panel{height:clamp(260px,48vh,520px)}
    .chart-panel canvas{width:100%!important;height:100%!important}

    .filter-row .form-label{margin-bottom:.25rem; white-space:nowrap;}
    .filter-row .form-control,
    .filter-row .form-select{height:44px}
  </style>
</head>
<body>

<header class="header-shell">
  <div class="container">
    <div class="header-card">

      <a href="{{ route('financials.index') }}" class="d-flex align-items-center gap-2 text-decoration-none">
        <span aria-hidden="true" style="font-size:26px">📈</span>
        <span class="brand-title">Financial Metrics Dashboard</span>
      </a>

      <nav class="d-none d-md-flex gap-2">
        <a href="{{ route('financials.index')  }}" class="pill-btn {{ request()->routeIs('financials.index')  ? 'active' : '' }}">Data Table</a>
        <a href="{{ route('financials.create') }}" class="pill-btn {{ request()->routeIs('financials.create') ? 'active' : '' }}">Add New</a>
        <a href="{{ route('financials.chart')  }}" class="pill-btn {{ request()->routeIs('financials.chart')  ? 'active' : '' }}">Visualization</a>
      </nav>

      <div class="d-md-none">
        <div class="dropdown">
          <button class="pill-btn dropdown-toggle" data-bs-toggle="dropdown">Menu</button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item {{ request()->routeIs('financials.index')  ? 'active' : '' }}"  href="{{ route('financials.index') }}">Data Table</a></li>
            <li><a class="dropdown-item {{ request()->routeIs('financials.create') ? 'active' : '' }}" href="{{ route('financials.create') }}">Add New</a></li>
            <li><a class="dropdown-item {{ request()->routeIs('financials.chart')  ? 'active' : '' }}"  href="{{ route('financials.chart') }}">Visualization</a></li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</header>

<main class="container py-4">
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  @if($errors->any())
    <div class="alert alert-danger mb-3">
      <strong>Periksa input:</strong>
      <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
