{{--
    Layout Khusus Panel Administrator (resources/views/layouts/admin.blade.php)
    ---------------------------------------------------------------------------
    Sidebar datar berwarna hijau-arang gelap, topbar putih sederhana, dan area
    konten hangat yang konsisten dengan halaman publik Restoran Rasa Nusantara.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — Restoran Rasa Nusantara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Lora:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-canvas: #FAF4E8;
            --bg-surface: #FFFFFF;
            --bg-linen: #F7ECDA;
            --border-line: #E4D7C5;
            --border-strong: #CEBCA4;
            --ink-main: #211B16;
            --ink-muted: #65584C;
            --brand: #1B5E3F;
            --brand-dark: #13462E;
            --brand-tint: #E2F2E9;
            --accent: #C4512D;
            --accent-dark: #9F3E20;
            --gold: #D9941E;
            --gold-ink: #8A580B;
            --teal: #1F6E78;
            --teal-ink: #17525A;
            --sidebar-bg: #15422E;
            --sidebar-line: #215940;
            --sidebar-text: #CFE0D6;
            --sidebar-active: #1E5D40;
            --ok-ink: #165B3C;
            --ok-bg: #E1F3E9;
            --ok-line: #A7D4BB;
            --warn-ink: #8A5608;
            --warn-bg: #FDEFD0;
            --warn-line: #ECC87E;
            --err-ink: #9A2C22;
            --err-bg: #FBE5E2;
            --err-line: #E7B4AD;
            --font-serif: 'Lora', Georgia, serif;
            --font-sans: 'DM Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-canvas);
            color: var(--ink-main);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .font-serif {
            font-family: var(--font-serif);
            letter-spacing: -0.015em;
        }

        .text-muted-warm {
            color: var(--ink-muted) !important;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar datar profesional */
        .admin-sidebar {
            width: 248px;
            flex-shrink: 0;
            background-color: var(--sidebar-bg);
            color: #EAECEB;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--sidebar-line);
        }

        .admin-brand {
            padding: 1.25rem 1.25rem 1.1rem;
            border-bottom: 1px solid var(--sidebar-line);
        }

        .brand-mark-admin {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            background-color: var(--accent);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 0.95rem;
        }

        /* Pita warna Nusantara tipis di atas topbar admin */
        .tenun-strip {
            height: 4px;
            background: repeating-linear-gradient(
                90deg,
                #1B5E3F 0px, #1B5E3F 36px,
                #D9941E 36px, #D9941E 54px,
                #C4512D 54px, #C4512D 78px,
                #1F6E78 78px, #1F6E78 96px
            );
        }

        .admin-group {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: #93B5A2;
            padding: 1.1rem 1.25rem 0.35rem;
        }

        .admin-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.58rem 0.9rem;
            margin: 0.1rem 0.75rem;
            border-radius: 6px;
            border-left: 3px solid transparent;
            color: var(--sidebar-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.89rem;
            transition: background-color 0.12s ease, color 0.12s ease;
        }

        .admin-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        .admin-link.active {
            background-color: var(--sidebar-active);
            border-left-color: #E5A93B;
            color: #FFFFFF;
            font-weight: 600;
        }

        .admin-link i {
            font-size: 1rem;
            opacity: 0.85;
            width: 18px;
            text-align: center;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-line);
            padding: 0.85rem 1.75rem;
        }

        /* Permukaan kartu & panel */
        .panel {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-line);
            border-radius: 8px;
        }

        .panel-header {
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-line);
            padding: 1rem 1.35rem;
        }

        .stat-block {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-line);
            border-top: 3px solid var(--brand);
            border-radius: 8px;
            padding: 1rem 1.2rem;
        }

        .stat-green { border-top-color: var(--brand); }
        .stat-gold  { border-top-color: var(--gold); }
        .stat-teal  { border-top-color: var(--teal); }
        .stat-spice { border-top-color: var(--accent); }
        .stat-err   { border-top-color: var(--err-ink); }

        .btn-accent {
            background-color: var(--accent);
            border: 1px solid var(--accent);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 6px;
            font-size: 0.88rem;
        }

        .btn-accent:hover {
            background-color: var(--accent-dark);
            border-color: var(--accent-dark);
            color: #FFFFFF;
        }

        .panel-accent-top { border-top: 3px solid var(--brand); }
        .panel-gold-top   { border-top: 3px solid var(--gold); }
        .panel-spice-top  { border-top: 3px solid var(--accent); }

        .stat-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ink-muted);
        }

        .stat-num {
            font-family: var(--font-serif);
            font-size: 1.7rem;
            font-weight: 600;
            line-height: 1.2;
            color: var(--ink-main);
            font-variant-numeric: tabular-nums;
        }

        /* Tombol */
        .btn-brand {
            background-color: var(--brand);
            border: 1px solid var(--brand);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 6px;
            font-size: 0.88rem;
        }

        .btn-brand:hover {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #FFFFFF;
        }

        .btn-outline-brand {
            background-color: transparent;
            border: 1px solid var(--brand);
            color: var(--brand);
            font-weight: 600;
            border-radius: 6px;
            font-size: 0.88rem;
        }

        .btn-outline-brand:hover {
            background-color: var(--brand);
            color: #FFFFFF;
        }

        .btn-line {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-strong);
            color: var(--ink-main);
            font-weight: 500;
            border-radius: 6px;
            font-size: 0.88rem;
        }

        .btn-line:hover {
            background-color: var(--bg-linen);
            color: var(--ink-main);
        }

        .btn-danger-soft {
            background-color: var(--err-bg);
            border: 1px solid var(--err-line);
            color: var(--err-ink);
            font-weight: 600;
            border-radius: 6px;
        }

        .btn-danger-soft:hover {
            background-color: var(--err-ink);
            border-color: var(--err-ink);
            color: #FFFFFF;
        }

        /* Input */
        .form-control,
        .form-select {
            border-color: var(--border-strong);
            border-radius: 6px;
            color: var(--ink-main);
            background-color: #FFFFFF;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(30, 63, 50, 0.12);
        }

        /* Tag status */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .tag-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        .tag-ok { background-color: var(--ok-bg); color: var(--ok-ink); border-color: var(--ok-line); }
        .tag-ok .tag-dot { background-color: var(--ok-ink); }
        .tag-warn { background-color: var(--warn-bg); color: var(--warn-ink); border-color: var(--warn-line); }
        .tag-warn .tag-dot { background-color: var(--warn-ink); }
        .tag-err { background-color: var(--err-bg); color: var(--err-ink); border-color: var(--err-line); }
        .tag-err .tag-dot { background-color: var(--err-ink); }
        .tag-neutral { background-color: var(--bg-canvas); color: var(--ink-main); border-color: var(--border-line); }

        /* Tabel admin */
        .table-clean thead th {
            background-color: var(--bg-canvas);
            color: var(--ink-muted);
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border-line);
            padding: 0.75rem 1rem;
            white-space: nowrap;
        }

        .table-clean tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #EFEAE0;
            color: var(--ink-main);
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .table-clean tbody tr:last-child td {
            border-bottom: none;
        }

        /* Styling khusus SweetAlert2 */
        .swal-rn-popup {
            border-radius: 8px !important;
            border: 1px solid var(--border-line) !important;
            font-family: var(--font-sans) !important;
        }

        .swal-rn-toast {
            border-radius: 6px !important;
            border: 1px solid var(--border-line) !important;
            box-shadow: 0 4px 16px rgba(31, 27, 24, 0.08) !important;
            font-family: var(--font-sans) !important;
            font-size: 0.88rem !important;
        }

        .swal-rn-btn {
            border-radius: 6px !important;
            font-weight: 600 !important;
            font-size: 0.88rem !important;
            padding: 0.5rem 1.15rem !important;
        }

        @media (max-width: 991.98px) {
            .admin-shell { flex-direction: column; }
            .admin-sidebar { width: 100%; }
            .admin-topbar { padding: 0.85rem 1rem; }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand d-flex align-items-center gap-2">
            <span class="brand-mark-admin">RN</span>
            <div>
                <div class="font-serif fw-semibold text-white lh-1" style="font-size: 0.98rem;">Rasa Nusantara</div>
                <div style="font-size: 0.7rem; color: #8D9E95; letter-spacing: 0.04em; text-transform: uppercase;">Panel Pengelola</div>
            </div>
        </div>

        <nav class="py-2 flex-grow-1">
            <div class="admin-group">Ringkasan</div>
            <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="admin-group">Meja</div>
            <a href="{{ route('meja.index') }}" class="admin-link {{ request()->routeIs('meja.index', 'meja.edit') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i> Daftar Meja
            </a>
            <a href="{{ route('meja.create') }}" class="admin-link {{ request()->routeIs('meja.create') ? 'active' : '' }}">
                <i class="bi bi-plus-square"></i> Tambah Meja
            </a>

            <div class="admin-group">Reservasi</div>
            <a href="{{ route('reservasi.index') }}" class="admin-link {{ request()->routeIs('reservasi.index') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Data Reservasi
            </a>
            <a href="{{ route('reservasi.create') }}" class="admin-link {{ request()->routeIs('reservasi.create', 'reservasi.konfirmasi.show') ? 'active' : '' }}">
                <i class="bi bi-calendar-plus"></i> Buat Reservasi
            </a>
            <a href="{{ route('reservasi.exportPdf') }}" class="admin-link">
                <i class="bi bi-file-earmark-pdf"></i> Cetak Laporan PDF
            </a>

            <div class="admin-group">Situs</div>
            <a href="{{ route('home') }}" class="admin-link">
                <i class="bi bi-arrow-up-right-square"></i> Halaman Publik
            </a>
        </nav>

        <div class="p-3" style="border-top: 1px solid var(--sidebar-line);">
            <form action="{{ route('logout') }}" method="POST"
                  data-confirm="Anda akan keluar dari panel administrator."
                  data-confirm-title="Keluar dari akun?"
                  data-confirm-btn="Ya, Keluar"
                  data-confirm-icon="question">
                @csrf
                <button type="submit" class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2"
                        style="background: transparent; border: 1px solid #3C4E45; color: #D4DBD7; border-radius: 6px;">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <div class="tenun-strip"></div>
        <header class="admin-topbar d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="small fw-semibold" style="color: var(--ink-main);">@yield('title', 'Dashboard')</span>
                <span class="text-muted-warm">&middot;</span>
                <span class="small text-muted-warm">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="text-end lh-sm">
                    <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                    <div class="text-muted-warm" style="font-size: 0.72rem;">Administrator</div>
                </div>
                <span class="d-inline-flex align-items-center justify-content-center fw-bold small"
                      style="width: 34px; height: 34px; border-radius: 6px; background-color: var(--accent); color: #FFFFFF;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@include('partials.sweetalert')
@stack('scripts')
</body>
</html>
