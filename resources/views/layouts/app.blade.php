<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan') — SIPUS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #faf7f2;
            --surface:   #ffffff;
            --surface2:  #f5f0e8;
            --border:    #e8e0d0;
            --border2:   #d4c9b4;
            --brown:     #7c5c3a;
            --brown-dk:  #5a3e25;
            --brown-lt:  #a8825a;
            --green:     #3d6b4f;
            --red:       #b94040;
            --text:      #2c2218;
            --muted:     #8a7a68;
            --radius:    8px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── NAVBAR ── */
        nav {
            background: var(--brown-dk);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 12px rgba(0,0,0,0.18);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-icon {
            font-size: 1.5rem;
        }

        .nav-title {
            font-family: 'Lora', serif;
            font-size: 1.15rem;
            color: #f5ead6;
            letter-spacing: 0.02em;
        }

        .nav-sub {
            font-size: 0.68rem;
            color: #c4a97a;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .nav-links a {
            padding: 0.35rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            color: #c4a97a;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #f5ead6;
            background: rgba(255,255,255,0.1);
        }

        /* ── MAIN ── */
        main {
            flex: 1;
            padding: 2.5rem 2rem;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1.25rem;
            border-bottom: 2px solid var(--border);
        }

        .page-header h1 {
            font-family: 'Lora', serif;
            font-size: 1.9rem;
            color: var(--brown-dk);
            line-height: 1.2;
        }

        .page-header p {
            color: var(--muted);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* ── ALERTS ── */
        .alert {
            padding: 0.9rem 1.2rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border-left: 4px solid;
        }

        .alert-success {
            background: #f0faf4;
            border-color: var(--green);
            color: var(--green);
        }

        .alert-error {
            background: #fdf2f2;
            border-color: var(--red);
            color: var(--red);
        }

        /* ── CARD ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 1px 6px rgba(124,92,58,0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            background: var(--surface2);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-family: 'Lora', serif;
            font-size: 1rem;
            font-weight: 600;
            color: var(--brown-dk);
        }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 0.75rem 1.25rem;
            text-align: left;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
            background: var(--surface2);
            border-bottom: 1px solid var(--border);
        }

        tbody tr:hover { background: #fdf8f2; }

        tbody td {
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.875rem;
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }

        /* ── BADGES ── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 99px;
            font-size: 0.72rem;
            font-weight: 600;
            font-family: 'JetBrains Mono', monospace;
        }

        .badge-isbn {
            background: #f5ead6;
            color: var(--brown);
            border: 1px solid #e0c9a0;
        }

        .badge-stok-ada {
            background: #eaf5ee;
            color: var(--green);
            border: 1px solid #b8dfc5;
        }

        .badge-stok-habis {
            background: #fdf2f2;
            color: var(--red);
            border: 1px solid #f0c0c0;
        }

        .badge-kategori {
            background: #f0edf8;
            color: #6b4fa0;
            border: 1px solid #cfc4e8;
            font-family: 'Inter', sans-serif;
            font-size: 0.72rem;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1.1rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all 0.18s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--brown);
            color: #fff;
            border-color: var(--brown);
        }

        .btn-primary:hover {
            background: var(--brown-dk);
            border-color: var(--brown-dk);
        }

        .btn-secondary {
            background: transparent;
            color: var(--brown);
            border-color: var(--border2);
        }

        .btn-secondary:hover {
            background: var(--surface2);
        }

        .btn-danger {
            background: transparent;
            color: var(--red);
            border-color: #f0c0c0;
        }

        .btn-danger:hover {
            background: #fdf2f2;
        }

        .btn-sm {
            padding: 0.28rem 0.7rem;
            font-size: 0.78rem;
        }

        .btn-group { display: flex; gap: 0.35rem; }

        /* ── FORMS ── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            padding: 1.75rem;
        }

        .form-group { display: flex; flex-direction: column; gap: 0.45rem; }
        .form-group.full { grid-column: 1 / -1; }

        label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        input, select, textarea {
            background: var(--bg);
            border: 1px solid var(--border2);
            border-radius: 6px;
            padding: 0.6rem 0.875rem;
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            width: 100%;
        }

        input:focus, select:focus {
            border-color: var(--brown);
            box-shadow: 0 0 0 3px rgba(124,92,58,0.1);
        }

        input.is-invalid, select.is-invalid {
            border-color: var(--red);
        }

        .error-msg {
            font-size: 0.76rem;
            color: var(--red);
        }

        .form-footer {
            padding: 1.1rem 1.75rem;
            border-top: 1px solid var(--border);
            background: var(--surface2);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        /* ── DETAIL ── */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .detail-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .detail-item:nth-child(odd) { border-right: 1px solid var(--border); }

        .detail-label {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 0.3rem;
        }

        .detail-value { font-size: 0.95rem; color: var(--text); }

        /* ── EMPTY STATE ── */
        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            color: var(--muted);
        }

        .empty-state .icon { font-size: 3rem; margin-bottom: 0.75rem; opacity: 0.5; }
        .empty-state h3 { font-family: 'Lora', serif; color: var(--brown-dk); margin-bottom: 0.3rem; }
        .empty-state p { font-size: 0.875rem; }

        /* ── PAGINATION ── */
        .pagination-wrap {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border);
            background: var(--surface2);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .pagination-info { font-size: 0.78rem; color: var(--muted); }

        .pagination nav {
            position: static;
            background: none;
            border: none;
            height: auto;
            padding: 0;
        }

        .pagination nav a,
        .pagination nav span[aria-current] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            padding: 0 6px;
            border-radius: 5px;
            font-size: 0.8rem;
            text-decoration: none;
            color: var(--muted);
            transition: all 0.15s;
        }

        .pagination nav a:hover { background: var(--border); color: var(--brown-dk); }

        .pagination nav span[aria-current] span {
            background: var(--brown);
            color: #fff;
            font-weight: 600;
        }

        /* ── DANGER ZONE ── */
        .danger-zone {
            margin-top: 1rem;
            padding: 1rem 1.5rem;
            border-radius: var(--radius);
            background: #fdf2f2;
            border: 1px solid #f0c0c0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .danger-zone-text h4 {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--red);
            margin-bottom: 0.2rem;
        }

        .danger-zone-text p { font-size: 0.78rem; color: #9a6060; }

        /* ── FOOTER ── */
        footer {
            border-top: 1px solid var(--border);
            padding: 1rem 2rem;
            text-align: center;
            font-size: 0.75rem;
            color: var(--muted);
            background: var(--surface2);
        }

        @media (max-width: 640px) {
            .form-grid { grid-template-columns: 1fr; }
            .detail-grid { grid-template-columns: 1fr; }
            .detail-item:nth-child(odd) { border-right: none; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .danger-zone { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<nav>
    <a class="nav-brand" href="{{ route('buku.index') }}">
        <span class="nav-icon">📚</span>
        <div>
            <div class="nav-title">SIPUS</div>
            <div class="nav-sub">Sistem Informasi Perpustakaan</div>
        </div>
    </a>
    <div class="nav-links">
        <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
            📖 Koleksi Buku
        </a>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="alert alert-success">
            <span>✓</span> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <span>✕</span> {{ session('error') }}
        </div>
    @endif

    @yield('content')
</main>

<footer>
    © {{ date('Y') }} SIPUS — Sistem Informasi Perpustakaan &nbsp;·&nbsp; Laravel {{ app()->version() }}
</footer>

</body>
</html>