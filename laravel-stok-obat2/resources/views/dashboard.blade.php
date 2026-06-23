@extends('layouts.app')

@section('content')
    <style>
        /* ── Design tokens (inherited from app.blade, redeclared for safety) ── */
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

        * {
            box-sizing: border-box;
        }

        /* ── Page Header ── */
        .dash-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 28px;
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

        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .hdr-btn {
            padding: 8px 16px;
            border-radius: var(--r-sm);
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--text-secondary);
            font-family: var(--sans);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all .15s;
            text-decoration: none;
        }

        .hdr-btn:hover {
            border-color: rgba(255, 255, 255, .15);
            color: var(--text-primary);
        }

        .hdr-btn.primary {
            border-color: var(--border-glow);
            background: var(--teal-glow);
            color: var(--teal);
        }

        .hdr-btn.primary:hover {
            background: var(--teal);
            color: #000;
        }

        .hdr-btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        /* ── KPI Grid ── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        @media(max-width:1024px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:640px) {
            .kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: border-color .15s, transform .15s;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            pointer-events: none;
            opacity: .07;
        }

        .kpi-card.c-teal::before {
            background: var(--teal);
        }

        .kpi-card.c-red::before {
            background: var(--red);
        }

        .kpi-card.c-amber::before {
            background: var(--amber);
        }

        .kpi-card.c-purple::before {
            background: var(--purple);
        }

        .kpi-card:hover {
            border-color: rgba(255, 255, 255, .12);
            transform: translateY(-1px);
        }

        .kpi-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .kpi-icon {
            width: 38px;
            height: 38px;
            border-radius: var(--r-sm);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .kpi-icon svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kpi-icon.i-teal {
            background: var(--teal-glow);
            border: 1px solid rgba(6, 182, 212, .2);
            color: var(--teal);
        }

        .kpi-icon.i-red {
            background: var(--red-glow);
            border: 1px solid rgba(244, 63, 94, .2);
            color: var(--red);
        }

        .kpi-icon.i-amber {
            background: var(--amber-glow);
            border: 1px solid rgba(245, 158, 11, .2);
            color: var(--amber);
        }

        .kpi-icon.i-purple {
            background: var(--purple-glow);
            border: 1px solid rgba(139, 92, 246, .2);
            color: var(--purple);
        }

        .kpi-trend {
            font-size: 10px;
            font-family: var(--mono);
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 20px;
        }

        .kpi-trend.up {
            background: var(--green-glow);
            color: var(--green);
        }

        .kpi-trend.down {
            background: var(--red-glow);
            color: var(--red);
        }

        .kpi-trend.ai {
            background: var(--purple-glow);
            color: var(--purple);
        }

        .kpi-trend.stable {
            background: rgba(122, 155, 191, .1);
            color: var(--text-secondary);
        }

        .kpi-label {
            font-size: 11px;
            color: var(--text-secondary);
            font-weight: 500;
            margin-bottom: 5px;
        }

        .kpi-value {
            font-family: var(--mono);
            font-size: 28px;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -1.5px;
            line-height: 1;
        }

        .kpi-value .unit {
            font-size: 12px;
            font-weight: 400;
            color: var(--text-muted);
            letter-spacing: 0;
            margin-left: 4px;
        }

        .kpi-sub {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* ── Middle row ── */
        .mid-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 14px;
            margin-bottom: 24px;
        }

        @media(max-width:1024px) {
            .mid-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Dark card base ── */
        .d-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 22px;

            /* --- FIX RESPONSIVE --- */
            min-width: 0;
            /* Wajib agar elemen Grid bisa mengecil */
            overflow: hidden;
            /* Memotong sisa elemen yang mencoba keluar */
            box-sizing: border-box;
        }

        .d-card.red-border {
            border-color: rgba(244, 63, 94, .25);
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            /* Tambahkan ini agar aman di layar super kecil */
            gap: 10px;
            /* Tambahkan jarak jika elemen turun ke bawah */
        }

        .card-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.3px;
        }

        .card-sub {
            font-size: 11px;
            color: var(--text-muted);
            font-family: var(--mono);
            margin-top: 2px;
        }

        .see-all {
            font-size: 11px;
            color: var(--teal);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .see-all:hover {
            text-decoration: underline;
        }

        /* Filter tabs */
        .filter-tabs {
            display: flex;
            gap: 4px;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            padding: 3px;
            border-radius: var(--r-sm);
        }

        .ftab {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            font-family: var(--mono);
            cursor: pointer;
            color: var(--text-secondary);
            transition: all .15s;
            border: 1px solid transparent;
            background: none;
        }

        .ftab.active {
            background: var(--teal-glow);
            color: var(--teal);
            border-color: var(--border-glow);
        }

        .ftab:hover:not(.active) {
            color: var(--text-primary);
        }


        /* Chart */
        .chart-wrap {
            position: relative;
            height: 280px;
            width: 100%;
            max-width: 100%;
            /* Pastikan grafik tidak melewati batas card */
        }

        /* Tambahan penyesuaian tinggi chart di layar kecil (Mobile) */
        @media(max-width: 640px) {
            .chart-wrap {
                height: 220px;
            }
        }

        /* Restock items */
        .restock-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
            max-height: 280px;
            overflow-y: auto;
        }

        .restock-item {
            padding: 12px;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            transition: border-color .15s;
        }

        .restock-item:hover {
            border-color: rgba(244, 63, 94, .3);
        }

        .restock-item-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 7px;
        }

        .restock-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .restock-qty {
            font-size: 11px;
            font-family: var(--mono);
            color: var(--red);
            font-weight: 600;
        }

        .stock-bar-bg {
            height: 3px;
            background: var(--bg-base);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .stock-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--red), #fb7185);
            border-radius: 2px;
        }

        .ai-btn {
            width: 100%;
            padding: 7px;
            border-radius: 6px;
            border: 1px solid rgba(6, 182, 212, .3);
            background: var(--teal-glow);
            color: var(--teal);
            font-family: var(--sans);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .ai-btn:hover {
            background: var(--teal);
            color: #000;
        }

        /* ── Bottom tables ── */
        .bot-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        @media(max-width:900px) {
            .bot-grid {
                grid-template-columns: 1fr;
            }
        }

        .dash-table {
            width: 100%;
            border-collapse: collapse;
        }

        .dash-table th {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .8px;
            padding: 0 10px 11px;
            text-align: left;
            white-space: nowrap;
            border-bottom: 1px solid var(--border);
        }

        .dash-table th:first-child {
            padding-left: 0;
        }

        .dash-table th:last-child {
            padding-right: 0;
        }

        .dash-table td {
            padding: 10px 10px;
            font-size: 12px;
            color: var(--text-secondary);
            border-top: 1px solid rgba(30, 48, 80, .6);
            vertical-align: middle;
        }

        .dash-table td:first-child {
            padding-left: 0;
        }

        .dash-table td:last-child {
            padding-right: 0;
        }

        .dash-table tr:last-child td {
            border-bottom: none;
        }

        .td-bold {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 13px;
        }

        .td-mono {
            font-family: var(--mono);
            font-size: 12px;
        }

        .td-date {
            font-family: var(--mono);
            font-size: 11px;
            color: var(--text-muted);
        }

        .td-pred {
            font-family: var(--mono);
            font-size: 13px;
            font-weight: 600;
            color: var(--teal);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            font-family: var(--mono);
        }

        .badge-teal {
            background: var(--teal-glow);
            color: var(--teal);
            border: 1px solid rgba(6, 182, 212, .2);
        }

        .badge-amber {
            background: var(--amber-glow);
            color: var(--amber);
            border: 1px solid rgba(245, 158, 11, .2);
        }

        .badge-green {
            background: var(--green-glow);
            color: var(--green);
            border: 1px solid rgba(16, 185, 129, .2);
        }

        .badge-red {
            background: var(--red-glow);
            color: var(--red);
            border: 1px solid rgba(244, 63, 94, .2);
        }

        .badge-purple {
            background: var(--purple-glow);
            color: var(--purple);
            border: 1px solid rgba(139, 92, 246, .2);
        }
    </style>

    {{-- ╔══════════════════════════════════════════════╗ --}}
    {{-- ║ PAGE HEADER ║ --}}
    {{-- ╚══════════════════════════════════════════════╝ --}}
    <div class="dash-header">
        <div>
            <h1 class="dash-title">Dashboard Utama</h1>
            <p class="dash-sub">{{ $today->translatedFormat('l, d F Y') }} &middot; Data per
                hari ini</p>
        </div>
    </div>

    {{-- ╔══════════════════════════════════════════════╗ --}}
    {{-- ║ KPI CARDS ║ --}}
    {{-- ╚══════════════════════════════════════════════╝ --}}
    <div class="kpi-grid">

        {{-- Penjualan Hari Ini --}}
        <div class="kpi-card c-teal">
            <div class="kpi-top">
                <div class="kpi-icon i-teal">
                    <svg viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0" />
                    </svg>
                </div>
                <span class="kpi-trend up">▲ Hari ini</span>
            </div>
            <p class="kpi-label">Penjualan Hari Ini</p>
            <p class="kpi-value">{{ $totalPenjualanHariIni }}<span class="unit">pcs</span></p>
            <p class="kpi-sub">Total unit keluar hari ini</p>
        </div>

        {{-- Stok Kritis --}}
        <div class="kpi-card c-red">
            <div class="kpi-top">
                <div class="kpi-icon i-red">
                    <svg viewBox="0 0 24 24">
                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
                <span class="kpi-trend down">⚠ Kritis</span>
            </div>
            <p class="kpi-label">Obat Stok Kritis</p>
            <p class="kpi-value">{{ $obatKritis }}<span class="unit">jenis</span></p>
            <p class="kpi-sub">Stok di bawah batas minimal</p>
        </div>

        {{-- Total Master Obat --}}
        <div class="kpi-card c-amber">
            <div class="kpi-top">
                <div class="kpi-icon i-amber">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2a10 10 0 100 20A10 10 0 0012 2zM12 6v6l4 2" />
                    </svg>
                </div>
                <span class="kpi-trend stable">— Stabil</span>
            </div>
            <p class="kpi-label">Total Master Obat</p>
            <p class="kpi-value">{{ $totalObat }}<span class="unit">jenis</span></p>
            <p class="kpi-sub">Terdaftar dalam sistem</p>
        </div>

        {{-- Prediksi Terkunci --}}
        <div class="kpi-card c-purple">
            <div class="kpi-top">
                <div class="kpi-icon i-purple">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4l3 3" />
                    </svg>
                </div>
                <span class="kpi-trend ai">AI Aktif</span>
            </div>
            <p class="kpi-label">Prediksi AI Terkunci</p>
            <p class="kpi-value">{{ $prediksiTerkunci }}<span class="unit">log</span></p>
            <p class="kpi-sub">Random Forest tersimpan</p>
        </div>

    </div>

    {{-- ╔══════════════════════════════════════════════╗ --}}
    {{-- ║ CHART + RESTOCK PANEL ║ --}}
    {{-- ╚══════════════════════════════════════════════╝ --}}
    <div class="mid-grid">

        {{-- Sales Chart --}}
        <div class="d-card">
            <div class="card-head">
                <div>
                    <p class="card-title">Tren Volume Penjualan</p>
                    <p class="card-sub">Total unit terjual per periode</p>
                </div>
                <div class="filter-tabs">
                    <button class="ftab active" onclick="switchFilter('7D',this)">7D</button>
                    <button class="ftab" onclick="switchFilter('7M',this)">7M</button>
                    <button class="ftab" onclick="switchFilter('7Y',this)">7Y</button>
                </div>
            </div>
            <div class="chart-wrap">
                <canvas id="mainChart" role="img" aria-label="Grafik tren volume penjualan obat per periode">Data tren
                    penjualan.</canvas>
            </div>
        </div>

        {{-- Restock Panel --}}
        <div class="d-card red-border" style="display:flex;flex-direction:column;">
            <div class="card-head" style="margin-bottom:14px;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="pulse-dot"></span>
                    <p class="card-title" style="color:var(--red);">Perlu Restock Segera</p>
                </div>
                <span class="badge badge-red">{{ $obatKritis }} item</span>
            </div>
            <div class="restock-list">
                @forelse($daftarObatKritis as $o)
                    @php
                        $batas = 10;  //ambang batas kritis
                        $pct = $batas > 0 ? min(100, round(($o->stok_sekarang / $batas) * 100)) : 0;
                    @endphp
                    <div class="restock-item">
                        <div class="restock-item-top">
                            <p class="restock-name">{{ $o->nama_obat }}</p>
                            <p class="restock-qty">Sisa {{ $o->stok_sekarang }} {{ $o->satuan }}</p>
                        </div>
                        <div class="stock-bar-bg">
                            {{-- PENYELESAIAN ERROR VS CODE: String CSS dibungkus tag Blade secara utuh --}}
                            <div class="stock-bar-fill" style="width: <?= $pct ?>%;"></div>
                        </div>
                        <a href="/dashboard-prediksi/{{ $o->id }}" class="ai-btn">Analisis AI →</a>
                    </div>
                @empty
                    <div style="text-align:center;padding:24px;color:var(--text-muted);font-size:13px;">
                        <svg style="width:32px;height:32px;margin:0 auto 8px;display:block;stroke:var(--green);fill:none;stroke-width:1.5;"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Semua stok dalam kondisi aman
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ╔══════════════════════════════════════════════╗ --}}
    {{-- ║ RECENT SALES + AI LOG ║ --}}
    {{-- ╚══════════════════════════════════════════════╝ --}}
    <div class="bot-grid">

        {{-- Penjualan Terbaru --}}
        <div class="d-card">
            <div class="card-head">
                <div>
                    <p class="card-title">Penjualan Terbaru</p>
                    <p class="card-sub">5 transaksi terakhir</p>
                </div>
            </div>
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Obat</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualanTerbaru as $p)
                        <tr>
                            <td class="td-date">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M') }}</td>
                            <td class="td-bold">{{ $p->obat->nama_obat }}</td>
                            <td>
                                <span class="td-mono" style="color:var(--teal);">{{ $p->jumlah }}</span>
                                <span style="font-size:10px;color:var(--text-muted);margin-left:2px;">pcs</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center;color:var(--text-muted);padding:20px 0;">Belum ada
                                transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Log Analisis AI --}}
        <div class="d-card">
            <div class="card-head">
                <div>
                    <p class="card-title">Log Analisis AI</p>
                    <p class="card-sub">Prediksi Random Forest tersimpan</p>
                </div>
                <span class="badge badge-purple">RF Model</span>
            </div>
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Obat</th>
                        <th>Periode</th>
                        <th>Prediksi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logAI as $l)
                        <tr>
                            <td class="td-bold">{{ $l->obat->nama_obat }}</td>
                            <td class="td-date">
                                {{ \Carbon\Carbon::parse($l->periode_mulai)->format('d M') }}
                                – {{ \Carbon\Carbon::parse($l->periode_selesai)->format('d M Y') }}
                            </td>
                            <td class="td-pred">{{ $l->total_prediksi }} <span
                                    style="font-size:10px;font-weight:400;color:var(--text-muted);">pcs</span></td>
                            <td><span class="badge badge-teal">Terkunci</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;color:var(--text-muted);padding:20px 0;">Belum ada log
                                prediksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- ╔══════════════════════════════════════════════╗ --}}
    {{-- ║ CHART SCRIPT ║ --}}
    {{-- ╚══════════════════════════════════════════════╝ --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let myChart;
        const ctx = document.getElementById('mainChart').getContext('2d');

        function buildChart(labels, data) {
            if (myChart) myChart.destroy();

            const grad = ctx.createLinearGradient(0, 0, 0, 300);
            grad.addColorStop(0, 'rgba(6,182,212,0.20)');
            grad.addColorStop(1, 'rgba(6,182,212,0.00)');

            myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Terjual (pcs)',
                        data,
                        borderColor: '#06b6d4',
                        backgroundColor: grad,
                        fill: true,
                        tension: 0.45,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#080e1a',
                        pointBorderColor: '#06b6d4',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#06b6d4',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    // --- TAMBAHAN ANIMASI ---
                    animation: {
                        duration: 1500, // Durasi animasi 1.5 detik
                        easing: 'easeOutQuart', // Animasi melambat di akhir agar terlihat elegan
                        y: {
                            from: 0 // Grafik selalu beranimasi naik dari titik 0
                        }
                    },
                    // ------------------------

                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#111f35',
                            borderColor: '#1e3050',
                            borderWidth: 1,
                            titleColor: '#7a9bbf',
                            bodyColor: '#e8f0fe',
                            titleFont: { family: 'JetBrains Mono', size: 11 },
                            bodyFont: { family: 'JetBrains Mono', size: 13, weight: '600' },
                            padding: 10,
                            callbacks: { label: i => ' ' + i.formattedValue + ' pcs' }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(30,48,80,0.7)', drawBorder: false },
                            ticks: { color: '#3d5a7a', font: { family: 'JetBrains Mono', size: 10 }, maxRotation: 0 }
                        },
                        y: {
                            grid: { color: 'rgba(30,48,80,0.7)', drawBorder: false },
                            ticks: { color: '#3d5a7a', font: { family: 'JetBrains Mono', size: 10 } },
                            beginAtZero: true // Diubah ke true agar sumbu Y konsisten dari 0
                        }
                    }
                }
            });
        }

        function switchFilter(filter, btn) {
            document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            fetch(`/api/chart-penjualan?filter=${filter}`)
                .then(r => r.json())
                .then(res => buildChart(res.labels, res.data));
        }

        // Init dengan 7D
        fetch('/api/chart-penjualan?filter=7D')
            .then(r => r.json())
            .then(res => buildChart(res.labels, res.data));
    </script>
@endsection
