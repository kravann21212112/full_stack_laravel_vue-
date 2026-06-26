<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopZone Admin — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }

        .sidebar {
            width: 250px; min-height: 100vh; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            position: fixed; top: 0; left: 0; z-index: 100; display: flex; flex-direction: column;
        }
        .sidebar .brand {
            padding: 24px 20px; border-bottom: 1px solid #334155;
            color: #f8fafc; font-size: 1.3rem; font-weight: 700; letter-spacing: 0.5px;
        }
        .sidebar .brand span { color: #f59e0b; }
        .sidebar nav { flex: 1; padding: 12px 0; }
        .sidebar nav a {
            display: flex; align-items: center; gap: 12px; padding: 11px 20px;
            color: #94a3b8; text-decoration: none; font-size: 0.9rem; transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar nav a:hover { color: #f8fafc; background: rgba(255,255,255,0.05); }
        .sidebar nav a.active { color: #f59e0b; background: rgba(245,158,11,0.1); border-left-color: #f59e0b; }
        .sidebar nav a i { font-size: 1.1rem; width: 20px; }
        .sidebar .logout-area { padding: 16px 20px; border-top: 1px solid #334155; }
        .sidebar .logout-btn {
            display: flex; align-items: center; gap: 10px; color: #f87171;
            background: none; border: none; cursor: pointer; font-size: 0.9rem; padding: 0;
        }
        .sidebar .logout-btn:hover { color: #fca5a5; }

        .main-content { margin-left: 250px; min-height: 100vh; }
        .topbar {
            background: #fff; padding: 14px 28px; border-bottom: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar .page-title { font-size: 1.1rem; font-weight: 600; color: #0f172a; margin: 0; }
        .topbar .admin-info { display: flex; align-items: center; gap: 10px; }
        .topbar .avatar {
            width: 36px; height: 36px; background: #f59e0b; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700;
        }
        .content-area { padding: 28px; }

        .stat-card { background: #fff; border-radius: 12px; padding: 20px 24px; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .stat-card .icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .stat-card .value { font-size: 1.8rem; font-weight: 700; color: #0f172a; margin: 0; }
        .stat-card .label { font-size: 0.82rem; color: #64748b; margin: 0; }

        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; padding: 16px 20px; border-radius: 12px 12px 0 0 !important; font-weight: 600; color: #0f172a; }
        .table th { background: #f8fafc; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; border-bottom: 1px solid #e2e8f0; }
        .table td { vertical-align: middle; color: #334155; font-size: 0.9rem; }
        .btn-primary { background: #0f172a; border-color: #0f172a; }
        .btn-primary:hover { background: #1e293b; border-color: #1e293b; }
        .badge { font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.9rem; }
        .form-control:focus, .form-select:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,0.15); }
        .btn { border-radius: 8px; font-size: 0.85rem; }
        .alert { border-radius: 10px; border: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand"><i class="bi bi-bag-heart-fill me-2"></i>Shop<span>Zone</span></div>
    <nav>
        <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="/admin/categories" class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill"></i> Categories
        </a>
        <a href="/admin/products" class="{{ request()->is('admin/products*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i> Products
        </a>
        <a href="/admin/orders" class="{{ request()->is('admin/orders*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i> Orders
        </a>
        <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Users
        </a>
    </nav>
    <div class="logout-area">
        <form action="/admin/logout" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h1 class="page-title">@yield('title', 'Dashboard')</h1>
        <div class="admin-info">
            <span class="text-muted" style="font-size:0.85rem">{{ auth()->user()->name }}</span>
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        </div>
    </div>
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
