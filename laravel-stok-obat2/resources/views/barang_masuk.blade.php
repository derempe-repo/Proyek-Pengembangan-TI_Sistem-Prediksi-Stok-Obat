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

        .k-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 24px;
            max-width: 560px;
        }

        .k-card.accent-green {
            border-color: rgba(16, 185, 129, .25);
        }

        .k-card-title {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: -.3px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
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
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .1);
        }

        .k-input[type="date"] {
            color-scheme: dark;
        }

        .k-input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
        }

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

        .k-info-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: var(--r-sm);
            background: var(--amber-glow);
            border: 1px solid rgba(245, 158, 11, .2);
            font-size: 11px;
            font-family: var(--mono);
            color: var(--amber);
            font-weight: 600;
            margin-bottom: 16px;
        }

        .k-info-chip svg {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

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
            margin-top: 6px;
        }

        .k-btn svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
        }

        .k-btn.green {
            background: var(--green);
            color: #000;
        }

        .k-btn.green:hover {
            background: #059669;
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
    </style>

    {{-- ── Page Header ── --}}
    <div class="dash-header">
        <div>
            <h1 class="dash-title">Barang Masuk</h1>
            <p class="dash-sub">Restock stok obat dari supplier / PBF</p>
        </div>
    </div>

    {{-- ── Form Card ── --}}
    <div class="k-card accent-green m-auto">
        <div class="k-card-title" style="color:var(--green);">
            <svg viewBox="0 0 24 24">
                <path d="M5 12h14M12 5l7 7-7 7" />
            </svg>
            Input Barang Masuk
        </div>
        <p class="k-card-sub">Stok akan otomatis bertambah setelah disimpan</p>
        <div class="k-divider"></div>

        @if(request('obat_id'))
            <div class="k-info-chip">
                <svg viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
                Obat dipilih otomatis dari halaman Analisis AI
            </div>
        @endif

        <form action="/barang-masuk/simpan" method="POST" autocomplete="off">
            @csrf

            <div class="k-field">
                <label class="k-label">Obat yang Datang</label>
                <div class="select-wrap">
                    <select name="obat_id" class="k-select" required>
                        <option value="" disabled {{ request('obat_id') ? '' : 'selected' }} style="color:#3d5a7a;">
                            — Pilih jenis obat —
                        </option>
                        @foreach($obatList as $obat)
                            <option value="{{ $obat->id }}" {{ request('obat_id') == $obat->id ? 'selected' : '' }}>
                                {{ $obat->nama_obat }} (Sisa: {{ $obat->stok_sekarang }} {{ $obat->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="k-field">
                <label class="k-label">Supplier / PBF</label>
                <div class="select-wrap">
                    <select name="supplier_id" class="k-select" required>
                        <option value="" disabled selected style="color:#3d5a7a;">— Pilih asal supplier —</option>
                        @foreach($supplierList as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="k-field">
                <label class="k-label">Tanggal Masuk</label>
                <input type="date" name="tanggal" value="{{ $tanggalDefault }}" class="k-input" required>
            </div>

            <div class="k-field">
                <label class="k-label">Jumlah (Qty) Masuk</label>
                <input type="number" name="jumlah" min="1" placeholder="Contoh: 50" class="k-input" required>
            </div>

            <button type="submit" class="k-btn green">
                <svg viewBox="0 0 24 24">
                    <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                    <polyline points="17 21 17 13 7 13 7 21" />
                    <polyline points="7 3 7 8 15 8" />
                </svg>
                Simpan Stok Baru
            </button>
        </form>
    </div>

@endsection
