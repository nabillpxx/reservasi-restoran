{{--
    Layout Utama Aplikasi (resources/views/layouts/app.blade.php)
    -------------------------------------------------------------
    Menjadi kerangka bersama (master layout) untuk semua halaman:
    - Tag <head>, CSS Bootstrap 5, Bootstrap Icons, Google Fonts, & style kustom
    - Navbar navigasi utama di bagian atas
    - Area notifikasi flash message (sukses, peringatan, & error validasi)
    - Slot konten halaman melalui @yield('content')
    - Footer informasi restoran di bagian bawah
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Judul tab browser dinamis per halaman; default 'Reservasi Meja Restoran' --}}
    <title>@yield('title', 'Reservasi Meja Restoran') — Restoran Rasa Nusantara</title>

    {{-- Library CSS Bootstrap 5 dan ikon Bootstrap Icons dari CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Font utama Plus Jakarta Sans dari Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Stylesheet kustom tema Restoran Rasa Nusantara --}}
    <style>
        /* Variabel warna utama agar tampilan konsisten di seluruh halaman */
        :root {
            --brand-primary: #14532d;
            --brand-primary-light: #166534;
            --brand-accent: #d97706;
            --brand-soft: #ecfdf5;
            --surface-bg: #f6f8f7;
        }

        /* Struktur layout flex vertikal agar footer selalu berada di paling bawah */
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--surface-bg);
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Area konten utama mengisi sisa tinggi layar */
        main {
            flex: 1;
        }

        /* Ikon kotak logo restoran pada navbar */
        .navbar-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #16a34a, #14532d);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        /* Gaya navbar semi-transparan dengan garis pembatas tipis di bawah */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e5e7eb;
        }

        /* Gaya dasar tautan menu navigasi */
        .nav-link {
            font-weight: 500;
            color: #4b5563;
            border-radius: 8px;
            padding: 0.5rem 0.9rem !important;
            transition: all 0.15s ease;
        }

        /* Efek hover pada tautan menu */
        .nav-link:hover {
            color: var(--brand-primary);
            background-color: var(--brand-soft);
        }

        /* Penanda menu halaman yang sedang aktif */
        .nav-link.active {
            color: var(--brand-primary) !important;
            background-color: #dcfce7;
            font-weight: 600;
        }

        /* Tombol utama berwarna hijau tema restoran */
        .btn-brand {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #fff;
            font-weight: 600;
        }

        .btn-brand:hover,
        .btn-brand:focus {
            background-color: var(--brand-primary-light);
            border-color: var(--brand-primary-light);
            color: #fff;
        }

        /* Tombol sekunder dengan garis tepi hijau tema restoran */
        .btn-outline-brand {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            font-weight: 600;
        }

        .btn-outline-brand:hover {
            background-color: var(--brand-primary);
            color: #fff;
        }

        /* Banner utama (hero) pada halaman beranda */
        .hero-section {
            background: linear-gradient(135deg, #0f3d23 0%, #14532d 55%, #166534 100%);
            color: #fff;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi cahaya radial halus di pojok kanan atas hero */
        .hero-section::after {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(217, 119, 6, 0.25) 0%, rgba(217, 119, 6, 0) 70%);
            pointer-events: none;
        }

        /* Kartu putih bersih yang dipakai ulang untuk panel form & tabel */
        .card-clean {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            background-color: #fff;
        }

        /* Kartu ringkasan statistik angka (total meja, reservasi, dll.) */
        .stat-card {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: #fff;
            padding: 1.25rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        /* Wadah ikon persegi di dalam kartu statistik */
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        /* Kartu pilihan meja di homepage dengan efek terangkat saat di-hover */
        .table-card {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .table-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(20, 83, 45, 0.1);
            border-color: #86efac;
        }

        /* Indikator 3 langkah proses reservasi (Form -> Konfirmasi -> Berhasil) */
        .stepper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
            background-color: #e5e7eb;
            color: #4b5563;
        }

        /* Langkah yang sedang dibuka saat ini */
        .step-item.active {
            background-color: var(--brand-primary);
            color: #fff;
        }

        /* Langkah yang sudah selesai dilewati */
        .step-item.completed {
            background-color: #dcfce7;
            color: #166534;
        }

        /* Gaya kartu bukti tiket reservasi pada halaman sukses */
        .ticket-card {
            border: 2px dashed #16a34a;
            border-radius: 20px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(20, 83, 45, 0.08);
        }

        .ticket-header {
            background: linear-gradient(135deg, #14532d, #16a34a);
            color: #fff;
        }

        /* Garis pemisah putus-putus di dalam tiket */
        .ticket-divider {
            border-top: 2px dashed #d1d5db;
        }

        /* Warna latar dan teks footer */
        .footer-custom {
            background-color: #111827;
            color: #d1d5db;
        }

        /* Pengaturan khusus saat pengguna mencetak tiket (window.print()) */
        @media print {
            body {
                background: #fff !important;
            }
            /* Sembunyikan elemen navigasi, tombol, dan footer saat dicetak */
            .no-print,
            nav,
            footer {
                display: none !important;
            }
            .container {
                max-width: 100% !important;
                padding: 0 !important;
            }
            /* Pastikan bingkai tiket terlihat tegas di atas kertas */
            .ticket-card {
                box-shadow: none !important;
                border: 2px solid #14532d !important;
            }
        }
    </style>

    {{-- Tempat menyisipkan CSS tambahan dari halaman anak jika diperlukan --}}
    @stack('styles')
</head>
<body>

{{-- ==================== BLOK 1: NAVBAR NAVIGASI UTAMA ==================== --}}
<nav class="navbar navbar-expand-lg navbar-custom sticky-top no-print">
    <div class="container py-1">
        {{-- Logo dan nama aplikasi (klik menuju Beranda) --}}
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('home') }}">
            <span class="navbar-brand-icon">
                <i class="bi bi-shop"></i>
            </span>
            <span>
                <span class="d-block lh-1" style="font-size: 1rem;">Rasa Nusantara</span>
                <small class="text-muted fw-normal" style="font-size: 0.72rem;">Reservasi Meja Restoran</small>
            </span>
        </a>

        {{-- Tombol hamburger untuk tampilan layar mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Daftar tautan menu utama; class 'active' otomatis menyesuaikan route saat ini --}}
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('meja.*') ? 'active' : '' }}" href="{{ route('meja.index') }}">
                        <i class="bi bi-grid-3x3-gap me-1"></i>Daftar Meja
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservasi.create', 'reservasi.konfirmasi.show') ? 'active' : '' }}" href="{{ route('reservasi.create') }}">
                        <i class="bi bi-calendar-plus me-1"></i>Reservasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservasi.index') ? 'active' : '' }}" href="{{ route('reservasi.index') }}">
                        <i class="bi bi-card-list me-1"></i>Daftar Reservasi
                    </a>
                </li>
            </ul>

            {{-- Tombol pintasan cepat menuju halaman formulir reservasi --}}
            <div class="d-flex">
                <a href="{{ route('reservasi.create') }}" class="btn btn-brand rounded-pill px-3">
                    <i class="bi bi-plus-circle me-1"></i>Pesan Meja
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- ==================== BLOK 2: KONTEN UTAMA & NOTIFIKASI ==================== --}}
<main class="py-4">
    <div class="container">
        {{-- Notifikasi flash saat aksi berhasil (misal simpan, ubah, atau hapus data) --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 no-print" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Notifikasi flash peringatan (misal akses konfirmasi tanpa mengisi form dulu) --}}
        @if(session('error'))
            <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 rounded-3 no-print" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Daftar pesan error validasi jika ada input form yang tidak sesuai aturan --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 no-print" role="alert">
                <div class="fw-semibold mb-1">
                    <i class="bi bi-x-circle-fill me-2"></i>Periksa kembali data yang Anda masukkan:
                </div>
                <ul class="mb-0 ps-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Tempat konten utama masing-masing halaman anak dirender --}}
        @yield('content')
    </div>
</main>

{{-- ==================== BLOK 3: FOOTER INFORMASI RESTORAN ==================== --}}
<footer class="footer-custom py-4 mt-5 no-print">
    <div class="container">
        <div class="row g-3 align-items-center">
            {{-- Kolom identitas singkat restoran --}}
            <div class="col-md-5">
                <div class="fw-bold text-white d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-shop text-warning"></i>Restoran Rasa Nusantara
                </div>
                <p class="small text-secondary mb-0">
                    Menyajikan hidangan khas Indonesia dengan suasana hangat dan sistem reservasi meja online yang mudah dan cepat.
                </p>
            </div>
            {{-- Kolom alamat, jam buka, dan kontak --}}
            <div class="col-md-4 small text-secondary">
                <div><i class="bi bi-geo-alt me-2 text-warning"></i>Jl. Melati Raya No. 45, Jakarta Selatan</div>
                <div><i class="bi bi-clock me-2 text-warning"></i>Buka Setiap Hari, 10.00 - 22.00 WIB</div>
                <div><i class="bi bi-telephone me-2 text-warning"></i>(021) 555-0198 / 0812-3456-7890</div>
            </div>
            {{-- Kolom hak cipta --}}
            <div class="col-md-3 text-md-end small text-secondary">
                <div>&copy; {{ date('Y') }} Restoran Rasa Nusantara</div>
                <div>Aplikasi Reservasi Meja (LK 8)</div>
            </div>
        </div>
    </div>
</footer>

{{-- Bundle JavaScript Bootstrap 5 (diperlukan untuk navbar mobile & tombol tutup alert) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
{{-- Tempat menyisipkan script JavaScript tambahan dari halaman anak --}}
@stack('scripts')
</body>
</html>
