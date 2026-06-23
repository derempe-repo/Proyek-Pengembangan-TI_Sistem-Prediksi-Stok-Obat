@extends('layouts.app')

@section('content')
    <style>
        :root {
            --bg-card: #111f35;
            --bg-surface: #0e1829;
            --bg-base: #080e1a;
            --border: #1e3050;
            --border-glow: rgba(6, 182, 212, .25);
            --text-primary: #e8f0fe;
            --text-secondary: #7a9bbf;
            --text-muted: #3d5a7a;
            --teal: #06b6d4;
            --teal-glow: rgba(6, 182, 212, .12);
            --amber: #f59e0b;
            --amber-glow: rgba(245, 158, 11, .12);
            --red: #f43f5e;
            --red-glow: rgba(244, 63, 94, .12);
            --green: #10b981;
            --green-glow: rgba(16, 185, 129, .12);
            --purple: #8b5cf6;
            --purple-glow: rgba(139, 92, 246, .12);
            --mono: 'JetBrains Mono', monospace;
            --sans: 'Sora', sans-serif;
            --r: 12px;
            --r-sm: 8px;
        }

        /* ── Header ── */
        .dash-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .dash-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.5px;
        }

        .dash-sub {
            font-size: 11px;
            color: var(--text-muted);
            font-family: var(--mono);
            margin-top: 3px;
        }

        /* ── Toolbar ── */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .search-wrap {
            flex: 1;
            min-width: 200px;
            max-width: 360px;
            position: relative;
        }

        .search-wrap svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            stroke: var(--text-muted);
            fill: none;
            stroke-width: 2;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            color: var(--text-primary);
            font-family: var(--sans);
            font-size: 13px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .search-input::placeholder {
            color: var(--text-muted);
        }

        .search-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, .1);
        }

        .filter-btn {
            padding: 8px 14px;
            border-radius: var(--r-sm);
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--text-secondary);
            font-family: var(--sans);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
        }

        .filter-btn:hover,
        .filter-btn.active {
            border-color: var(--teal);
            color: var(--teal);
            background: var(--teal-glow);
        }

        .filter-btn.red-filter:hover,
        .filter-btn.red-filter.active {
            border-color: var(--red);
            color: var(--red);
            background: var(--red-glow);
        }

        .stock-count {
            margin-left: auto;
            font-size: 11px;
            font-family: var(--mono);
            color: var(--text-muted);
            white-space: nowrap;
        }

        .stock-count span {
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* ── Table card ── */
        .table-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            overflow: hidden;
        }

        /* Responsive scroll wrapper */
        .table-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .s-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 540px;
        }

        .s-table th {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .8px;
            padding: 13px 18px;
            text-align: left;
            white-space: nowrap;
            border-bottom: 1px solid var(--border);
            background: var(--bg-surface);
        }

        .s-table th.center {
            text-align: center;
        }

        .s-table th.right {
            text-align: right;
        }

        .s-table td {
            padding: 13px 18px;
            font-size: 13px;
            color: var(--text-secondary);
            border-top: 1px solid rgba(30, 48, 80, .6);
            vertical-align: middle;
        }

        .s-table tr:last-child td {
            border-bottom: none;
        }

        .s-table tbody tr {
            transition: background .1s;
        }

        .s-table tbody tr:hover td {
            background: rgba(17, 31, 53, .7);
        }

        .s-table tbody tr.hidden-row {
            display: none;
        }

        .td-no {
            font-family: var(--mono);
            font-size: 11px;
            color: var(--text-muted);
            width: 40px;
        }

        .td-name {
            color: var(--text-primary);
            font-weight: 600;
        }

        .td-stock {
            text-align: center;
            font-family: var(--mono);
            font-weight: 600;
            font-size: 14px;
        }

        .td-stock .unit {
            font-size: 10px;
            font-weight: 400;
            color: var(--text-muted);
            margin-left: 3px;
        }

        .td-status {
            text-align: center;
        }

        .td-action {
            text-align: right;
        }

        /* Stock level bar inline */
        .stock-cell {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .mini-bar-bg {
            width: 60px;
            height: 3px;
            background: var(--bg-base);
            border-radius: 2px;
            overflow: hidden;
        }

        .mini-bar-fill {
            height: 100%;
            border-radius: 2px;
            transition: width .3s;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            font-family: var(--mono);
        }

        .badge-red {
            background: var(--red-glow);
            color: var(--red);
            border: 1px solid rgba(244, 63, 94, .2);
        }

        .badge-green {
            background: var(--green-glow);
            color: var(--green);
            border: 1px solid rgba(16, 185, 129, .2);
        }

        .badge-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        /* Action button */
        .ai-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: var(--r-sm);
            border: 1px solid rgba(6, 182, 212, .3);
            background: var(--teal-glow);
            color: var(--teal);
            font-family: var(--sans);
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: all .15s;
            white-space: nowrap;
        }

        .ai-btn:hover {
            background: var(--teal);
            color: #000;
        }

        .ai-btn svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
        }

        /* Empty state */
        .empty-row td {
            text-align: center;
            padding: 48px 20px;
            color: var(--text-muted);
            font-size: 13px;
        }

        /* ── Summary chips ── */
        .summary-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .summary-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: var(--r-sm);
            background: var(--bg-card);
            border: 1px solid var(--border);
            font-size: 12px;
            font-family: var(--mono);
        }

        .summary-chip .chip-num {
            font-size: 16px;
            font-weight: 700;
        }

        .summary-chip .chip-label {
            color: var(--text-muted);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .chip-teal {
            color: var(--teal);
        }

        .chip-red {
            color: var(--red);
        }

        .chip-green {
            color: var(--green);
        }
    </style>

    {{-- ── Page Header ── --}}
    <div class="dash-header">
        <div>
            <h1 class="dash-title">Data Stok Obat</h1>
            <p class="dash-sub">Pantau ketersediaan &amp; jalankan analisis AI per produk</p>
        </div>
    </div>

    {{-- ── Summary chips ── --}}
    @php
        $totalObat = $obatList->count();
        $totalKritis = $obatList->where('stok_sekarang', '<', 10)->count();
        $totalAman = $totalObat - $totalKritis;
    @endphp
    <div class="summary-bar">
        <div class="summary-chip">
            <div>
                <div class="chip-num chip-teal">{{ $totalObat }}</div>
                <div class="chip-label">Total Obat</div>
            </div>
        </div>
        <div class="summary-chip">
            <div>
                <div class="chip-num chip-green">{{ $totalAman }}</div>
                <div class="chip-label">Stok Aman</div>
            </div>
        </div>
        <div class="summary-chip">
            <div>
                <div class="chip-num chip-red">{{ $totalKritis }}</div>
                <div class="chip-label">Stok Kritis</div>
            </div>
        </div>
    </div>

    {{-- ── Toolbar ── --}}
    <div class="toolbar">
        <div class="search-wrap">
            <svg viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            <input type="text" id="searchInput" class="search-input" placeholder="Cari nama obat..."
                oninput="filterTable()">
        </div>
        <button class="filter-btn active" id="btnSemua" onclick="setFilter('semua',this)">Semua</button>
        <button class="filter-btn red-filter" id="btnKritis" onclick="setFilter('kritis',this)">⚠ Kritis</button>
        <button class="filter-btn" id="btnAman" onclick="setFilter('aman',this)">✓ Aman</button>
        <span class="stock-count">Menampilkan <span id="visibleCount">{{ $obatList->count() }}</span> obat</span>
    </div>

    {{-- ── Table ── --}}
    <div class="table-card">
        <div class="table-scroll">
            <table class="s-table" id="stokTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Obat</th>
                        <th class="center">Sisa Stok</th>
                        <th class="center">Status</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($obatList as $index => $obat)
                        @php
                            $kritis = $obat->stok_sekarang < 10;
                            $maxRef = 100;
                            $barPct = min(100, round(($obat->stok_sekarang / $maxRef) * 100));
                            $barColor = $kritis ? 'var(--red)' : 'var(--green)';
                        @endphp
                        <tr data-nama="{{ strtolower($obat->nama_obat) }}" data-status="{{ $kritis ? 'kritis' : 'aman' }}">
                            <td class="td-no">{{ $index + 1 }}</td>
                            <td class="td-name">{{ $obat->nama_obat }}</td>
                            <td class="td-stock">
                                <div class="stock-cell">
                                    <span>{{ $obat->stok_sekarang }}<span class="unit">{{ $obat->satuan }}</span></span>
                                    <div class="mini-bar-bg">
                                        <div class="mini-bar-fill" style="width:{{ $barPct }}%;background:{{ $barColor }};">
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="td-status">
                                @if($kritis)
                                    <span class="badge badge-red">
                                        <span class="badge-dot"></span> Kritis
                                    </span>
                                @else
                                    <span class="badge badge-green">
                                        <span class="badge-dot"></span> Aman
                                    </span>
                                @endif
                            </td>
                            <td class="td-action">
                                <a href="/dashboard-prediksi/{{ $obat->id }}" class="ai-btn">
                                    <svg viewBox="0 0 24 24">
                                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                                    </svg>
                                    Analisis AI
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="5">Belum ada data obat terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let activeFilter = 'semua';

        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#tableBody tr[data-nama]');
            let visible = 0;

            rows.forEach(row => {
                const nama = row.dataset.nama;
                const status = row.dataset.status;
                const matchSearch = nama.includes(q);
                const matchFilter = (activeFilter === 'semua') || (status === activeFilter);
                const show = matchSearch && matchFilter;
                row.classList.toggle('hidden-row', !show);
                if (show) visible++;
            });
            document.getElementById('visibleCount').textContent = visible;
        }

        function setFilter(type, btn) {
            activeFilter = type;
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterTable();
        }
    </script>
@endsection