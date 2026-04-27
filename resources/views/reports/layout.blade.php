<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laporan') - POS Bakso Yulia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #059669;
            --primary-light: #10b981;
            --primary-bg: #ecfdf5;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --purple: #8b5cf6;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--gray-100);
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: var(--gray-900);
        }

        .navbar {
            background: white !important;
            box-shadow: var(--shadow-sm);
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .navbar-brand {
            font-size: 1.1rem;
            letter-spacing: -0.025em;
        }

        .stat-card {
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .stat-card .icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .stat-card .stat-label {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .stat-card .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.025em;
        }

        .stat-card .stat-detail {
            font-size: 0.7rem;
            color: var(--gray-500);
            margin-top: 0.25rem;
        }

        .table-card {
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            background: white;
        }

        .table-card .card-header {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            padding: 0.875rem 1.25rem;
            font-size: 0.9rem;
        }

        .table-card .card-header h5 {
            font-size: 0.9rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table {
            margin-bottom: 0;
            font-size: 0.85rem;
        }

        .table thead th {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray-500);
            padding: 0.75rem 1rem;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 0.625rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-100);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        .badge {
            font-size: 0.7rem;
            font-weight: 500;
            padding: 0.25em 0.6em;
            border-radius: 6px;
        }

        .filter-form {
            background: white;
            border-radius: var(--radius-md);
            padding: 1rem 1.25rem;
            box-shadow: var(--shadow-sm);
            margin-bottom: 1rem;
            border: 1px solid var(--gray-200);
        }

        .filter-form .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.375rem;
        }

        .filter-form .form-control {
            font-size: 0.85rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--gray-200);
            padding: 0.5rem 0.75rem;
        }

        .filter-form .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        .nav-reports {
            background: var(--gray-100);
            border-radius: var(--radius-sm);
            padding: 0.25rem;
        }

        .nav-reports .nav-link {
            color: var(--gray-500);
            border-radius: 6px;
            padding: 0.4rem 0.875rem;
            font-weight: 500;
            font-size: 0.8rem;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        .nav-reports .nav-link:hover {
            color: var(--gray-900);
            background: white;
        }

        .nav-reports .nav-link.active {
            background: white;
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        .chart-container {
            position: relative;
            height: 250px;
        }

        .empty-state {
            padding: 2rem 1rem;
            text-align: center;
        }

        .empty-state i {
            font-size: 2.5rem;
            color: var(--gray-200);
        }

        .empty-state p {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .stat-card .stat-value {
                font-size: 1.25rem;
            }
            
            .stat-card .icon {
                width: 36px;
                height: 36px;
                font-size: 1.1rem;
            }
        }

        @media (max-width: 768px) {
            .nav-reports {
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
            }

            .stat-card .stat-value {
                font-size: 1.1rem;
            }

            .stat-card .stat-label {
                font-size: 0.7rem;
            }

            .filter-form {
                padding: 0.875rem;
            }

            .table-card .card-header {
                padding: 0.75rem 1rem;
            }

            .table thead th,
            .table tbody td {
                padding: 0.5rem 0.75rem;
            }

            .chart-container {
                height: 200px;
            }
        }

        @media (max-width: 576px) {
            body {
                font-size: 13px;
            }

            .navbar-brand {
                font-size: 1rem;
            }

            .stat-card .stat-value {
                font-size: 1rem;
            }

            .stat-card .stat-label {
                font-size: 0.65rem;
            }

            .stat-card .stat-detail {
                font-size: 0.65rem;
            }

            .stat-card .icon {
                width: 32px;
                height: 32px;
                font-size: 1rem;
            }

            .table {
                font-size: 0.75rem;
            }

            .badge {
                font-size: 0.65rem;
            }

            .chart-container {
                height: 180px;
            }
        }

        /* Pagination Styling */
        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            font-size: 0.8rem;
            padding: 0.375rem 0.625rem;
            border-radius: 6px !important;
            margin: 0 2px;
            border: 1px solid var(--gray-200) !important;
            color: var(--gray-700);
            transition: all 0.2s;
        }

        .pagination .page-link:hover {
            background: var(--gray-100);
            border-color: var(--primary-light) !important;
            color: var(--primary);
        }

        .pagination .active .page-link {
            background: var(--primary);
            border-color: var(--primary) !important;
            color: white;
            font-weight: 600;
        }

        .pagination .disabled .page-link {
            background: var(--gray-50);
            color: var(--gray-500);
            opacity: 0.5;
        }

        .card-footer {
            padding: 0.75rem 1.25rem;
            border-top: 1px solid var(--gray-200);
        }

        @media (max-width: 768px) {
            .card-footer {
                padding: 0.625rem 0.875rem;
            }

            .card-footer .d-flex {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start !important;
            }

            .pagination .page-link {
                font-size: 0.75rem;
                padding: 0.25rem 0.5rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('kasir.index') }}">
            <i class="bi bi-shop text-success"></i> POS Bakso Yulia
        </a>
        <div class="d-flex align-items-center gap-3">
            <nav class="nav-reports">
                <ul class="nav nav-pills mb-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.daily') ? 'active' : '' }}" href="{{ route('reports.daily') }}">
                            <i class="bi bi-calendar-day"></i> Harian
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}" href="{{ route('reports.monthly') }}">
                            <i class="bi bi-calendar-month"></i> Bulanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.profit-loss') ? 'active' : '' }}" href="{{ route('reports.profit-loss') }}">
                            <i class="bi bi-graph-up"></i> Laba Rugi
                        </a>
                    </li>
                </ul>
            </nav>
            @auth
            <span class="badge bg-success">
                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
            </span>
            @endauth
        </div>
    </div>
</nav>

<div class="container-fluid mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
