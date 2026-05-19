<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} | Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   <style>
body {
    font-family: 'Inter', sans-serif;
    background-color: #f7f5ee;
    color: #1f2937;
}

/* SIDEBAR */
.admin-sidebar {
    width: 260px;
    min-height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1020;

    background: linear-gradient(180deg, #14532d, #166534);
    color: #f8fafc;

    box-shadow: 4px 0 20px rgba(0,0,0,0.08);
}

.admin-sidebar .nav-link {
    color: rgba(255,255,255,0.8);
    border-radius: 10px;
    padding: 10px 12px;
    transition: 0.2s;
}

.admin-sidebar .nav-link:hover {
    background: rgba(255,255,255,0.12);
    transform: translateX(3px);
}

.admin-sidebar .nav-link.active {
    background: rgba(34,197,94,0.25);
    color: #ffffff;
}

/* MAIN */
.admin-main {
    margin-left: 260px;
    min-height: 100vh;
}

/* NAVBAR */
.admin-main .navbar {
    background: #ffffff;
    border-bottom: 1px solid #e7e2d6;
}

/* CARD */
.card {
    border: 1px solid #e7e2d6;
    border-radius: 18px;
    background: #ffffff;
    transition: 0.2s;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.06);
}

/* BUTTON PRIMARY */
.btn-primary {
    background: #166534;
    border: none;
}

.btn-primary:hover {
    background: #14532d;
}

/* BUTTON WARNING */
.btn-warning {
    background: #a16207;
    border: none;
    color: white;
}

.btn-danger {
    background: #b91c1c;
    border: none;
}

.table {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #e7e2d6;
}

.table thead {
    background: #eaf7ee;
    color: #14532d;
    font-weight: 600;
}

.table tbody tr {
    transition: 0.2s;
}

.table tbody tr:hover {
    background: #f7f5ee;
}
.badge-soft {
    background: #eaf7ee;
    color: #166534;
    padding: 6px 10px;
    border-radius: 10px;
    font-size: 12px;
}

/* RESPONSIVE */
@media (max-width: 991.98px) {
    .admin-sidebar {
        position: relative;
        width: 100%;
        min-height: auto;
    }

    .admin-main {
        margin-left: 0;
    }
}
</style>
</head>
<body>
    <div class="d-flex flex-column flex-lg-row">
        <aside class="admin-sidebar d-flex flex-column p-3 text-white">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center mb-4 text-white text-decoration-none">
                <span class="fs-4 fw-semibold sidebar-title">Kasir Stok</span>
            </a>
            <p class="small text-white-50 mb-4">Admin Panel</p>

            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link rounded-3 {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-white-50' }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item mb-1">
                    
                    <a href="{{ route('kat.index') }}" class="nav-link rounded-3 {{ request()->routeIs('kat.*') ? 'active' : 'text-white-50' }}">
                        Kategori
                    </a>
                </li>
                <li class="nav-item mb-1">
    <a href="{{ route('pro.index') }}"
       class="nav-link rounded-3 {{ request()->routeIs('pro.*') ? 'active' : 'text-white-50' }}">

        Produk

    </a>
</li>
            </ul>

            <div class="mt-auto pt-3 border-top border-white-25">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">Logout</button>
                </form>
            </div>
        </aside>

        <main class="admin-main w-100">
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3 px-lg-4 py-3">
                <div class="container-fluid px-0">
                    <div class="d-flex align-items-center justify-content-between w-100">
                        <div>
                            <h1 class="h5 mb-0">@yield('title', 'Admin Dashboard')</h1>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid py-4 px-3 px-lg-4">
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Ao5u2+81VYp+QYjjoBm20oHLnJs2ZhBMUoZ8QvHVaeq+5Tb4Pz6DyQ4A863hQ0PC" crossorigin="anonymous"></script>
</body>
</html>
