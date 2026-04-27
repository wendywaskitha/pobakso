<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kasir Bakso - Meja #{{ $table->nomor_meja }}</title>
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

        .pos-container {
            padding: 1.5rem;
            max-width: 1920px;
            margin: 0 auto;
        }

        .search-wrapper {
            position: relative;
            margin-bottom: 1rem;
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
            margin-bottom: 1rem;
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
            height: 150px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .menu-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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

        .btn-pay {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.125rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: var(--shadow-md);
        }

        .btn-pay:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }

        .btn-pay:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.6875rem;
            font-weight: 600;
        }

        @media (max-width: 991px) {
            .cart-panel {
                position: relative;
                top: 0;
                height: auto;
                margin-top: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="#" onclick="history.back(); return false;">
                <i class="bi bi-arrow-left-circle"></i>
                <span>Pilih Meja</span>
            </a>
            <div class="nav-info">
                <div class="nav-item-info">
                    <i class="bi bi-shop"></i>
                    <span>Meja #{{ $table->nomor_meja }}</span>
                </div>
                <div class="nav-item-info">
                    <i class="bi bi-clock"></i>
                    <span id="clock">--:--:--</span>
                </div>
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
                <span class="user-badge">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->name }}
                </span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="pos-container">
        <div class="row g-4">
            <!-- Left: Menu Grid -->
            <div class="col-lg-8">
                <!-- Search -->
                <div class="search-wrapper">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchMenu" class="search-input" placeholder="Cari menu...">
                </div>

                <!-- Category Filter -->
                @if(isset($categories) && $categories->count() > 0)
                <div class="category-filter" id="categoryFilter">
                    <div class="category-chip active" data-category="all" onclick="filterByCategory('all')">
                        <i class="bi bi-grid-fill"></i>
                        <span>Semua</span>
                        <span class="count" id="count-all">{{ $menus->count() }}</span>
                    </div>
                    @forelse($categories as $category)
                    <div class="category-chip" data-category="{{ $category->id }}" onclick="filterByCategory({{ $category->id }})">
                        @php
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
                @endif

                <!-- Menu Grid -->
                <div class="menu-grid" id="menuGrid">
                    @foreach($menus as $menu)
                        <div class="menu-card"
                             onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, {{ $menu->cost_price }})"
                             data-name="{{ strtolower($menu->name) }}"
                             data-category-id="{{ $menu->category_id ?? '' }}">
                            <div class="menu-card-image">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}">
                                @else
                                    <i class="bi bi-cup-hot-fill"></i>
                                @endif
                            </div>
                            <div class="menu-card-body">
                                <div class="menu-card-title">{{ $menu->name }}</div>
                                <div class="menu-card-price">
                                    {{ number_format($menu->price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right: Cart Panel -->
            <div class="col-lg-4">
                <div class="cart-panel">
                    <div class="cart-header">
                        <h4>
                            <i class="bi bi-cart3"></i>
                            <span>Order Meja #{{ $table->nomor_meja }}</span>
                        </h4>
                        <span class="cart-count" id="cartCount">{{ count($cartItems) }}</span>
                    </div>

                    <div class="cart-body" id="cartBody">
                        @if(count($cartItems) === 0)
                            <div class="cart-empty">
                                <i class="bi bi-cart-x"></i>
                                <p>Belum ada order</p>
                                <small>Klik menu untuk menambah</small>
                            </div>
                        @else
                            @foreach($cartItems as $item)
                                <div class="cart-item" data-menu-id="{{ $item['id'] }}">
                                    <div class="cart-item-header">
                                        <div class="cart-item-name">{{ $item['name'] }}</div>
                                        <div class="cart-item-subtotal">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                                    </div>
                                    <div class="cart-item-controls">
                                        <span class="cart-item-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                        @if($item['status'] === 'pending')
                                            <button class="qty-btn" onclick="updateQty('{{ $item['item_id'] }}', -1)">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <span class="qty-value" id="qty-{{ $item['item_id'] }}">{{ $item['qty'] }}</span>
                                            <button class="qty-btn" onclick="updateQty('{{ $item['item_id'] }}', 1)">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                            <button class="qty-btn remove" onclick="removeFromCart('{{ $item['item_id'] }}')" title="Hapus item">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <span class="status-badge bg-warning text-dark">Menunggu</span>
                                        @else
                                            <span class="status-badge bg-success text-white">Disajikan</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    @if(count($cartItems) > 0)
                        <div class="cart-footer">
                            <div class="cart-total">
                                <span class="cart-total-label">Total</span>
                                <span class="cart-total-value" id="totalAmount">Rp {{ number_format(array_sum(array_column($cartItems, 'subtotal')), 0, ',', '.') }}</span>
                            </div>
                            <button class="btn-pay" id="btnPay" onclick="showPaymentModal()">
                                <i class="bi bi-cash-coin me-2"></i>
                                Bayar Sekarang
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = @json($cartItems);
        let tableId = {{ $table->id }};

        // Update clock
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Search menu
        document.getElementById('searchMenu').addEventListener('input', function(e) {
            const search = e.target.value.toLowerCase();
            const activeCategory = document.querySelector('.category-chip.active')?.dataset.category || 'all';
            
            // Recount visible items
            const counts = {};
            document.querySelectorAll('.menu-card').forEach(card => {
                const name = card.dataset.name;
                const itemCategoryId = card.dataset.categoryId || 'uncategorized';
                const matchesSearch = name.includes(search);
                
                if (activeCategory === 'all' || itemCategoryId === activeCategory) {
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
            document.querySelectorAll('.menu-card').forEach(card => {
                const name = card.dataset.name;
                const categoryId = card.dataset.categoryId;
                const matchesSearch = name.includes(search);
                const matchesCategory = activeCategory === 'all' || categoryId === activeCategory;
                card.style.display = (matchesSearch && matchesCategory) ? 'block' : 'none';
            });
        });

        // Filter by category
        let activeCategory = 'all';

        function filterByCategory(categoryId) {
            activeCategory = categoryId.toString();
            const searchTerm = document.getElementById('searchMenu').value.toLowerCase();
            
            // Update active chip
            document.querySelectorAll('.category-chip').forEach(chip => {
                chip.classList.remove('active');
            });
            document.querySelector(`.category-chip[data-category="${categoryId}"]`)?.classList.add('active');
            
            // Recount visible items per category
            const counts = {};
            document.querySelectorAll('.menu-card').forEach(card => {
                const name = card.dataset.name;
                const itemCategoryId = card.dataset.categoryId || 'uncategorized';
                const matchesSearch = name.includes(searchTerm);
                
                if (!counts[itemCategoryId]) counts[itemCategoryId] = 0;
                if (matchesSearch) counts[itemCategoryId]++;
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
            document.querySelectorAll('.menu-card').forEach(card => {
                const name = card.dataset.name;
                const itemCategoryId = card.dataset.categoryId;
                const matchesSearch = name.includes(searchTerm);
                const matchesCategory = activeCategory === 'all' || itemCategoryId === activeCategory;
                card.style.display = (matchesSearch && matchesCategory) ? 'block' : 'none';
            });
        }

        // Add to cart - INSTANT UI UPDATE (no reload)
        let tempIdCounter = Date.now();
        
        function addToCart(menuId, menuName, menuPrice, menuCostPrice) {
            // Optimistic UI update
            const existingItem = cart.find(item => item.id === menuId && item.status === 'pending');
            if (existingItem) {
                existingItem.qty++;
                existingItem.subtotal = existingItem.qty * existingItem.price;
            } else {
                // Generate temporary ID for new items (will be replaced by server ID)
                const tempId = 'temp_' + (tempIdCounter++);
                cart.push({
                    id: menuId,
                    name: menuName,
                    price: menuPrice,
                    qty: 1,
                    subtotal: menuPrice,
                    status: 'pending',
                    item_id: tempId
                });
            }
            renderCart();

            // Background sync to server
            fetch('/kasir/dine-in/{{ $table->id }}/order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    items: [{
                        id: menuId,
                        qty: 1,
                        price: menuPrice,
                        cost_price: menuCostPrice || 0
                    }]
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Show success toast
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: `${menuName} ditambahkan`
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                    location.reload();
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Terjadi kesalahan pada sistem', 'error');
                location.reload();
            });
        }

        // Update qty
        function updateQty(itemId, change) {
            const item = cart.find(i => String(i.item_id) === String(itemId));
            if (!item) return;

            item.qty += change;
            if (item.qty <= 0) {
                removeFromCart(itemId);
            } else {
                item.subtotal = item.qty * item.price;
                renderCart();
                syncCartToServer();
            }
        }

        // Remove from cart
        function removeFromCart(itemId) {
            const item = cart.find(i => String(i.item_id) === String(itemId));
            if (!item) return;

            Swal.fire({
                title: 'Hapus item?',
                text: `${item.name} akan dihapus dari order`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    cart = cart.filter(i => String(i.item_id) !== String(itemId));
                    renderCart();

                    fetch('/kasir/dine-in/item/' + itemId + '/remove', {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
                }
            });
        }

        // Render cart UI
        function renderCart() {
            const cartBody = document.getElementById('cartBody');
            const cartPanel = document.querySelector('.cart-panel');
            const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
            const count = cart.length;

            document.getElementById('cartCount').textContent = count;

            if (count === 0) {
                cartBody.innerHTML = `
                    <div class="cart-empty">
                        <i class="bi bi-cart-x"></i>
                        <p>Belum ada order</p>
                        <small>Klik menu untuk menambah</small>
                    </div>
                `;
                // Remove footer if exists
                document.querySelector('.cart-footer')?.remove();
                return;
            }

            cartBody.innerHTML = cart.map(item => `
                <div class="cart-item" data-menu-id="${item.item_id}">
                    <div class="cart-item-header">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-subtotal">Rp ${item.subtotal.toLocaleString('id-ID')}</div>
                    </div>
                    <div class="cart-item-controls">
                        <span class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</span>
                        ${item.status === 'pending' ? `
                            <button class="qty-btn" onclick="updateQty('${item.item_id}', -1)">
                                <i class="bi bi-dash"></i>
                            </button>
                            <span class="qty-value">${item.qty}</span>
                            <button class="qty-btn" onclick="updateQty('${item.item_id}', 1)">
                                <i class="bi bi-plus"></i>
                            </button>
                            <button class="qty-btn remove" onclick="removeFromCart('${item.item_id}')" title="Hapus item">
                                <i class="bi bi-trash"></i>
                            </button>
                            <span class="status-badge bg-warning text-dark">Menunggu</span>
                        ` : `
                            <span class="status-badge bg-success text-white">Disajikan</span>
                        `}
                    </div>
                </div>
            `).join('');

            // Update or create footer
            let cartFooter = document.querySelector('.cart-footer');
            if (!cartFooter) {
                cartFooter = document.createElement('div');
                cartFooter.className = 'cart-footer';
                cartPanel.appendChild(cartFooter);
            }
            
            cartFooter.innerHTML = `
                <div class="cart-total">
                    <span class="cart-total-label">Total</span>
                    <span class="cart-total-value" id="totalAmount">Rp ${total.toLocaleString('id-ID')}</span>
                </div>
                <button class="btn-pay" id="btnPay" onclick="showPaymentModal()">
                    <i class="bi bi-cash-coin me-2"></i>
                    Bayar Sekarang
                </button>
            `;
        }

        // Sync cart to server (debounced)
        let syncTimeout;
        function syncCartToServer() {
            clearTimeout(syncTimeout);
            syncTimeout = setTimeout(() => {
                // Send full cart sync if needed
            }, 1000);
        }

        // Show payment modal
        function showPaymentModal() {
            const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
            Swal.fire({
                title: 'Proses Pembayaran?',
                html: `<p>Total: <strong>Rp ${total.toLocaleString('id-ID')}</strong></p>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Bayar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/kasir/dine-in/{{ $table->id }}/payment';
                }
            });
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F2') {
                e.preventDefault();
                showPaymentModal();
            }
        });
    </script>
</body>
</html>
