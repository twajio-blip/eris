<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — ERIS')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f4f7fc;
            color: #26364f;
        }
        .admin-shell {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 250px;
            background: #102447;
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }
        .admin-brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #1769e8;
            display: grid;
            place-items: center;
            font-size: 0.95rem;
        }
        .admin-nav {
            padding: 1rem 0.75rem;
            flex: 1;
        }
        .admin-nav-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
            padding: 0.5rem 0.75rem;
        }
        .admin-nav a {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.65rem 0.85rem;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            margin-bottom: 0.2rem;
            transition: background 0.15s, color 0.15s;
        }
        .admin-nav a:hover,
        .admin-nav a.active {
            background: rgba(23, 105, 232, 0.22);
            color: #fff;
        }
        .admin-nav a i {
            width: 18px;
            text-align: center;
        }
        .admin-nav a.disabled-link {
            opacity: 0.55;
        }
        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid #e8edf5;
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .admin-content {
            padding: 1.5rem;
        }
        .stat-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 1.15rem 1.25rem;
        }
        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            font-size: 1.05rem;
        }
        @media (max-width: 991.98px) {
            .admin-sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="admin-brand-icon"><i class="fa-solid fa-bolt"></i></span>
            <span>ERIS Admin</span>
        </a>
        <nav class="admin-nav">
            <div class="admin-nav-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>

            <div class="admin-nav-label mt-3">Management (Coming Soon)</div>
            <a href="#" class="disabled-link" title="Coming soon"><i class="fa-solid fa-building"></i> Companies</a>
            <a href="#" class="disabled-link" title="Coming soon"><i class="fa-solid fa-briefcase"></i> Vacancies</a>
            <a href="#" class="disabled-link" title="Coming soon"><i class="fa-solid fa-layer-group"></i> Categories</a>
            <a href="#" class="disabled-link" title="Coming soon"><i class="fa-solid fa-users"></i> Applicants</a>
            <a href="#" class="disabled-link" title="Coming soon"><i class="fa-solid fa-id-badge"></i> Employees</a>
            <a href="#" class="disabled-link" title="Coming soon"><i class="fa-solid fa-user-shield"></i> Users</a>
        </nav>
        <div class="p-3 border-top border-secondary border-opacity-25">
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm w-100 rounded-pill">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Site
            </a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-2">
                <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary rounded-pill d-lg-none">Public Site</a>
                <span class="small text-muted"><i class="fa-solid fa-circle-user me-1"></i> Administrator</span>
            </div>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
