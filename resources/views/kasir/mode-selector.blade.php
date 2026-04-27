<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Bakso - Pilih Mode</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #ec4899;
            --secondary-dark: #db2777;
            --bg-gradient-start: #0f172a;
            --bg-gradient-end: #1e293b;
            --card-bg: rgba(255, 255, 255, 0.98);
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-primary);
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.15);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            font-size: 1.5rem;
            background: linear-gradient(135deg, #f97316, #ef4444);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            color: white;
        }

        .clock {
            font-size: 0.9rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.9);
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
        }

        .user-badge i {
            font-size: 1.1rem;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 8px;
            color: #fca5a5;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.3);
            border-color: rgba(239, 68, 68, 0.5);
            color: white;
        }

        .btn-logout i {
            font-size: 1rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.5rem;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.75rem;
            letter-spacing: -0.025em;
        }

        .header p {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 400;
        }

        /* Mode Cards */
        .mode-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            max-width: 900px;
            width: 100%;
        }

        .mode-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 2.5rem;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .mode-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .mode-card.take-away::before {
            background: linear-gradient(90deg, var(--secondary), var(--secondary-dark));
        }

        .mode-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 48px rgba(0, 0, 0, 0.25);
            border-color: transparent;
        }

        .mode-card:hover::before {
            transform: scaleX(1);
        }

        .mode-icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .mode-icon-wrapper.dine-in {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: var(--primary);
        }

        .mode-icon-wrapper.take-away {
            background: linear-gradient(135deg, #fce7f3, #fbcfe8);
            color: var(--secondary);
        }

        .mode-icon-wrapper i {
            font-size: 2.5rem;
        }

        .mode-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--text-primary);
        }

        .mode-description {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .mode-action {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .mode-action-text {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .mode-action-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: var(--primary);
            color: white;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .mode-card.take-away .mode-action-button {
            background: var(--secondary);
        }

        .mode-action-button:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .mode-action-button i {
            transition: transform 0.2s ease;
        }

        .mode-card:hover .mode-action-button i {
            transform: translateX(4px);
        }

        /* Keyboard Shortcuts */
        .shortcuts {
            margin-top: 3rem;
            text-align: center;
        }

        .shortcuts-text {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.875rem;
        }

        .kbd {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            color: rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.2);
            font-family: 'Inter', monospace;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }

            .header p {
                font-size: 1rem;
            }

            .mode-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .mode-card {
                padding: 2rem;
            }

            .navbar-info {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-end;
            }

            .clock {
                font-size: 0.8rem;
                padding: 0.375rem 0.75rem;
            }

            .user-badge {
                padding: 0.375rem 0.75rem;
                font-size: 0.8rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mode-card {
            animation: fadeIn 0.5s ease-out;
        }

        .mode-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .mode-card:nth-child(2) {
            animation-delay: 0.2s;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar px-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('kasir.mode') }}">
                <i class="bi bi-cup-hot-fill"></i>
                <span>POS Bakso Yulia</span>
            </a>
            <div class="navbar-info">
                <div class="clock" id="clock">--:--:--</div>
                <div class="user-badge">
                    <i class="bi bi-person-circle"></i>
                    <span>{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('pos.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Pilih Mode Transaksi</h1>
            <p>Pilih jenis layanan untuk memulai transaksi</p>
        </div>

        <div class="mode-grid">
            <!-- Dine-In -->
            <a href="{{ route('kasir.dine-in.tables') }}" class="mode-card">
                <div class="mode-icon-wrapper dine-in">
                    <i class="bi bi-shop"></i>
                </div>
                <div class="mode-title">Dine-In</div>
                <div class="mode-description">
                    Pelanggan duduk di meja, order dilayani, dan bayar di akhir. Cocok untuk makan di tempat.
                </div>
                <div class="mode-action">
                    <span class="mode-action-text">Mulai transaksi</span>
                    <div class="mode-action-button">
                        <span>Lanjutkan</span>
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </a>

            <!-- Take Away -->
            <a href="{{ route('kasir.index') }}" class="mode-card take-away">
                <div class="mode-icon-wrapper take-away">
                    <i class="bi bi-bag-fill"></i>
                </div>
                <div class="mode-title">Take Away</div>
                <div class="mode-description">
                    Pelanggan pesan dan bayar langsung untuk dibawa pulang. Proses cepat dan praktis.
                </div>
                <div class="mode-action">
                    <span class="mode-action-text">Mulai transaksi</span>
                    <div class="mode-action-button">
                        <span>Lanjutkan</span>
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="shortcuts">
            <p class="shortcuts-text">
                Tekan <kbd class="kbd">1</kbd> untuk Dine-In &nbsp;|&nbsp;
                Tekan <kbd class="kbd">2</kbd> untuk Take Away
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === '1') {
                e.preventDefault();
                window.location.href = "{{ route('kasir.dine-in.tables') }}";
            } else if (e.key === '2') {
                e.preventDefault();
                window.location.href = "{{ route('kasir.index') }}";
            }
        });
    </script>
</body>
</html>
