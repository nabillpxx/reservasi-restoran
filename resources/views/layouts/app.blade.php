{{--
    Layout Utama Aplikasi (resources/views/layouts/app.blade.php)
    -------------------------------------------------------------
    Kerangka bersama untuk halaman publik, autentikasi, alur reservasi, dan dashboard pelanggan.
    Menggunakan pendekatan editorial hangat (kertas krem, hijau tua klasik, aksen terakota).
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Reservasi Meja') — Restoran Rasa Nusantara</title>

    {{-- Bootstrap 5 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Tipografi: Lora (serif untuk judul/brand) + DM Sans (sans untuk UI & tabel) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Lora:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-canvas: #FAF4E8;
            --bg-surface: #FFFFFF;
            --bg-linen: #F7ECDA;
            --bg-pandan-soft: #E5F3EC;
            --bg-gold-soft: #FDF1D3;
            --bg-spice-soft: #FCEBE4;
            --bg-teal-soft: #E4F2F4;
            --border-line: #E4D7C5;
            --border-strong: #CEBCA4;
            --ink-main: #211B16;
            --ink-muted: #65584C;
            --brand: #1B5E3F;
            --brand-dark: #13462E;
            --brand-tint: #E2F2E9;
            --accent: #C4512D;
            --accent-dark: #9F3E20;
            --accent-tint: #FCEBE4;
            --gold: #D9941E;
            --gold-dark: #B57913;
            --gold-ink: #8A580B;
            --teal: #1F6E78;
            --teal-ink: #17525A;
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
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .font-serif {
            font-family: var(--font-serif);
            letter-spacing: -0.015em;
        }

        main {
            flex: 1;
        }

        .text-muted-warm {
            color: var(--ink-muted) !important;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Pita warna Nusantara tipis di paling atas halaman */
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

        /* Navbar datar, bersih dengan garis batas bawah */
        .site-nav {
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-line);
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 6px;
            background-color: var(--brand);
            color: #FDEFD0;
            border-bottom: 3px solid var(--gold);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 0.98rem;
            letter-spacing: 0.02em;
        }

        .brand-name {
            font-family: var(--font-serif);
            font-weight: 600;
            font-size: 1.05rem;
            color: var(--ink-main);
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 0.7rem;
            color: var(--ink-muted);
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .site-nav .nav-link {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--ink-muted);
            padding: 0.5rem 0.85rem !important;
            border-radius: 6px;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .site-nav .nav-link:hover {
            color: var(--brand);
            background-color: var(--bg-canvas);
        }

        .site-nav .nav-link.active {
            color: var(--brand) !important;
            font-weight: 600;
            background-color: var(--brand-tint);
        }

        /* Tombol datar tegas tanpa gaya pill berlebihan */
        .btn-brand {
            background-color: var(--brand);
            border: 1px solid var(--brand);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .btn-brand:hover,
        .btn-brand:focus {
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
            font-size: 0.9rem;
        }

        .btn-outline-brand:hover {
            background-color: var(--brand);
            color: #FFFFFF;
        }

        .btn-accent {
            background-color: var(--accent);
            border: 1px solid var(--accent);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .btn-accent:hover {
            background-color: var(--accent-dark);
            border-color: var(--accent-dark);
            color: #FFFFFF;
        }

        .btn-line {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-strong);
            color: var(--ink-main);
            font-weight: 500;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .btn-line:hover {
            background-color: var(--bg-linen);
            border-color: var(--ink-muted);
            color: var(--ink-main);
        }

        /* Form input bersih dengan border hangat */
        .form-control,
        .form-select {
            border-color: var(--border-strong);
            border-radius: 6px;
            color: var(--ink-main);
            background-color: #FFFFFF;
            font-size: 0.93rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(30, 63, 50, 0.12);
        }

        .form-label {
            font-size: 0.87rem;
            color: var(--ink-main);
            margin-bottom: 0.35rem;
        }

        /* Permukaan panel & kartu */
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

        .panel-linen {
            background-color: var(--bg-linen);
            border: 1px solid var(--border-line);
            border-radius: 8px;
        }

        .stat-block {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-line);
            border-top: 3px solid var(--brand);
            border-radius: 8px;
            padding: 1rem 1.15rem;
        }

        .stat-green { border-top-color: var(--brand); }
        .stat-gold  { border-top-color: var(--gold); }
        .stat-teal  { border-top-color: var(--teal); }
        .stat-spice { border-top-color: var(--accent); }
        .stat-err   { border-top-color: var(--err-ink); }

        .panel-pandan {
            background-color: var(--brand);
            color: #FAF4E8;
            border: 1px solid var(--brand-dark);
            border-top: 4px solid var(--gold);
            border-radius: 8px;
        }

        .panel-warm {
            background-color: var(--bg-gold-soft);
            border: 1px solid #ECC87E;
            border-radius: 8px;
        }

        .panel-mint {
            background-color: var(--bg-pandan-soft);
            border: 1px solid #A7D4BB;
            border-radius: 8px;
        }

        .panel-accent-top {
            border-top: 3px solid var(--brand);
        }

        .panel-spice-top {
            border-top: 3px solid var(--accent);
        }

        .panel-gold-top {
            border-top: 3px solid var(--gold);
        }

        .btn-gold {
            background-color: var(--gold);
            border: 1px solid var(--gold);
            color: #211B16;
            font-weight: 700;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .btn-gold:hover {
            background-color: var(--gold-dark);
            border-color: var(--gold-dark);
            color: #FFFFFF;
        }

        .stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ink-muted);
        }

        .stat-num {
            font-family: var(--font-serif);
            font-size: 1.75rem;
            font-weight: 600;
            line-height: 1.2;
            color: var(--ink-main);
            font-variant-numeric: tabular-nums;
        }

        /* Tag status kompak & teredam */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.76rem;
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

        .tag-ok {
            background-color: var(--ok-bg);
            color: var(--ok-ink);
            border-color: var(--ok-line);
        }
        .tag-ok .tag-dot { background-color: var(--ok-ink); }

        .tag-warn {
            background-color: var(--warn-bg);
            color: var(--warn-ink);
            border-color: var(--warn-line);
        }
        .tag-warn .tag-dot { background-color: var(--warn-ink); }

        .tag-err {
            background-color: var(--err-bg);
            color: var(--err-ink);
            border-color: var(--err-line);
        }
        .tag-err .tag-dot { background-color: var(--err-ink); }

        .tag-neutral {
            background-color: var(--bg-canvas);
            color: var(--ink-main);
            border-color: var(--border-line);
        }

        /* Kartu meja di beranda & dashboard pelanggan */
        .meja-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-line);
            border-top: 3px solid var(--brand);
            border-radius: 8px;
            transition: border-color 0.15s ease, transform 0.15s ease;
        }

        .meja-card:hover {
            border-color: var(--brand);
            border-top-color: var(--accent);
            transform: translateY(-2px);
        }

        /* Stepper reservasi minimalis */
        .step-track {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .step-node {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--ink-muted);
            padding: 0.35rem 0.7rem;
            border-bottom: 2px solid transparent;
        }

        .step-node.active {
            color: var(--brand);
            font-weight: 700;
            border-bottom-color: var(--brand);
        }

        .step-node.done {
            color: var(--ok-ink);
        }

        .step-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 1px solid var(--border-strong);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .step-node.active .step-num {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #FFFFFF;
        }

        .step-node.done .step-num {
            background-color: var(--ok-bg);
            border-color: var(--ok-line);
            color: var(--ok-ink);
        }

        /* Tabel bersih bergaya buku reservasi */
        .table-clean thead th {
            background-color: var(--bg-canvas);
            color: var(--ink-muted);
            font-size: 0.74rem;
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

        /* Slip tiket reservasi */
        .slip-card {
            background-color: var(--bg-surface);
            border: 1.5px solid var(--brand);
            border-radius: 6px;
            overflow: hidden;
        }

        .slip-head {
            background-color: var(--brand);
            color: #FAF4E8;
            border-bottom: 4px solid var(--gold);
            padding: 1.5rem 1.75rem;
        }

        .slip-rule {
            border-top: 1px dashed var(--border-strong);
        }

        /* Label seksi kecil editorial */
        .eyebrow {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--accent);
        }

        /* Footer bernuansa pandan gelap dengan aksen emas */
        .site-footer {
            background-color: #163325;
            color: #DCE6DF;
            border-top: 4px solid var(--gold);
        }

        /* Styling khusus SweetAlert2 agar menyatu dengan tema */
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

        /* Utility responsif pembatas kolom pada strip statistik */
        @media (min-width: 768px) {
            .border-end-md {
                border-right: 1px solid var(--border-line) !important;
            }
            .border-bottom-md-0 {
                border-bottom: 0 !important;
            }
        }

        @media print {
            body { background: #FFFFFF !important; }
            .no-print, nav, footer { display: none !important; }
            .container { max-width: 100% !important; padding: 0 !important; }
            .slip-card { border: 1.5px solid #1E3F32 !important; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ==================== NAVBAR UTAMA ==================== --}}
<div class="tenun-strip no-print"></div>
<nav class="navbar navbar-expand-lg site-nav sticky-top no-print py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none me-4" href="{{ route('home') }}">
            <span class="brand-mark">RN</span>
            <span>
                <span class="brand-name d-block">Rasa Nusantara</span>
                <span class="brand-sub d-block">Rumah Makan &amp; Reservasi</span>
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                @auth
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                Dashboard Admin
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('meja.*') ? 'active' : '' }}" href="{{ route('meja.index') }}">
                                Kelola Meja
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reservasi.index') ? 'active' : '' }}" href="{{ route('reservasi.index') }}">
                                Daftar Reservasi
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                                Reservasi Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reservasi.create', 'reservasi.konfirmasi.show') ? 'active' : '' }}" href="{{ route('reservasi.create') }}">
                                Pesan Meja
                            </a>
                        </li>
                    @endif
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#daftar-meja">
                            Pilihan Meja
                        </a>
                    </li>
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-line px-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-brand px-3">Daftar</a>
                @else
                    <a href="{{ route('reservasi.create') }}" class="btn btn-brand px-3 d-none d-lg-inline-flex align-items-center gap-1">
                        <i class="bi bi-calendar-plus"></i> Pesan Meja
                    </a>

                    <div class="dropdown">
                        <button class="btn btn-line dropdown-toggle d-flex align-items-center gap-2 px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="small fw-semibold">{{ Auth::user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end mt-2 py-1" style="border: 1px solid var(--border-line); border-radius: 8px; box-shadow: 0 6px 18px rgba(31,27,24,0.08);">
                            <li class="px-3 py-2 border-bottom" style="border-color: var(--border-line) !important;">
                                <div class="small fw-bold">{{ Auth::user()->name }}</div>
                                <div class="text-muted-warm" style="font-size: 0.75rem;">
                                    {{ Auth::user()->isAdmin() ? 'Administrator' : 'Pelanggan' }}
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2" href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}">
                                    <i class="bi bi-layout-text-sidebar me-2"></i>Ke Dashboard
                                </a>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST"
                                      data-confirm="Anda akan keluar dari akun saat ini."
                                      data-confirm-title="Keluar dari akun?"
                                      data-confirm-btn="Ya, Keluar"
                                      data-confirm-icon="question">
                                    @csrf
                                    <button type="submit" class="dropdown-item small py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

{{-- ==================== KONTEN UTAMA ==================== --}}
<main class="py-4 py-md-5">
    <div class="container">
        @yield('content')
    </div>
</main>

{{-- ==================== FOOTER ==================== --}}
<footer class="site-footer py-4 mt-4 no-print">
    <div class="container">
        <div class="row g-3 align-items-start">
            <div class="col-md-5">
                <div class="font-serif fw-semibold text-white mb-1" style="font-size: 1.05rem;">
                    Restoran Rasa Nusantara
                </div>
                <p class="small mb-0" style="color: #C2D4C9; max-width: 380px;">
                    Hidangan rumahan khas Nusantara dengan pemesanan meja daring dan bukti tiket PDF langsung.
                </p>
            </div>
            <div class="col-md-4 small" style="color: #C2D4C9; line-height: 1.75;">
                <div>Jl. Melati Raya No. 45, Jakarta Selatan</div>
                <div>Setiap hari, 10.00 &ndash; 22.00 WIB</div>
                <div>(021) 555-0198 &middot; reservasi@rasanusantara.id</div>
            </div>
            <div class="col-md-3 text-md-end small" style="color: #9EB5A8;">
                <div>&copy; {{ date('Y') }} Rasa Nusantara</div>
                <div>Sistem Reservasi Meja</div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@include('partials.sweetalert')
@stack('scripts')
</body>
</html>
