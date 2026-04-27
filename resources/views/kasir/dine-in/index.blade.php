<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dine In - POS Bakso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #10b981;
            --primary-light: #34d399;
            --primary-dark: #059669;
            --secondary: #f59e0b;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --success-light: #f0fdf4;
            --dark: #1f2937;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--gray-800);
            line-height: 1.5;
        }

        /* Navbar */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: var(--shadow-lg);
            padding: 0.875rem 1.5rem;
            border-radius: 20px;
            margin: 1.5rem;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--gray-900) !important;
            text-decoration: none;
            transition: all 0.2s;
        }

        .navbar-brand:hover {
            color: var(--primary) !important;
            transform: scale(1.05);
        }

        .navbar-brand i {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .btn-switch {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: white;
            border: 2px solid var(--primary);
            border-radius: 12px;
            color: var(--primary);
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-switch:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-back {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--gray-100);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            color: var(--gray-700);
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: var(--gray-200);
            color: var(--gray-900);
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            box-shadow: var(--shadow-md);
        }

        .user-badge i {
            font-size: 1.125rem;
        }

        .clock-display {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            background: white;
            border-radius: 12px;
            font-weight: 600;
            color: var(--gray-700);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
        }

        .clock-display i {
            color: var(--primary);
        }

        /* Main Container */
        .main-container {
            padding: 0 1.5rem 1.5rem;
            max-width: 1920px;
            margin: 0 auto;
        }

        /* Header Section */
        .page-header {
            text-align: center;
            margin-bottom: 2rem;
            padding: 2.5rem 2rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-header h1 {
            color: white;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .page-header h1 i {
            color: var(--secondary);
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.125rem;
            font-weight: 500;
            margin: 0;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-light) 100%);
        }

        .stats-card.available::before {
            background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
        }

        .stats-card.occupied::before {
            background: linear-gradient(90deg, #ef4444 0%, #f87171 100%);
        }

        .stats-card.total::before {
            background: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);
        }

        .stats-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .stats-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stats-info {
            flex: 1;
        }

        .stats-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .stats-value {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1;
        }

        .stats-value.available {
            color: var(--primary);
        }

        .stats-value.occupied {
            color: var(--danger);
        }

        .stats-value.total {
            color: #3b82f6;
        }

        .stats-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-left: 1rem;
        }

        .stats-icon.available {
            background: var(--success-light);
            color: var(--primary);
        }

        .stats-icon.occupied {
            background: var(--danger-light);
            color: var(--danger);
        }

        .stats-icon.total {
            background: #eff6ff;
            color: #3b82f6;
        }

        /* Tables Grid */
        .tables-section {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--gray-100);
        }

        .tables-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-100);
        }

        .tables-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gray-900);
        }

        .tables-title i {
            color: var(--primary);
        }

        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1.25rem;
        }

        .table-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 3px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }

        .table-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gray-300);
            transition: all 0.3s;
        }

        .table-card.available {
            border-color: var(--primary);
            background: var(--success-light);
        }

        .table-card.available::before {
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-light) 100%);
        }

        .table-card.available:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-dark);
        }

        .table-card.occupied {
            border-color: var(--danger);
            background: var(--danger-light);
            opacity: 0.85;
        }

        .table-card.occupied::before {
            background: linear-gradient(90deg, var(--danger) 0%, #f87171 100%);
        }

        .table-card.occupied:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .table-number-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: white;
            border: 3px solid var(--gray-300);
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--gray-700);
            margin-bottom: 1rem;
            transition: all 0.3s;
        }

        .table-card.available .table-number-badge {
            border-color: var(--primary);
            color: var(--primary);
            background: white;
        }

        .table-card.occupied .table-number-badge {
            border-color: var(--danger);
            color: var(--danger);
            background: white;
        }

        .table-icon {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            transition: all 0.3s;
        }

        .table-card.available .table-icon {
            color: var(--primary);
        }

        .table-card.occupied .table-icon {
            color: var(--danger);
        }

        .table-status-badge {
            display: inline-block;
            padding: 0.375rem 0.875rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .table-status-badge.available {
            background: var(--primary);
            color: white;
        }

        .table-status-badge.occupied {
            background: var(--danger);
            color: white;
        }

        .table-order-info {
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 1px solid var(--gray-200);
        }

        .table-order-label {
            font-size: 0.6875rem;
            color: var(--gray-500);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .table-order-total {
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--primary);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state-icon {
            font-size: 6rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 1.5rem;
        }

        .empty-state-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.75rem;
        }

        .empty-state-description {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .navbar-glass {
                margin: 1rem;
                padding: 0.75rem 1rem;
            }

            .page-header {
                padding: 2rem 1.5rem;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }

            .tables-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 0 1rem 1rem;
            }

            .page-header {
                padding: 1.5rem 1rem;
            }

            .page-header h1 {
                font-size: 1.75rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .tables-section {
                padding: 1.5rem;
            }

            .tables-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
        }

        @media (max-width: 576px) {
            .tables-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
            }

            .table-card {
                padding: 1rem;
            }

            .table-number-badge {
                width: 48px;
                height: 48px;
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-glass">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <a class="navbar-brand" href="#" onclick="history.back(); return false;">
                    <i class="bi bi-arrow-left-circle"></i>
                </a>
                <a href="{{ route('kasir.index') }}" class="btn-switch">
                    <i class="bi bi-bag"></i>
                    Take Away
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="clock-display">
                    <i class="bi bi-clock"></i>
                    <span id="clock">--:--:--</span>
                </div>
                <div class="user-badge">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->name }}
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Header -->
        <div class="page-header">
            <h1>
                <i class="bi bi-shop"></i>
                Dine In
            </h1>
            <p>Pilih meja yang tersedia untuk memulai pesanan</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stats-card available">
                <div class="stats-content">
                    <div class="stats-info">
                        <div class="stats-label">Meja Tersedia</div>
                        <div class="stats-value available">{{ $tables->where('status', 'available')->count() }}</div>
                    </div>
                    <div class="stats-icon available">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
            <div class="stats-card occupied">
                <div class="stats-content">
                    <div class="stats-info">
                        <div class="stats-label">Meja Digunakan</div>
                        <div class="stats-value occupied">{{ $tables->where('status', 'occupied')->count() }}</div>
                    </div>
                    <div class="stats-icon occupied">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>
            <div class="stats-card total">
                <div class="stats-content">
                    <div class="stats-info">
                        <div class="stats-label">Total Meja</div>
                        <div class="stats-value total">{{ $tables->count() }}</div>
                    </div>
                    <div class="stats-icon total">
                        <i class="bi bi-rectangle-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Grid -->
        <div class="tables-section">
            <div class="tables-header">
                <div class="tables-title">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                    Daftar Meja
                </div>
            </div>

            @if($tables->isNotEmpty())
                <div class="tables-grid">
                    @foreach($tables as $table)
                        <a href="{{ route('kasir.dine-in.show', $table) }}"
                           class="text-decoration-none table-link"
                           data-table-id="{{ $table->id }}"
                           data-table-nomor="{{ $table->nomor_meja }}"
                           data-table-status="{{ $table->status }}">
                            <div class="table-card {{ $table->status }}">
                                <div class="table-number-badge">#{{ $table->nomor_meja }}</div>
                                <div class="table-icon">
                                    <i class="bi {{ $table->isAvailable() ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                                </div>
                                <div class="table-status-badge {{ $table->status }}">
                                    {{ $table->isAvailable() ? 'Tersedia' : 'Digunakan' }}
                                </div>
                                @if($table->activeOrder)
                                    <div class="table-order-info">
                                        <div class="table-order-label">Total Order</div>
                                        <div class="table-order-total">
                                            Rp {{ number_format($table->activeOrder->total, 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-rectangle-stack"></i>
                    </div>
                    <h2 class="empty-state-title">Belum ada meja</h2>
                    <p class="empty-state-description">
                        Silakan tambahkan meja terlebih dahulu melalui admin panel
                    </p>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Update clock
        function updateClock() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('clock').textContent = now.toLocaleDateString('id-ID', options);
        }
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
