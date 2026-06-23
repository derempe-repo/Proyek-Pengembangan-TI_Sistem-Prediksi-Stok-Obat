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

        /* ── Page header ── */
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
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: all .15s;
        }

        .hdr-btn:hover {
            border-color: rgba(255, 255, 255, .15);
            color: var(--text-primary);
        }

        .hdr-btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        /* ── Hero card ── */
        .hero-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 22px 24px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .hero-obat-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.4px;
        }

        .hero-obat-name span {
            color: var(--teal);
        }

        .hero-meta {
            font-size: 11px;
            color: var(--text-muted);
            font-family: var(--mono);
            margin-top: 4px;
        }

        .hero-right {
            text-align: right;
        }

        .hero-pred-label {
            font-size: 11px;
            color: var(--text-muted);
            font-family: var(--mono);
        }

        .hero-pred-value {
            font-family: var(--mono);
            font-size: 28px;
            font-weight: 700;
            color: var(--teal);
            letter-spacing: -1px;
            margin-top: 2px;
        }

        /* ── KPI cards ── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        @media(max-width:768px) {
            .kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(min-width:480px) and (max-width:768px) {
            .kpi-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            opacity: .06;
            pointer-events: none;
        }

        .kpi-card.c-teal::before {
            background: var(--teal);
        }

        .kpi-card.c-purple::before {
            background: var(--purple);
        }

        .kpi-card.c-green::before {
            background: var(--green);
        }

        .kpi-label {
            font-size: 11px;
            color: var(--text-secondary);
            font-weight: 500;
            margin-bottom: 5px;
        }

        .kpi-value {
            font-family: var(--mono);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -.5px;
            line-height: 1;
        }

        .kpi-value.teal {
            color: var(--teal);
        }

        .kpi-value.purple {
            color: var(--purple);
        }

        .kpi-value.green {
            color: var(--green);
        }

        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--r-sm);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .kpi-icon svg {
            width: 20px;
            height: 20px;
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

        .kpi-icon.i-purple {
            background: var(--purple-glow);
            border: 1px solid rgba(139, 92, 246, .2);
            color: var(--purple);
        }

        .kpi-icon.i-green {
            background: var(--green-glow);
            border: 1px solid rgba(16, 185, 129, .2);
            color: var(--green);
        }

        /* Loading pulse */
        .loading-pulse {
            animation: lpulse 1.2s ease-in-out infinite;
            color: var(--text-muted) !important;
        }

        @keyframes lpulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .35
            }
        }

        /* ── Chart card ── */
        .chart-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 22px;
            margin-bottom: 20px;
        }

        .chart-card-head {
            margin-bottom: 18px;
        }

        .chart-card-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.3px;
        }

        .chart-legend {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: var(--text-secondary);
            font-family: var(--mono);
        }

        .legend-line {
            width: 24px;
            height: 2px;
            border-radius: 1px;
        }

        .legend-line.dashed {
            background: repeating-linear-gradient(90deg, var(--text-secondary) 0, var(--text-secondary) 5px, transparent 5px, transparent 10px);
        }

        .chart-wrap {
            position: relative;
            height: 320px;
        }

        .chart-loading {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-card);
            border-radius: var(--r-sm);
            z-index: 10;
        }

        .chart-loading-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .spinner {
            width: 28px;
            height: 28px;
            border: 2.5px solid var(--border);
            border-top-color: var(--teal);
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .chart-loading p {
            font-size: 12px;
            color: var(--text-muted);
            font-family: var(--mono);
        }

        /* ── Conclusion card ── */
        .conclusion-card {
            background: var(--bg-card);
            border: 1px solid rgba(6, 182, 212, .2);
            border-radius: var(--r);
            padding: 22px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .conclusion-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--teal);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .conclusion-title svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .conclusion-text {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.7;
            font-family: var(--sans);
            max-width: 600px;
        }

        .conclusion-text b {
            color: var(--text-primary);
            font-weight: 700;
        }

        /* ── Action buttons ── */
        .action-btns {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            flex-shrink: 0;
        }

        .act-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 18px;
            border-radius: var(--r-sm);
            font-family: var(--sans);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
            text-decoration: none;
            border: none;
        }

        .act-btn svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            flex-shrink: 0;
        }

        .act-btn.lock {
            background: var(--teal-glow);
            border: 1px solid var(--border-glow);
            color: var(--teal);
        }

        .act-btn.lock:hover:not(:disabled) {
            background: var(--teal);
            color: #000;
        }

        .act-btn.unlock {
            background: var(--red-glow);
            border: 1px solid rgba(244, 63, 94, .3);
            color: var(--red);
        }

        .act-btn.unlock:hover:not(:disabled) {
            background: var(--red);
            color: #fff;
        }

        .act-btn.restock {
            background: var(--green);
            border: 1px solid var(--green);
            color: #000;
        }

        .act-btn.restock:hover {
            background: #059669;
        }

        .act-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        /* ── Custom Modal ── */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .65);
            backdrop-filter: blur(4px);
            z-index: 9000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s;
        }

        .modal-backdrop.open {
            opacity: 1;
            pointer-events: all;
        }

        .modal-box {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 28px;
            max-width: 420px;
            width: 100%;
            transform: scale(.95);
            transition: transform .2s;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .5);
        }

        .modal-backdrop.open .modal-box {
            transform: scale(1);
        }

        .modal-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-icon svg {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .modal-icon.green {
            background: var(--green-glow);
            color: var(--green);
            border: 1px solid rgba(16, 185, 129, .2);
        }

        .modal-icon.red {
            background: var(--red-glow);
            color: var(--red);
            border: 1px solid rgba(244, 63, 94, .2);
        }

        .modal-icon.teal {
            background: var(--teal-glow);
            color: var(--teal);
            border: 1px solid rgba(6, 182, 212, .2);
        }

        .modal-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            text-align: center;
            letter-spacing: -.3px;
            margin-bottom: 8px;
        }

        .modal-body {
            font-size: 13px;
            color: var(--text-secondary);
            text-align: center;
            line-height: 1.65;
            margin-bottom: 22px;
        }

        .modal-body b {
            color: var(--text-primary);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .modal-btn {
            flex: 1;
            padding: 10px 16px;
            border-radius: var(--r-sm);
            font-family: var(--sans);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .modal-btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
        }

        .modal-btn.confirm-green {
            background: var(--green);
            color: #000;
        }

        .modal-btn.confirm-green:hover {
            background: #059669;
        }

        .modal-btn.confirm-red {
            background: var(--red);
            color: #fff;
        }

        .modal-btn.confirm-red:hover {
            background: #e11d48;
        }

        .modal-btn.confirm-teal {
            background: var(--teal);
            color: #000;
        }

        .modal-btn.confirm-teal:hover {
            background: #0891b2;
        }

        .modal-btn.cancel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            color: var(--text-secondary);
        }

        .modal-btn.cancel:hover {
            color: var(--text-primary);
        }
    </style>

    {{-- ══════════════════════════════════════════════ --}}
    {{-- ║ MODAL COMPONENTS ║ --}}
    {{-- ══════════════════════════════════════════════ --}}

    {{-- Modal: Konfirmasi Buka Kunci --}}
    <div class="modal-backdrop" id="modalKonfirmBuka">
        <div class="modal-box">
            <div class="modal-icon red">
                <svg viewBox="0 0 24 24">
                    <path
                        d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                </svg>
            </div>
            <div class="modal-title">Buka Kunci Prediksi?</div>
            <div class="modal-body">
                Seluruh data log prediksi untuk obat <b>{{ $obat->nama_obat }}</b> akan <b>dihapus permanen</b>
                dari sistem. Apakah Anda yakin?
            </div>
            <div class="modal-actions">
                <button class="modal-btn cancel" onclick="closeModal('modalKonfirmBuka')">Batal</button>
                <button class="modal-btn confirm-red" id="btnKonfirmBuka">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                    </svg>
                    Ya, Buka Kunci
                </button>
            </div>
        </div>
    </div>

    {{-- Modal: Sukses Simpan --}}
    <div class="modal-backdrop" id="modalSuksesSimpan">
        <div class="modal-box">
            <div class="modal-icon teal">
                <svg viewBox="0 0 24 24">
                    <path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
            </div>
            <div class="modal-title">Prediksi Berhasil Dikunci!</div>
            <div class="modal-body">
                Hasil prediksi untuk <b>{{ $obat->nama_obat }}</b> telah berhasil disimpan ke Log Analisis AI.
                Tombol <b>Buka Kunci</b> akan muncul untuk menghapus data ini.
            </div>
            <div class="modal-actions">
                <button class="modal-btn confirm-teal" onclick="closeModal('modalSuksesSimpan')">
                    <svg viewBox="0 0 24 24">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    {{-- Modal: Sukses Buka Kunci --}}
    <div class="modal-backdrop" id="modalSuksesBuka">
        <div class="modal-box">
            <div class="modal-icon green">
                <svg viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="modal-title">Kunci Berhasil Dibuka</div>
            <div class="modal-body">
                Seluruh log prediksi untuk <b>{{ $obat->nama_obat }}</b> telah dihapus.
                Anda dapat menyimpan hasil analisis baru kapan saja.
            </div>
            <div class="modal-actions">
                <button class="modal-btn confirm-green" onclick="closeModal('modalSuksesBuka')">
                    <svg viewBox="0 0 24 24">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════ --}}
    {{-- ║ PAGE CONTENT ║ --}}
    {{-- ══════════════════════════════════════════════ --}}

    {{-- Page Header --}}
    <div class="dash-header">
        <div>
            <h1 class="dash-title">Analisis & Prediksi AI</h1>
            <p class="dash-sub">Random Forest · Prediksi 30 hari ke depan</p>
        </div>
        <a href="/stok-obat" class="hdr-btn">
            <svg viewBox="0 0 24 24">
                <path d="M19 12H5M12 5l-7 7 7 7" />
            </svg>
            Kembali ke Stok Obat
        </a>
    </div>

    {{-- Hero identity card --}}
    <div class="hero-card">
        <div>
            <div class="hero-obat-name"><span>{{ $obat->nama_obat }}</span></div>
            <div class="hero-meta">
                ID Obat #{{ $obat->id }}
                &nbsp;·&nbsp;
                Stok saat ini: {{ $obat->stok_sekarang }} {{ $obat->satuan }}
            </div>
        </div>
        <div class="hero-right">
            <div class="hero-pred-label">Estimasi Kebutuhan <span id="rentangTanggal">...</span></div>
            <div id="totalPrediksi" class="hero-pred-value loading-pulse">Memuat...</div>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="kpi-grid">
        <div class="kpi-card c-teal">
            <div>
                <p class="kpi-label">Sisa Stok Saat Ini</p>
                <p class="kpi-value teal">{{ $obat->stok_sekarang }}
                    <span style="font-size:12px;font-weight:400;color:var(--text-muted)">{{ $obat->satuan }}</span>
                </p>
            </div>
            <div class="kpi-icon i-teal">
                <svg viewBox="0 0 24 24">
                    <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
        </div>
        <div class="kpi-card c-purple">
            <div>
                <p class="kpi-label">Estimasi Kebutuhan (AI)</p>
                <p id="cardTotalPrediksi" class="kpi-value purple loading-pulse">Menghitung...</p>
            </div>
            <div class="kpi-icon i-purple">
                <svg viewBox="0 0 24 24">
                    <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
        </div>
        <div class="kpi-card c-green">
            <div>
                <p class="kpi-label">Saran Pengadaan</p>
                <p id="cardSaranRestock" class="kpi-value green loading-pulse">Menghitung...</p>
            </div>
            <div class="kpi-icon i-green">
                <svg viewBox="0 0 24 24">
                    <path
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Chart card --}}
    <div class="chart-card">
        <div class="chart-card-head">
            <div class="chart-card-title">Grafik Historis & Prediksi Penjualan</div>
            <div class="chart-legend">
                <div class="legend-item">
                    <div class="legend-line dashed"></div>
                    Data Aktual (7 Hari Terakhir)
                </div>
                <div class="legend-item">
                    <div class="legend-line" style="background:var(--teal);height:3px;"></div>
                    Prediksi (30 Hari Ke Depan)
                </div>
            </div>
        </div>
        <div class="chart-wrap">
            <canvas id="prediksiChart" role="img" aria-label="Grafik prediksi stok {{ $obat->nama_obat }}"></canvas>
            <div class="chart-loading" id="loadingState">
                <div class="chart-loading-inner">
                    <div class="spinner"></div>
                    <p>Menghitung dengan Machine Learning...</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Conclusion & Actions --}}
    <div class="conclusion-card">
        <div style="flex:1;min-width:0;">
            <div class="conclusion-title">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 16v-4M12 8h.01" />
                </svg>
                Kesimpulan Analisis
            </div>
            <p id="teksKesimpulan" class="conclusion-text loading-pulse">
                Sedang merangkum hasil analisis Machine Learning...
            </p>
        </div>

        <div class="action-btns">
            @php
                // CEK LOG: hanya berdasarkan obat_id (tanpa filter tanggal). Selama ada entri log untuk obat ini → tampilkan Buka Kunci. 
                $logEksis = \App\Models\LogPrediksi::where('obat_id', $obat->id)->exists();
            @endphp

            {{-- Tombol Kunci & Simpan (hidden jika log sudah ada) --}}
            <button id="btnSimpanLog" class="act-btn lock" style="{{ $logEksis ? 'display:none' : 'display:inline-flex' }}">
                <svg viewBox="0 0 24 24">
                    <path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                Kunci & Simpan
            </button>

            {{-- Tombol Buka Kunci (hidden jika log belum ada) --}}
            <button id="btnBukaKunci" class="act-btn unlock"
                style="{{ $logEksis ? 'display:inline-flex' : 'display:none' }}">
                <svg viewBox="0 0 24 24">
                    <path
                        d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                </svg>
                Buka Kunci
            </button>

            {{-- Tombol Restock --}}
            <a href="/barang-masuk?obat_id={{ $obat->id }}" class="act-btn restock">
                <svg viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
                Restock
            </a>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════ --}}
    {{-- ║ SCRIPTS ║ --}}
    {{-- ══════════════════════════════════════════════ --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        /* ── Modal helpers ── */
        function openModal(id) { document.getElementById(id).classList.add('open'); }
        function closeModal(id) { document.getElementById(id).classList.remove('open'); }

        /* ── Main logic ── */
        document.addEventListener("DOMContentLoaded", function () {

            const obatId = "{{ $obat->id }}";
            const loadingState = document.getElementById('loadingState');
            const totalPrediksiEl = document.getElementById('totalPrediksi');
            const ctx = document.getElementById('prediksiChart').getContext('2d');
            const btnSimpan = document.getElementById('btnSimpanLog');
            const btnBuka = document.getElementById('btnBukaKunci');
            const btnKonfirmBuka = document.getElementById('btnKonfirmBuka');
            const origSimpan = btnSimpan.innerHTML;
            const origBuka = btnBuka.innerHTML;

            /* ── Fetch prediksi dari Python via Laravel ── */
            fetch(`/prediksi/${obatId}`)
                .then(response => response.json())
                .then(data => {
                    loadingState.style.display = 'none';

                    if (data.status === 'error') {
                        alert('Terjadi kesalahan sistem: ' + data.message);
                        totalPrediksiEl.innerText = "Error";
                        return;
                    }

                    /* Tampilkan total prediksi di hero */
                    totalPrediksiEl.innerText = data.total_prediksi_30_hari + " Pcs";
                    totalPrediksiEl.classList.remove('loading-pulse');

                    const dataHistoris = data.historis;
                    const dataRincian = data.rincian;

                    /* Label gabungan historis + prediksi */
                    const labelsTanggal = [
                        ...dataHistoris.map(item => item.tanggal),
                        ...dataRincian.map(item => item.tanggal)
                    ];

                    /* Dataset 1: Aktual (garis putus-putus) */
                    const dataAktual = [
                        ...dataHistoris.map(item => item.aktual),
                        ...dataRincian.map(() => null)
                    ];

                    /* Dataset 2: Prediksi (sambung dari titik aktual terakhir) */
                    const dataPrediksiVisual = [
                        ...dataHistoris.map((item, index) =>
                            index === dataHistoris.length - 1 ? item.aktual : null
                        ),
                        ...dataRincian.map(item => item.prediksi)
                    ];

                    /* Rentang tanggal */
                    const tanggalMulai = new Date(dataRincian[0].tanggal);
                    const tanggalSelesai = new Date(dataRincian[dataRincian.length - 1].tanggal);
                    const opsiFormat = { day: 'numeric', month: 'short', year: 'numeric' };
                    document.getElementById('rentangTanggal').innerText =
                        `(${tanggalMulai.toLocaleDateString('id-ID', opsiFormat)} s/d ${tanggalSelesai.toLocaleDateString('id-ID', opsiFormat)})`;

                    /* KPI Card 2 — Estimasi AI */
                    const sisaStokReal = parseInt("{{ $obat->stok_sekarang }}");
                    const totalPrediksiAI = data.total_prediksi_30_hari;
                    const elCardPrediksi = document.getElementById('cardTotalPrediksi');
                    elCardPrediksi.innerText = totalPrediksiAI + " Pcs";
                    elCardPrediksi.classList.remove('loading-pulse');

                    /* KPI Card 3 — Saran Restock */
                    let saranRestock = totalPrediksiAI - sisaStokReal;
                    if (saranRestock < 0) saranRestock = 0;
                    const elCardSaran = document.getElementById('cardSaranRestock');
                    elCardSaran.innerText = saranRestock + " Pcs";
                    elCardSaran.classList.remove('loading-pulse');

                    /* Teks Kesimpulan */
                    const elTeksKesimpulan = document.getElementById('teksKesimpulan');
                    elTeksKesimpulan.classList.remove('loading-pulse');
                    if (saranRestock > 0) {
                        elTeksKesimpulan.innerHTML = `Berdasarkan pola penjualan, kebutuhan <b>{{ $obat->nama_obat }}</b> diperkirakan mencapai <b>${totalPrediksiAI} Pcs</b>. Karena stok saat ini tersisa <b>${sisaStokReal} Pcs</b>, sistem sangat merekomendasikan pengadaan sebanyak <b>${saranRestock} Pcs</b> untuk menghindari kekosongan stok.`;
                    } else {
                        elTeksKesimpulan.innerHTML = `Berdasarkan pola penjualan, estimasi kebutuhan <b>{{ $obat->nama_obat }}</b> adalah <b>${totalPrediksiAI} Pcs</b>. Stok Anda saat ini (<b>${sisaStokReal} Pcs</b>) dinilai <b>masih sangat mencukupi</b> untuk 30 hari ke depan. Tidak ada urgensi restock saat ini.`;
                    }

                    /* ── Helper format tanggal ── */
                    const formatYMD = (d) =>
                        d.getFullYear() + '-' +
                        String(d.getMonth() + 1).padStart(2, '0') + '-' +
                        String(d.getDate()).padStart(2, '0');

                    /* ─────────────────────────────────────────
                       TOMBOL KUNCI & SIMPAN
                       • disabled langsung saat klik (anti-double POST)
                       • tampilkan modal sukses setelah berhasil
                    ───────────────────────────────────────── */
                    btnSimpan.addEventListener('click', function () {
                        if (btnSimpan.disabled) return;
                        btnSimpan.disabled = true;
                        btnSimpan.innerHTML = 'Menyimpan...';

                        fetch('/prediksi/simpan-log', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                obat_id: obatId,
                                tanggal_prediksi: formatYMD(new Date()),
                                periode_mulai: formatYMD(tanggalMulai),
                                periode_selesai: formatYMD(tanggalSelesai),
                                total_prediksi: totalPrediksiAI
                            })
                        })
                            .then(res => res.json())
                            .then(() => {
                                btnSimpan.style.display = 'none';
                                btnBuka.style.display = 'inline-flex';
                                btnSimpan.innerHTML = origSimpan;
                                btnSimpan.disabled = false;
                                openModal('modalSuksesSimpan'); // ← notifikasi sukses
                            })
                            .catch(() => {
                                btnSimpan.innerHTML = origSimpan;
                                btnSimpan.disabled = false;
                                alert('Gagal menyimpan. Silakan coba lagi.');
                            });
                    });

                    /* ─────────────────────────────────────────
                       TOMBOL BUKA KUNCI
                       • klik pertama → tampilkan modal konfirmasi
                       • klik "Ya, Buka Kunci" di modal → kirim hapus-log
                       • Hapus berdasarkan obat_id SAJA (hapus semua log obat ini)
                    ───────────────────────────────────────── */
                    btnBuka.addEventListener('click', function () {
                        openModal('modalKonfirmBuka'); // ← minta konfirmasi dulu
                    });

                    btnKonfirmBuka.addEventListener('click', function () {
                        closeModal('modalKonfirmBuka');

                        if (btnBuka.disabled) return;
                        btnBuka.disabled = true;
                        btnBuka.innerHTML = 'Membuka...';

                        fetch('/prediksi/hapus-log', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                obat_id: obatId   // ← hanya obat_id, TANPA tanggal
                            })
                        })
                            .then(res => res.json())
                            .then(() => {
                                btnBuka.style.display = 'none';
                                btnSimpan.style.display = 'inline-flex';
                                btnBuka.innerHTML = origBuka;
                                btnBuka.disabled = false;
                                openModal('modalSuksesBuka'); // ← notifikasi sukses
                            })
                            .catch(() => {
                                btnBuka.innerHTML = origBuka;
                                btnBuka.disabled = false;
                                alert('Gagal membuka kunci. Silakan coba lagi.');
                            });
                    });

                    /* ── Chart.js render ── */
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labelsTanggal,
                            datasets: [
                                {
                                    label: 'Data Aktual (7 Hari Terakhir)',
                                    data: dataAktual,
                                    borderColor: '#7a9bbf',
                                    backgroundColor: 'rgba(122,155,191,0.06)',
                                    borderWidth: 2,
                                    borderDash: [5, 5],
                                    pointBackgroundColor: '#0e1829',
                                    pointBorderColor: '#7a9bbf',
                                    pointRadius: 4,
                                    fill: true,
                                    tension: 0.35
                                },
                                {
                                    label: 'Prediksi (30 Hari Ke Depan)',
                                    data: dataPrediksiVisual,
                                    borderColor: '#06b6d4',
                                    backgroundColor: 'rgba(6,182,212,0.10)',
                                    borderWidth: 2.5,
                                    pointBackgroundColor: '#080e1a',
                                    pointBorderColor: '#06b6d4',
                                    pointBorderWidth: 2,
                                    pointRadius: 3,
                                    pointHoverRadius: 5,
                                    fill: true,
                                    tension: 0.35
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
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
                                    bodyFont: { family: 'JetBrains Mono', size: 12, weight: '600' },
                                    padding: 10
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(30,48,80,0.7)', drawBorder: false },
                                    ticks: {
                                        color: '#3d5a7a',
                                        font: { family: 'JetBrains Mono', size: 10 },
                                        callback: v => v + ' pcs'
                                    }
                                },
                                x: {
                                    grid: { color: 'rgba(30,48,80,0.5)', drawBorder: false },
                                    ticks: {
                                        color: '#3d5a7a',
                                        font: { family: 'JetBrains Mono', size: 10 },
                                        maxTicksLimit: 14,
                                        maxRotation: 30
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Fetch prediksi error:', error);
                    loadingState.style.display = 'none';
                    totalPrediksiEl.innerText = "Gagal memuat";
                    alert('Gagal mengambil data prediksi dari server.');
                });
        });
    </script>
@endsection