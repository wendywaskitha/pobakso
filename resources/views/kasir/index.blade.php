<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kasir Bakso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --primary-light: #34d399;
            --primary-dark: #059669;
            --secondary: #f59e0b;
            --danger: #ef4444;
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
            background: var(--gray-100);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--gray-800);
            line-height: 1.5;
        }

        /* Navbar */
        .navbar {
            background: white !important;
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow);
            padding: 0.75rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--gray-900) !important;
            text-decoration: none;
        }

        .navbar-brand:hover {
            color: var(--primary) !important;
        }

        .navbar-brand i {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .nav-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-item-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .nav-item-info i {
            color: var(--gray-400);
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.75rem;
            background: var(--primary);
            color: white;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .btn-reset {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 1rem;
            background: var(--gray-100);
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            color: var(--gray-700);
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            background: var(--gray-200);
            color: var(--gray-900);
        }

        /* Main Layout */
        .pos-container {
            padding: 1.5rem;
            max-width: 1920px;
            margin: 0 auto;
        }

        /* Search Bar */
        .search-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .search-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 1.125rem;
        }

        .search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            font-size: 0.9375rem;
            background: white;
            transition: all 0.2s;
            color: var(--gray-800);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .search-input::placeholder {
            color: var(--gray-400);
        }

        /* Category Filter */
        .category-filter {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            overflow-x: auto;
            padding-bottom: 0.5rem;
            flex-wrap: wrap;
        }

        .category-filter::-webkit-scrollbar {
            height: 4px;
        }

        .category-filter::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 4px;
        }

        .category-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 1rem;
            background: white;
            border: 2px solid var(--gray-200);
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--gray-600);
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
            user-select: none;
        }

        .category-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .category-chip.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .category-chip i {
            font-size: 1rem;
        }

        .category-chip .count {
            background: rgba(0, 0, 0, 0.1);
            padding: 0.125rem 0.375rem;
            border-radius: 9999px;
            font-size: 0.75rem;
        }

        .category-chip.active .count {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }

        .menu-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow);
            border: 2px solid transparent;
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary);
        }

        .menu-card:active {
            transform: scale(0.98);
        }

        .menu-card-image {
            position: relative;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .menu-card-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 0.5rem;
            background: white;
        }

        .menu-card-image i {
            font-size: 3.5rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .menu-card-body {
            padding: 1rem;
        }

        .menu-card-title {
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .menu-card-price {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.375rem 0.75rem;
            background: var(--primary);
            color: white;
            border-radius: 9999px;
            font-size: 0.8125rem;
            font-weight: 700;
        }

        .menu-card-price::before {
            content: 'Rp';
            font-size: 0.6875rem;
            font-weight: 600;
        }

        /* Cart Panel */
        .cart-panel {
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            display: flex;
            flex-direction: column;
            height: calc(100vh - 120px);
            position: sticky;
            top: 90px;
            overflow: hidden;
        }

        .cart-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--gray-50);
        }

        .cart-header h4 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--gray-900);
            margin: 0;
        }

        .cart-header h4 i {
            color: var(--primary);
        }

        .cart-count {
            background: var(--primary);
            color: white;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .cart-body {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 1.5rem;
        }

        .cart-body::-webkit-scrollbar {
            width: 6px;
        }

        .cart-body::-webkit-scrollbar-track {
            background: var(--gray-100);
        }

        .cart-body::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 3px;
        }

        .cart-body::-webkit-scrollbar-thumb:hover {
            background: var(--gray-400);
        }

        .cart-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--gray-400);
            text-align: center;
        }

        .cart-empty i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .cart-empty p {
            font-size: 0.9375rem;
            font-weight: 500;
            margin: 0;
            color: var(--gray-500);
        }

        .cart-empty small {
            font-size: 0.8125rem;
            color: var(--gray-400);
        }

        /* Cart Items */
        .cart-item {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 0.875rem 1rem;
            margin-bottom: 0.75rem;
            border: 1px solid var(--gray-200);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .cart-item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .cart-item-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--gray-800);
            flex: 1;
        }

        .cart-item-subtotal {
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--primary);
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cart-item-price {
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-right: auto;
        }

        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: 1px solid var(--gray-300);
            background: white;
            color: var(--gray-700);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .qty-btn.remove:hover {
            background: var(--danger);
            border-color: var(--danger);
        }

        .qty-value {
            min-width: 32px;
            text-align: center;
            font-weight: 700;
            font-size: 0.9375rem;
            color: var(--gray-800);
        }

        /* Cart Footer */
        .cart-footer {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid var(--gray-200);
            background: var(--gray-50);
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .cart-total-label {
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .cart-total-value {
            font-size: 1.5rem;
            font-weight: 800;
        }

        .payment-section {
            margin-bottom: 1rem;
        }

        .payment-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
        }

        .payment-label i {
            color: var(--primary);
        }

        .payment-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            font-size: 1.125rem;
            font-weight: 600;
            background: white;
            transition: all 0.2s;
            color: var(--gray-800);
        }

        .payment-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .quick-pay-section {
            margin-bottom: 1rem;
        }

        .quick-pay-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .quick-pay-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .quick-pay-btn {
            flex: 1;
            min-width: 70px;
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--gray-200);
            background: white;
            border-radius: 8px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--gray-700);
            cursor: pointer;
            transition: all 0.2s;
        }

        .quick-pay-btn:hover {
            border-color: var(--primary);
            background: var(--primary);
            color: white;
        }

        .change-display {
            background: var(--secondary);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .change-display.insufficient {
            background: var(--danger);
        }

        .change-display i {
            font-size: 1.25rem;
        }

        .btn-checkout {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-checkout:hover:not(:disabled) {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-checkout:disabled {
            background: var(--gray-300);
            cursor: not-allowed;
            box-shadow: none;
        }

        .keyboard-hints {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 0.75rem;
        }

        .keyboard-hint {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.6875rem;
            color: var(--gray-500);
        }

        kbd {
            padding: 0.125rem 0.375rem;
            background: var(--gray-100);
            border: 1px solid var(--gray-200);
            border-radius: 4px;
            font-size: 0.625rem;
            font-weight: 600;
            color: var(--gray-600);
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 90px;
            right: 1.5rem;
            z-index: 9999;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .menu-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }

            .menu-card-image {
                height: 180px;
            }
        }

        @media (max-width: 768px) {
            .pos-container {
                padding: 1rem;
            }

            .nav-info {
                display: none;
            }

            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
            }

            .menu-card-image {
                height: 140px;
            }

            .cart-panel {
                position: relative;
                top: 0;
                height: auto;
                max-height: none;
                margin-top: 1rem;
            }

            .cart-body {
                max-height: 400px;
            }
        }

        @media (max-width: 576px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .menu-card-image {
                height: 120px;
            }

            .menu-card-title {
                font-size: 0.8125rem;
            }

            .menu-card-price {
                font-size: 0.6875rem;
                padding: 0.25rem 0.5rem;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-3">
            <a class="navbar-brand mb-0" href="#" onclick="history.back(); return false;" title="Kembali">
                <i class="bi bi-arrow-left-circle"></i>
            </a>
            <a class="navbar-brand mb-0" href="#">
                <i class="bi bi-cup-hot-fill"></i>
                POS Bakso Yulia
            </a>
            <a href="{{ route('kasir.dine-in.tables') }}" class="btn btn-sm btn-outline-primary ms-2" style="border-radius: 8px; font-size: 0.875rem;">
                <i class="bi bi-shop me-1"></i>
                Dine In
            </a>
        </div>
        <div class="nav-info">
            <div class="nav-item-info">
                <i class="bi bi-calendar3"></i>
                <span>{{ now()->isoFormat('dddd, DD MMMM YYYY') }}</span>
            </div>
            <div class="nav-item-info">
                <i class="bi bi-clock"></i>
                <span id="clock">{{ now()->format('H:i:s') }}</span>
            </div>
            @auth
            <div class="nav-item-info me-2">
                @if($printer)
                    <a href="{{ route('printer.test', $printer) }}" target="_blank" class="text-decoration-none d-flex align-items-center gap-2 px-2 py-1 rounded-pill" style="background: var(--gray-100); border: 1px solid var(--gray-200);" title="Klik untuk Cetak Test (Cek Koneksi)">
                        <span class="d-inline-block rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
                        <i class="bi bi-printer-fill text-dark"></i>
                        <span style="font-size: 0.75rem; font-weight: 600; color: var(--gray-700);">{{ $printer->printer_name }}</span>
                    </a>
                @else
                    <a href="/admin/printer-settings" class="text-decoration-none d-flex align-items-center gap-2 px-2 py-1 rounded-pill" style="background: var(--gray-100); border: 1px solid var(--danger);" title="Printer belum dikonfigurasi di Admin">
                        <i class="bi bi-printer-fill text-danger"></i>
                        <span style="font-size: 0.75rem; font-weight: 600; color: var(--danger);">Offline</span>
                    </a>
                @endif
            </div>
            <div class="user-badge">
                <i class="bi bi-person-fill"></i>
                {{ auth()->user()->name }}
            </div>
            <form method="POST" action="{{ route('pos.logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn-reset" style="background: var(--danger); border-color: var(--danger); color: white;">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>
            @endauth
            <button onclick="location.reload()" class="btn-reset">
                <i class="bi bi-arrow-clockwise"></i>
                Reset
            </button>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="pos-container" style="margin-top: 80px;">
    <div class="row g-4">

        <!-- MENU SECTION -->
        <div class="col-lg-8">
            <div class="search-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" id="search-menu" class="search-input" placeholder="Cari menu... (ketik untuk filter)">
            </div>

            <div class="category-filter" id="category-filter">
                <div class="category-chip active" data-category="all" onclick="filterByCategory('all')">
                    <i class="bi bi-grid-fill"></i>
                    <span>Semua</span>
                    <span class="count" id="count-all">{{ $menus->count() }}</span>
                </div>
                @forelse($categories as $category)
                <div class="category-chip" data-category="{{ $category->id }}" onclick="filterByCategory({{ $category->id }})">
                    @php
                        // Map Heroicon names to Bootstrap Icons for kasir view
                        $iconMap = [
                            'heroicon-o-fire' => 'bi-fire',
                            'heroicon-o-beaker' => 'bi-cup-straw',
                            'heroicon-o-home' => 'bi-egg-fried',
                            'heroicon-o-cube' => 'bi-cup-fill',
                            'heroicon-o-sparkles' => 'bi-star-fill',
                            'heroicon-o-rectangle-stack' => 'bi-collection',
                        ];
                        $bsIcon = $iconMap[$category->icon] ?? 'bi-tag-fill';
                    @endphp
                    <i class="bi {{ $bsIcon }}"></i>
                    <span>{{ $category->name }}</span>
                    <span class="count" id="count-{{ $category->id }}">{{ $menus->where('category_id', $category->id)->count() }}</span>
                </div>
                @empty
                <div style="color: var(--gray-400); font-size: 0.75rem; padding: 0.5rem;">
                    <i class="bi bi-info-circle"></i>
                    Belum ada kategori. Buat di Admin Panel.
                </div>
                @endforelse
            </div>

            <div class="menu-grid" id="menu-grid">
                @foreach($menus as $menu)
                <div class="menu-item" data-name="{{ strtolower($menu->name) }}" data-category-id="{{ $menu->category_id ?? '' }}">
                    <div class="menu-card" onclick='addToCart(@json($menu))'>
                        <div class="menu-card-image">
                            @if($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}">
                            @else
                            <i class="bi bi-cup-hot"></i>
                            @endif
                        </div>
                        <div class="menu-card-body">
                            <div class="menu-card-title">{{ $menu->name }}</div>
                            <div class="menu-card-price">
                                {{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- CART SECTION -->
        <div class="col-lg-4">
            <div class="cart-panel">
                <div class="cart-header">
                    <h4>
                        <i class="bi bi-cart3"></i>
                        Keranjang
                    </h4>
                    <span class="cart-count" id="cart-count">0</span>
                </div>

                <div class="cart-body" id="cart-list">
                    <div class="cart-empty">
                        <i class="bi bi-cart-x"></i>
                        <p>Keranjang kosong</p>
                        <small>Klik menu untuk menambahkan</small>
                    </div>
                </div>

                <div class="cart-footer" id="cart-footer" style="display: none;">
                    <div class="cart-total">
                        <span class="cart-total-label">Total</span>
                        <span class="cart-total-value" id="total">Rp 0</span>
                    </div>

                    <div class="payment-section">
                        <div class="payment-label">
                            <i class="bi bi-cash-stack"></i>
                            Uang Pembayaran
                        </div>
                        <input type="number" id="paid" class="payment-input" placeholder="Masukkan nominal">
                    </div>

                    <div class="quick-pay-section">
                        <div class="quick-pay-label">Pembayaran Cepat</div>
                        <div class="quick-pay-buttons" id="quick-pay-buttons">
                            <!-- Buttons will be generated by JS -->
                        </div>
                    </div>

                    <div id="change-container" style="display: none;">
                        <div class="change-display">
                            <span><i class="bi bi-hand-coin"></i> Kembalian</span>
                            <span id="change">Rp 0</span>
                        </div>
                    </div>

                    <button class="btn-checkout" onclick="checkout()" id="btn-checkout" disabled>
                        <span id="btn-text">
                            <i class="bi bi-bag-check"></i>
                            Bayar Sekarang
                        </span>
                        <span id="btn-loading" style="display: none;">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                            Memproses...
                        </span>
                    </button>

                    <div class="keyboard-hints">
                        <div class="keyboard-hint">
                            <kbd>F2</kbd>
                            <span>Bayar</span>
                        </div>
                        <div class="keyboard-hint">
                            <kbd>F4</kbd>
                            <span>Reset</span>
                        </div>
                        <div class="keyboard-hint">
                            <kbd>Esc</kbd>
                            <span>Hapus</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Notification Container -->
<div id="notification-container"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let cart = [];

// Update clock
setInterval(() => {
    const now = new Date();
    document.getElementById('clock').textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}, 1000);

// Search menu
document.getElementById('search-menu').addEventListener('input', function() {
    const search = this.value.toLowerCase();
    const currentCategory = activeCategory;
    
    // Recount visible items
    const counts = {};
    document.querySelectorAll('.menu-item').forEach(item => {
        const name = item.dataset.name;
        const itemCategoryId = item.dataset.categoryId || 'uncategorized';
        const matchesSearch = name.includes(search);
        
        if (currentCategory === 'all' || itemCategoryId === currentCategory) {
            if (!counts[itemCategoryId]) counts[itemCategoryId] = 0;
            if (matchesSearch) counts[itemCategoryId]++;
        }
    });
    
    // Update count badges
    const totalCount = Object.values(counts).reduce((a, b) => a + b, 0);
    document.getElementById('count-all').textContent = totalCount;
    
    document.querySelectorAll('.category-chip[data-category]').forEach(chip => {
        const catId = chip.dataset.category;
        if (catId !== 'all') {
            const countEl = chip.querySelector('.count');
            if (countEl) countEl.textContent = counts[catId] || 0;
        }
    });
    
    // Filter items
    document.querySelectorAll('.menu-item').forEach(item => {
        const name = item.dataset.name;
        const categoryId = item.dataset.categoryId;
        const matchesSearch = name.includes(search);
        const matchesCategory = currentCategory === 'all' || categoryId === currentCategory;
        item.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
    });
});

// Filter by category
let activeCategory = 'all';

function filterByCategory(categoryId) {
    activeCategory = categoryId.toString();
    const searchTerm = document.getElementById('search-menu').value.toLowerCase();
    
    // Update active chip
    document.querySelectorAll('.category-chip').forEach(chip => {
        chip.classList.remove('active');
    });
    document.querySelector(`.category-chip[data-category="${categoryId}"]`)?.classList.add('active');
    
    // Recount visible items
    const counts = {};
    document.querySelectorAll('.menu-item').forEach(item => {
        const name = item.dataset.name;
        const itemCategoryId = item.dataset.categoryId || 'uncategorized';
        const matchesSearch = name.includes(searchTerm);
        
        if (matchesSearch) {
            if (!counts[itemCategoryId]) counts[itemCategoryId] = 0;
            counts[itemCategoryId]++;
        }
    });
    
    // Update count badges
    const totalCount = Object.values(counts).reduce((a, b) => a + b, 0);
    document.getElementById('count-all').textContent = totalCount;
    
    document.querySelectorAll('.category-chip[data-category]').forEach(chip => {
        const catId = chip.dataset.category;
        if (catId !== 'all') {
            const countEl = chip.querySelector('.count');
            if (countEl) countEl.textContent = counts[catId] || 0;
        }
    });
    
    // Filter items
    document.querySelectorAll('.menu-item').forEach(item => {
        const name = item.dataset.name;
        const itemCategoryId = item.dataset.categoryId;
        const matchesSearch = name.includes(searchTerm);
        const matchesCategory = activeCategory === 'all' || itemCategoryId === activeCategory;
        item.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
    });
}

// Add to cart
function addToCart(menu) {
    const existingItem = cart.find(item => item.id === menu.id);

    if (existingItem) {
        existingItem.qty++;
    } else {
        cart.push({
            id: menu.id,
            name: menu.name,
            price: menu.price,
            cost_price: menu.cost_price,
            qty: 1
        });
    }

    renderCart();
    showNotification(`${menu.name} ditambahkan`, 'success');
}

// Update qty
function updateQty(menuId, change) {
    const item = cart.find(i => i.id === menuId);
    if (!item) return;

    item.qty += change;

    if (item.qty <= 0) {
        removeFromCart(menuId);
        return;
    }

    renderCart();
}

// Remove from cart
function removeFromCart(menuId) {
    const item = cart.find(i => i.id === menuId);
    if (item) {
        showNotification(`${item.name} dihapus`, 'warning');
    }
    cart = cart.filter(i => i.id !== menuId);
    renderCart();
}

// Render cart
function renderCart() {
    const list = document.getElementById('cart-list');
    const footer = document.getElementById('cart-footer');
    const count = document.getElementById('cart-count');

    if (cart.length === 0) {
        list.innerHTML = `
            <div class="cart-empty">
                <i class="bi bi-cart-x"></i>
                <p>Keranjang kosong</p>
                <small>Klik menu untuk menambahkan</small>
            </div>
        `;
        footer.style.display = 'none';
        count.textContent = '0';
        return;
    }

    let html = '';
    let total = 0;
    let totalItems = 0;

    cart.forEach(item => {
        const subtotal = item.qty * item.price;
        total += subtotal;
        totalItems += item.qty;

        html += `
            <div class="cart-item">
                <div class="cart-item-header">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-subtotal">Rp ${subtotal.toLocaleString('id-ID')}</div>
                </div>
                <div class="cart-item-controls">
                    <span class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</span>
                    <button class="qty-btn ${item.qty === 1 ? 'remove' : ''}" onclick="updateQty(${item.id}, -1)">
                        <i class="bi bi-${item.qty === 1 ? 'trash' : 'dash'}"></i>
                    </button>
                    <span class="qty-value">${item.qty}</span>
                    <button class="qty-btn" onclick="updateQty(${item.id}, 1)">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </div>
        `;
    });

    list.innerHTML = html;
    footer.style.display = 'block';
    count.textContent = totalItems;

    document.getElementById('total').textContent = `Rp ${total.toLocaleString('id-ID')}`;

    // Update quick pay buttons
    updateQuickPayButtons(total);

    // Update checkout button
    updateCheckoutButton(total);
}

// Update quick pay buttons
function updateQuickPayButtons(total) {
    const container = document.getElementById('quick-pay-buttons');
    const denominations = [1000, 2000, 5000, 10000, 20000, 50000, 100000];

    let values = denominations.filter(v => v >= total).slice(0, 5);

    if (total > 0 && !denominations.includes(total)) {
        values = [...values, total].sort((a, b) => a - b).slice(0, 6);
    }

    container.innerHTML = values.map(value => `
        <button class="quick-pay-btn" onclick="setPayment(${value})">
            ${value === total ? '💵 ' : ''}${(value / 1000).toFixed(0)}k
        </button>
    `).join('');
}

// Set payment amount
function setPayment(amount) {
    document.getElementById('paid').value = amount;
    document.getElementById('paid').dispatchEvent(new Event('input'));
}

// Update paid amount
document.getElementById('paid').addEventListener('input', function() {
    const totalText = document.getElementById('total').textContent.replace(/[^0-9]/g, '');
    const total = parseInt(totalText) || 0;
    const paid = parseInt(this.value) || 0;
    const change = paid - total;

    const changeContainer = document.getElementById('change-container');
    const changeDisplay = document.getElementById('change');

    if (paid > 0) {
        changeContainer.style.display = 'block';
        changeDisplay.textContent = `Rp ${change.toLocaleString('id-ID')}`;

        if (change < 0) {
            changeDisplay.parentElement.classList.add('insufficient');
        } else {
            changeDisplay.parentElement.classList.remove('insufficient');
        }
    } else {
        changeContainer.style.display = 'none';
    }

    updateCheckoutButton(total);
});

// Update checkout button state
function updateCheckoutButton(total) {
    const btn = document.getElementById('btn-checkout');
    const paid = parseInt(document.getElementById('paid').value) || 0;

    btn.disabled = cart.length === 0 || paid < total;
}

// Checkout
function checkout() {
    const totalText = document.getElementById('total').textContent.replace(/[^0-9]/g, '');
    const total = parseInt(totalText);
    const paid = parseInt(document.getElementById('paid').value) || 0;

    if (paid < total) {
        showNotification('Pembayaran kurang!', 'error');
        return;
    }

    Swal.fire({
        title: 'Konfirmasi Pembayaran',
        html: `
            <div class="text-start">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total:</span>
                    <strong>Rp ${total.toLocaleString('id-ID')}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Bayar:</span>
                    <strong>Rp ${paid.toLocaleString('id-ID')}</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Kembalian:</span>
                    <strong class="text-success">Rp ${(paid - total).toLocaleString('id-ID')}</strong>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="bi bi-check-circle"></i> Ya, Bayar!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280'
    }).then((result) => {
        if (result.isConfirmed) {
            processCheckout(total, paid);
        }
    });
}

// Process checkout
function processCheckout(total, paid) {
    const btn = document.getElementById('btn-checkout');
    const btnText = document.getElementById('btn-text');
    const btnLoading = document.getElementById('btn-loading');

    btn.disabled = true;
    btnText.style.display = 'none';
    btnLoading.style.display = 'inline-block';

    fetch('{{ route("kasir.checkout") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            items: cart,
            total: total,
            paid: paid
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            Swal.fire({
                title: 'Berhasil! 🎉',
                html: `
                    <div class="text-start">
                        <div class="mb-2">
                            <span class="text-muted">Invoice:</span><br>
                            <strong>${res.invoice_code}</strong>
                        </div>
                        <div>
                            <span class="text-muted">Kembalian:</span><br>
                            <strong class="text-success">Rp ${res.change.toLocaleString('id-ID')}</strong>
                        </div>
                    </div>
                `,
                icon: 'success',
                confirmButtonText: '<i class="bi bi-printer me-1"></i> Cetak Struk',
                confirmButtonColor: '#10b981',
                showCancelButton: true,
                cancelButtonText: 'Transaksi Baru'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(`/kasir/receipt/${res.transaction_id}`, '_blank');
                }
                window.location.href = '{{ route("kasir.index") }}';
            });
        } else {
            showNotification(res.message || 'Terjadi kesalahan', 'error');
            btn.disabled = false;
            btnText.style.display = 'inline-block';
            btnLoading.style.display = 'none';
        }
    })
    .catch(err => {
        showNotification('Terjadi kesalahan jaringan', 'error');
        btn.disabled = false;
        btnText.style.display = 'inline-block';
        btnLoading.style.display = 'none';
    });
}

// Show notification
function showNotification(message, type = 'info') {
    const colors = {
        success: '#10b981',
        error: '#ef4444',
        warning: '#f59e0b',
        info: '#3b82f6'
    };

    const icons = {
        success: 'check-circle',
        error: 'x-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };

    const container = document.getElementById('notification-container');
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.innerHTML = `
        <div class="alert alert-dismissible fade show" style="background: ${colors[type]}; color: white; border-radius: 12px; padding: 1rem 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
            <i class="bi bi-${icons[type]}"></i> ${message}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" style="font-size: 0.7rem;"></button>
        </div>
    `;

    container.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // F2 - Checkout
    if (e.key === 'F2') {
        e.preventDefault();
        const btn = document.getElementById('btn-checkout');
        if (!btn.disabled) {
            checkout();
        }
    }

    // F4 - Reset cart
    if (e.key === 'F4') {
        e.preventDefault();
        if (cart.length > 0) {
            Swal.fire({
                title: 'Reset Keranjang?',
                text: 'Semua item akan dihapus',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Reset',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#ef4444'
            }).then((result) => {
                if (result.isConfirmed) {
                    cart = [];
                    renderCart();
                    document.getElementById('paid').value = '';
                    document.getElementById('change-container').style.display = 'none';
                    showNotification('Keranjang direset', 'info');
                }
            });
        }
    }

    // Escape - Remove last item
    if (e.key === 'Escape') {
        e.preventDefault();
        if (cart.length > 0) {
            const lastItem = cart[cart.length - 1];
            removeFromCart(lastItem.id);
        }
    }

    // Enter - Focus payment input
    if (e.key === 'Enter' && cart.length > 0) {
        e.preventDefault();
        document.getElementById('paid').focus();
    }
});
</script>

</body>
</html>
