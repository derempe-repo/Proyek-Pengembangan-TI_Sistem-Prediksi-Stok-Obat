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

        /* ── Two-column grid ── */
        .kasir-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            align-items: start;
        }

        @media(max-width:900px) {
            .kasir-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Card base ── */
        .k-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 24px;
        }

        .k-card.accent-purple {
            border-color: rgba(139, 92, 246, .25);
        }

        /* Card header */
        .k-card-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.3px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .k-card-title svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .k-card-sub {
            font-size: 11px;
            color: var(--text-muted);
            font-family: var(--mono);
            margin-bottom: 20px;
        }

        .k-divider {
            height: 1px;
            background: var(--border);
            margin-bottom: 20px;
        }

        /* ── Form elements ── */
        .k-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .k-input,
        .k-select {
            width: 100%;
            padding: 10px 14px;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            color: var(--text-primary);
            font-family: var(--sans);
            font-size: 13px;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
        }

        .k-input::placeholder {
            color: var(--text-muted);
        }

        .k-input:focus,
        .k-select:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, .1);
        }

        /* Date input color fix */
        .k-input[type="date"] {
            color-scheme: dark;
        }

        /* Number input arrows hide */
        .k-input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
        }

        /* Select arrow */
        .select-wrap {
            position: relative;
        }

        .select-wrap::after {
            content: '';
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: 5px solid transparent;
            border-top-color: var(--text-muted);
            pointer-events: none;
        }

        .k-select option {
            background: #0e1829;
            color: var(--text-primary);
        }

        .k-field {
            margin-bottom: 16px;
        }

        /* ── Buttons ── */
        .k-btn {
            width: 100%;
            padding: 11px 16px;
            border-radius: var(--r-sm);
            font-family: var(--sans);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            letter-spacing: .2px;
            margin-top: 6px;
        }

        .k-btn svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
        }

        .k-btn.teal {
            background: var(--teal);
            color: #000;
        }

        .k-btn.teal:hover {
            background: #0ea5c9;
        }

        .k-btn.purple {
            background: var(--purple);
            color: #fff;
        }

        .k-btn.purple:hover {
            background: #7c3aed;
        }

        /* ── Info box (CSV format) ── */
        .info-box {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            padding: 14px;
            margin-bottom: 16px;
        }

        .info-box-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-box-title svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .info-box code {
            font-family: var(--mono);
            font-size: 11px;
            color: var(--teal);
            background: rgba(6, 182, 212, .08);
            padding: 2px 6px;
            border-radius: 4px;
        }

        .info-box p {
            font-size: 12px;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 4px;
        }

        .info-box .warn {
            color: var(--amber);
            font-size: 11px;
            margin-top: 6px;
            display: flex;
            align-items: flex-start;
            gap: 5px;
        }

        .info-box .warn svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* ── File input ── */
        .file-drop {
            width: 100%;
            padding: 20px;
            border-radius: var(--r-sm);
            border: 2px dashed var(--border);
            background: var(--bg-surface);
            color: var(--text-muted);
            font-size: 12px;
            font-family: var(--sans);
            text-align: center;
            cursor: pointer;
            transition: all .15s;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            margin-bottom: 16px;
        }

        .file-drop:hover {
            border-color: var(--purple);
            color: var(--text-secondary);
        }

        .file-drop.has-file {
            border-color: var(--green);
            border-style: solid;
            color: var(--green);
        }

        .file-drop svg {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.5;
        }

        .file-drop input[type=file] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .file-drop .file-name {
            font-family: var(--mono);
            font-size: 11px;
            color: var(--green);
            font-weight: 600;
            display: none;
        }

        /* ── Badge ── */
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

        .badge-purple {
            background: var(--purple-glow);
            color: var(--purple);
            border: 1px solid rgba(139, 92, 246, .2);
        }

        .badge-green {
            background: var(--green-glow);
            color: var(--green);
            border: 1px solid rgba(16, 185, 129, .2);
        }

        .badge-amber {
            background: var(--amber-glow);
            color: var(--amber);
            border: 1px solid rgba(245, 158, 11, .2);
        }
    </style>

    {{-- ── Page Header ── --}}
    <div class="dash-header">
        <div>
            <h1 class="dash-title">Penjualan Harian</h1>
            <p class="dash-sub">Input transaksi manual atau impor data historis CSV</p>
        </div>
    </div>

    {{-- ── Two-column layout ── --}}
    <div class="kasir-grid">

        {{-- ╔═══════════════════════════╗ --}}
        {{-- ║ FORM 1: Manual Input ║ --}}
        {{-- ╚═══════════════════════════╝ --}}
        <div class="k-card">

            <div class="k-card-title" style="color:var(--teal);">
                <svg viewBox="0 0 24 24">
                    <rect x="2" y="7" width="20" height="14" rx="2" />
                    <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
                </svg>
                Input Transaksi Manual
            </div>
            <p class="k-card-sub">Catat satu transaksi penjualan &amp; update stok otomatis</p>
            <div class="k-divider"></div>

            <form action="/kasir/simpan" method="POST" autocomplete="off">
                @csrf

                {{-- Pilih Obat --}}
                <div class="k-field">
                    <label class="k-label">Pilih Obat</label>
                    <div class="select-wrap">
                        <select name="obat_id" class="k-select" required>
                            <option value="" disabled selected style="color:#3d5a7a;">— Pilih jenis obat —</option>
                            @foreach($obatList as $obat)
                                <option value="{{ $obat->id }}">
                                    {{ $obat->nama_obat }}
                                    (Sisa: {{ $obat->stok_sekarang }} {{ $obat->satuan ?? 'pcs' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tanggal --}}
                <div class="k-field">
                    <label class="k-label">Tanggal Penjualan</label>
                    <input type="date" name="tanggal" value="{{ $tanggalDefault }}" class="k-input" required>
                </div>

                {{-- Jumlah --}}
                <div class="k-field">
                    <label class="k-label">Jumlah Terjual</label>
                    <input type="number" name="jumlah" min="1" placeholder="Contoh: 12" class="k-input" required>
                </div>

                <button type="submit" class="k-btn teal">
                    <svg viewBox="0 0 24 24">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Proses Transaksi
                </button>
            </form>
        </div>

        {{-- ╔═══════════════════════════╗ --}}
        {{-- ║ FORM 2: Import CSV ║ --}}
        {{-- ╚═══════════════════════════╝ --}}
        <div class="k-card accent-purple">

            <div class="k-card-title" style="color:var(--purple);">
                <svg viewBox="0 0 24 24">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                    <polyline points="17 8 12 3 7 8" />
                    <line x1="12" y1="3" x2="12" y2="15" />
                </svg>
                Import Data Historis
                <span class="badge badge-purple" style="margin-left:auto;">CSV</span>
            </div>
            <p class="k-card-sub">Unggah riwayat penjualan massal &bull; tidak mengurangi stok saat ini</p>
            <div class="k-divider"></div>

            {{-- Format info box --}}
            <div class="info-box">
                <div class="info-box-title">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    Format CSV Wajib — 3 Kolom
                </div>
                <p>Baris 1 (header): <code>tanggal, nama_obat, jumlah</code></p>
                <p>Baris 2+: <code>2026-01-01, Paracetamol, 15</code></p>
                <p style="color:var(--text-muted);">Format tanggal: <code>YYYY-MM-DD</code></p>
                <div class="warn">
                    <svg viewBox="0 0 24 24">
                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                    Ejaan nama obat harus sama persis dengan Data Stok Obat.
                </div>
            </div>

            <form action="/kasir/import" method="POST" enctype="multipart/form-data" id="importForm">
                @csrf

                {{-- File drop zone --}}
                <div class="file-drop" id="dropZone">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="12" y1="18" x2="12" y2="12" />
                        <line x1="9" y1="15" x2="12" y2="12" />
                        <line x1="15" y1="15" x2="12" y2="12" />
                    </svg>
                    <span id="dropLabel">Klik atau seret file CSV ke sini</span>
                    <span class="file-name" id="fileName"></span>
                    <input type="file" name="file_csv" accept=".csv" id="csvInput" required
                        onchange="handleFileSelect(this)">
                </div>

                <button type="submit" class="k-btn purple">
                    <svg viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                        <polyline points="17 8 12 3 7 8" />
                        <line x1="12" y1="3" x2="12" y2="15" />
                    </svg>
                    Mulai Import CSV
                </button>
            </form>
        </div>

    </div>

    <script>
        function handleFileSelect(input) {
            const zone = document.getElementById('dropZone');
            const label = document.getElementById('dropLabel');
            const fname = document.getElementById('fileName');

            if (input.files && input.files[0]) {
                const name = input.files[0].name;
                zone.classList.add('has-file');
                label.style.display = 'none';
                fname.style.display = 'block';
                fname.textContent = '✓ ' + name;
            }
        }
    </script>
@endsection
