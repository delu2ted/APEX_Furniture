<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Apex Furniture</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: var(--background);
            color: var(--dark-text);
        }

        .sidebar {
            min-height: 100vh;
            background: var(--dark-green);
            color: white;
        }

        .sidebar .brand {
            padding: 25px 20px;
            font-size: 21px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .sidebar a {
            display: block;
            color: #dce9df;
            padding: 12px 20px;
            margin: 4px 10px;
            border-radius: 7px;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--primary-green);
            color: white;
        }

        .main-content {
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-bottom: 1px solid var(--border-color);
        }

        .page-content {
            padding: 25px;
        }

        @media(max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .page-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <aside class="col-md-3 col-lg-2 sidebar p-0">

            <div class="brand">
                <i class="bi bi-house-door-fill"></i>
                APEX FURNITURE
            </div>

            <nav class="py-3">

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>

                <a href="{{ route('clients.index') }}">
                    <i class="bi bi-people me-2"></i> Clients
                </a>

                <a href="{{ route('categories.index') }}">
                    <i class="bi bi-grid me-2"></i> Categories
                </a>

                <a href="{{ route('orders.index') }}">
                    <i class="bi bi-cart me-2"></i> Orders
                </a>

                <a href="{{ route('designs.index') }}">
                    <i class="bi bi-pencil-square me-2"></i> Designs
                </a>

                <a href="{{ route('production-tasks.index') }}">
                    <i class="bi bi-tools me-2"></i> Production
                </a>

                <a href="{{ route('materials.index') }}">
                    <i class="bi bi-box-seam me-2"></i> Inventory
                </a>

                <a href="{{ route('invoices.index') }}">
                    <i class="bi bi-receipt me-2"></i> Invoices
                </a>

                <a href="{{ route('payments.index') }}">
                    <i class="bi bi-cash-stack me-2"></i> Payments
                </a>

                <a href="{{ route('reports.index') }}"
                   class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart me-2"></i> Reports
                </a>

            </nav>
        </aside>

        <!-- Main content -->
        <main class="col-md-9 col-lg-10 p-0 main-content">

            <header class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">@yield('page-heading', 'Dashboard')</h5>
                    <small class="text-muted">Apex Furniture Management System</small>
                </div>

                <div class="text-muted">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ now()->format('d M Y') }}
                </div>
            </header>

            <div class="page-content">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')

            </div>
        </main>

    </div>
</div>

</body>
</html>
