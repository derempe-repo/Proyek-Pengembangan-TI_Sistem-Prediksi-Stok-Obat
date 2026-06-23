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

        /* ── Main layout ── */
        .supplier-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 16px;
            align-items: start;
        }

        @media(max-width:900px) {
            .supplier-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Cards ── */
        .k-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 24px;
        }

        .k-card.accent-teal {
            border-color: rgba(6, 182, 212, .25);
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

        /* ── Form ── */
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
        .k-textarea {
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
        }

        .k-input::placeholder,
        .k-textarea::placeholder {
            color: var(--text-muted);
        }

        .k-input:focus,
        .k-textarea:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, .1);
        }

        .k-textarea {
            resize: vertical;
            min-height: 80px;
        }

        .k-field {
            margin-bottom: 16px;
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

        .k-btn.teal {
            background: var(--teal);
            color: #000;
        }

        .k-btn.teal:hover {
            background: #0ea5c9;
        }

        /* ── Table card ── */
        .table-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--r);
            overflow: hidden;
        }

        .table-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -.3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-card-title svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .supplier-count {
            font-family: var(--mono);
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            background: var(--teal-glow);
            color: var(--teal);
            border: 1px solid rgba(6, 182, 212, .2);
        }

        /* Table */
        .s-table {
            width: 100%;
            border-collapse: collapse;
        }

        .s-table th {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .8px;
            padding: 12px 20px;
            text-align: left;
            white-space: nowrap;
            border-bottom: 1px solid var(--border);
            background: var(--bg-surface);
        }

        .s-table td {
            padding: 13px 20px;
            font-size: 13px;
            color: var(--text-secondary);
            border-top: 1px solid rgba(30, 48, 80, .6);
            vertical-align: middle;
        }

        .s-table tr:last-child td {
            border-bottom: none;
        }

        .s-table tr:hover td {
            background: rgba(17, 31, 53, .6);
        }

        .td-name {
            color: var(--text-primary);
            font-weight: 600;
        }

        .td-mono {
            font-family: var(--mono);
            font-size: 12px;
        }

        .td-muted {
            color: var(--text-muted);
            font-size: 12px;
        }

        /* Avatar for supplier */
        .s-avatar {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            font-family: var(--mono);
            flex-shrink: 0;
            margin-right: 10px;
            vertical-align: middle;
        }

        .td-name-wrap {
            display: flex;
            align-items: center;
        }

        /* Empty state */
        .empty-state {
            padding: 48px 20px;
            text-align: center;
            color: var(--text-muted);
        }

        .empty-state svg {
            width: 36px;
            height: 36px;
            stroke: var(--text-muted);
            fill: none;
            stroke-width: 1.5;
            margin: 0 auto 10px;
            display: block;
        }

        .empty-state p {
            font-size: 13px;
        }
    </style>

    {{-- ── Page Header ── --}}
    <div class="dash-header">
        <div>
            <h1 class="dash-title">Master Data Supplier</h1>
            <p class="dash-sub">Kelola daftar PBF &amp; distributor obat</p>
        </div>
    </div>

    {{-- ── Two-column layout ── --}}
    <div class="supplier-grid">

        {{-- ╔══════════════════════╗ --}}
        {{-- ║ Form Tambah (Kiri) ║ --}}
        {{-- ╚══════════════════════╝ --}}
        <div class="k-card accent-teal">
            <div class="k-card-title" style="color:var(--teal);">
                <svg viewBox="0 0 24 24">
                    <circle cx="9" cy="7" r="4" />
                    <path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2" />
                    <line x1="19" y1="8" x2="19" y2="14" />
                    <line x1="22" y1="11" x2="16" y2="11" />
                </svg>
                Tambah Supplier
            </div>
            <p class="k-card-sub">PBF / distributor baru</p>
            <div class="k-divider"></div>

            <form action="/supplier/simpan" method="POST" autocomplete="off">
                @csrf

                <div class="k-field">
                    <label class="k-label">Nama PBF / Supplier</label>
                    <input type="text" name="nama_supplier" placeholder="Contoh: PT Kimia Farma" class="k-input" required>
                </div>

                <div class="k-field">
                    <label class="k-label">Kontak (No. HP / Telp)</label>
                    <input type="text" name="kontak" placeholder="Contoh: 0812-xxxx-xxxx" class="k-input">
                </div>

                <div class="k-field">
                    <label class="k-label">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" placeholder="Jl. Contoh No. 1, Kota..." class="k-textarea"></textarea>
                </div>

                <button type="submit" class="k-btn teal">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="16" />
                        <line x1="8" y1="12" x2="16" y2="12" />
                    </svg>
                    Simpan Supplier
                </button>
            </form>
        </div>

        {{-- ╔════════════════════════════╗ --}}
        {{-- ║ Tabel Supplier (Kanan) ║ --}}
        {{-- ╚════════════════════════════╝ --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">
                    <svg viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 00-3-3.87" />
                        <path d="M16 3.13a4 4 0 010 7.75" />
                    </svg>
                    Daftar Supplier Terdaftar
                </div>
                <span class="supplier-count">{{ $supplierList->count() }} supplier</span>
            </div>

            <table class="s-table">
                <thead>
                    <tr>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supplierList as $supplier)
                        @php
                            $colors = ['var(--teal-glow)', 'var(--purple-glow)', 'var(--amber-glow)', 'var(--green-glow)'];
                            $textColors = ['var(--teal)', 'var(--purple)', 'var(--amber)', 'var(--green)'];
                            $idx = $loop->index % 4;
                            $initials = strtoupper(substr($supplier->nama_supplier, 0, 2));
                        @endphp
                        <tr>
                            <td>
                                <div class="td-name-wrap">
                                    <span class="s-avatar"
                                        style="background: <?= $colors[$idx] ?>; color: <?= $textColors[$idx] ?>; border: 1px solid <?= $textColors[$idx] ?>20;">
                                        {{ $initials }}
                                    </span>
                                    <span class="td-name">{{ $supplier->nama_supplier }}</span>
                                </div>
                            </td>
                            <td>
                                @if($supplier->kontak)
                                    <span class="td-mono" style="color:var(--teal);">{{ $supplier->kontak }}</span>
                                @else
                                    <span class="td-muted">—</span>
                                @endif
                            </td>
                            <td class="td-muted">{{ $supplier->alamat ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 00-3-3.87" />
                                        <path d="M16 3.13a4 4 0 010 7.75" />
                                    </svg>
                                    <p>Belum ada supplier terdaftar</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection