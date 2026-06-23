<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApotekOWI — Sistem Prediksi Stok</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg-base: #080e1a;
            --bg-surface: #0e1829;
            --bg-card: #111f35;
            --border: #1e3050;
            --border-glow: rgba(6, 182, 212, 0.25);
            --text-primary: #e8f0fe;
            --text-secondary: #7a9bbf;
            --text-muted: #3d5a7a;
            --teal: #06b6d4;
            --teal-glow: rgba(6, 182, 212, 0.12);
            --amber: #f59e0b;
            --red: #f43f5e;
            --green: #10b981;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            font-family: 'Sora', sans-serif;
        }

        body {
            background: var(--bg-base);
            color: var(--text-primary);
            font-family: 'Sora', sans-serif;
        }

        /* Sidebar */
        #sidebar {
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
        }

        .sidebar-logo {
            border-bottom: 1px solid var(--border);
            padding: 22px 24px;
        }

        .logo-mark {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--teal), #0891b2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
            letter-spacing: -0.5px;
            box-shadow: 0 0 18px rgba(6, 182, 212, 0.3);
            flex-shrink: 0;
        }

        .logo-text {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }

        .logo-text span {
            color: var(--teal);
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0 8px;
            margin: 18px 0 6px;
            display: block;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--text-secondary);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 2px;
            transition: all .15s;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: var(--bg-card);
            color: var(--text-primary);
        }

        .nav-link.active {
            background: var(--teal-glow);
            color: var(--teal);
            border-color: var(--border-glow);
        }

        .nav-link svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.75;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .nav-badge {
            margin-left: auto;
            font-size: 10px;
            font-family: 'JetBrains Mono', monospace;
            background: var(--red);
            color: #fff;
            padding: 2px 6px;
            border-radius: 20px;
            font-weight: 600;
        }

        .nav-badge.teal-badge {
            background: var(--teal);
            color: #000;
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        /* Topbar */
        #topbar {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
        }

        /* Main content */
        #mainContent {
            background: var(--bg-base);
        }

        /* Alert banners */
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-left: 3px solid var(--green);
            color: #6ee7b7;
            border-radius: 8px;
        }

        .alert-error {
            background: rgba(244, 63, 94, 0.1);
            border-left: 3px solid var(--red);
            color: #fda4af;
            border-radius: 8px;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 2px;
        }

        /* Mobile hamburger */
        #mobileTopbar {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
        }

        #sidebarOverlay {
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
        }

        /* Pulse animation for critical indicator */
        @keyframes pulse-red {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(244, 63, 94, .5);
            }

            50% {
                box-shadow: 0 0 0 6px rgba(244, 63, 94, 0);
            }
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background: var(--red);
            border-radius: 50%;
            animation: pulse-red 1.5s ease infinite;
            display: inline-block;
            flex-shrink: 0;
        }

        /* Card hover */
        .dark-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            transition: border-color .15s, transform .15s;
        }

        .dark-card:hover {
            border-color: rgba(255, 255, 255, .1);
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden">

    {{-- Mobile Overlay --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-60 flex flex-col h-screen shadow-2xl
               transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out">

        {{-- Logo --}}
        <div class="sidebar-logo flex items-center gap-3 shrink-0">
            <div class="logo-mark"
                style="display: flex; justify-content: center; align-items: center; width: 40px; height: 40px; background-color: var(--teal-glow); border-radius: 8px;">
                <svg style="width: 18px; height: 18px;" viewBox="0 0 24 24" stroke="currentColor" fill="none"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <path d="M9 22V12h6v10" />
                    <line x1="10" y1="15" x2="14" y2="15" />
                    <line x1="12" y1="13" x2="12" y2="17" />
                </svg>
            </div>
            <span class="logo-text">Apotek<span>OWI</span></span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto">
            <span class="nav-section-label">Utama</span>
            <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
                Dashboard
            </a>
            <a href="/stok-obat" class="nav-link {{ request()->is('stok-obat*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z" />
                </svg>
                Stok Obat
            </a>
            <a href="/supplier" class="nav-link {{ request()->is('supplier*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <circle cx="9" cy="7" r="4" />
                    <path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2" />
                    <path d="M16 3.13a4 4 0 010 7.75M21 21v-2a4 4 0 00-3-3.87" />
                </svg>
                Supplier
            </a>

            <span class="nav-section-label">Transaksi</span>
            <a href="/kasir" class="nav-link {{ request()->is('kasir*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <rect x="2" y="7" width="20" height="14" rx="2" />
                    <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
                </svg>
                Penjualan
                <span class="nav-badge" style="background:var(--green);font-size:9px"></span>
            </a>
            <a href="/barang-masuk" class="nav-link {{ request()->is('barang-masuk*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
                Barang Masuk
            </a>
        </nav>

        {{-- User Footer --}}
        <div class="sidebar-footer shrink-0">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="min-w-0">
                <p style="font-size:12px;font-weight:600;color:var(--text-primary);">{{ auth()->user()->name }}</p>
                <p style="font-size:11px;color:var(--text-muted);">Admin</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                @csrf
                <button type="submit" title="Keluar"
                    style="color:var(--text-muted);font-size:11px;background:none;border:0;padding:4px;cursor:pointer;">Keluar</button>
            </form>
        </div>
    </aside>

    {{-- MAIN WRAPPER --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        {{-- Mobile Header --}}
        <header id="mobileTopbar" class="px-4 py-3 flex items-center justify-between md:hidden shrink-0">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="p-2 -ml-2 rounded-lg hover:bg-white/5 transition-colors"
                    style="color:var(--text-secondary)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="logo-text text-sm">Apotek<span>AI</span></span>
            </div>
            <div class="pulse-dot"></div>
        </header>

        {{-- Page Content --}}
        <main id="mainContent" class="flex-1 overflow-x-hidden overflow-y-auto">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mx-6 mt-6 p-4 alert-success text-sm font-medium flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mx-6 mt-6 p-4 alert-error text-sm font-medium flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Yield Content --}}
            <div class="p-6 md:p-8 pb-10">
                @yield('content')
            </div>

        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>

</html>
