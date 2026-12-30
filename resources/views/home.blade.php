{{--
    Halaman Utama / Homepage (resources/views/home.blade.php)
    ---------------------------------------------------------
    Menerima data dari HomeController@index:
    - $mejaTersedia, $totalMeja, $jumlahTersedia, $totalReservasi, $kapasitasTotal
--}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- ==================== HERO EDITORIAL SPLIT ==================== --}}
<section class="pb-4 pb-md-5 mb-4 border-bottom" style="border-color: var(--border-line) !important;">
    <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-7">
            <span class="tag tag-warn mb-3" style="font-size: 0.72rem; letter-spacing: 0.06em; text-transform: uppercase;">
                Rumah Makan Nusantara &middot; Jakarta Selatan
            </span>
            <h1 class="display-5 fw-semibold mb-3" style="color: var(--ink-main); line-height: 1.15;">
                Meja hangat untuk makan bersama keluarga &amp; kolega.
            </h1>
            <p class="mb-4" style="font-size: 1.05rem; color: var(--ink-muted); max-width: 540px; line-height: 1.65;">
                Pesan meja lebih awal tanpa perlu menelepon. Pilih nomor meja sesuai jumlah tamu, konfirmasi jadwal kedatangan, dan unduh bukti tiket PDF seketika.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('reservasi.create') }}" class="btn btn-accent px-4 py-2">
                    <i class="bi bi-calendar-plus me-1"></i> Pesan Meja Sekarang
                </a>
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}" class="btn btn-outline-brand px-4 py-2">
                        {{ Auth::user()->isAdmin() ? 'Buka Panel Admin' : 'Lihat Reservasi Saya' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-brand px-4 py-2">
                        Masuk ke Akun
                    </a>
                @endauth
            </div>
        </div>

        {{-- Kartu informasi operasional berwarna pandan dengan aksen kunyit --}}
        <div class="col-lg-5">
            <div class="panel-pandan p-4">
                <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom" style="border-color: rgba(255,255,255,0.18) !important;">
                    <span class="font-serif fw-semibold text-white" style="font-size: 1.08rem;">Informasi Kunjungan</span>
                    <span class="badge fw-semibold px-2 py-1" style="background-color: #FDEFD0; color: #7C4D07; border-radius: 4px; font-size: 0.72rem;">
                        {{ $jumlahTersedia > 0 ? $jumlahTersedia . ' Meja Kosong' : 'Penuh' }}
                    </span>
                </div>

                <dl class="row mb-0 small" style="row-gap: 0.85rem;">
                    <dt class="col-4 fw-medium" style="color: #B7D5C4;">Jam Buka</dt>
                    <dd class="col-8 mb-0 fw-medium text-white">Senin &ndash; Minggu, 10.00 &ndash; 22.00 WIB</dd>

                    <dt class="col-4 fw-medium" style="color: #B7D5C4;">Alamat</dt>
                    <dd class="col-8 mb-0 fw-medium text-white">Jl. Melati Raya No. 45, Jakarta Selatan</dd>

                    <dt class="col-4 fw-medium" style="color: #B7D5C4;">Telepon</dt>
                    <dd class="col-8 mb-0 fw-medium text-white">(021) 555-0198</dd>

                    <dt class="col-4 fw-medium" style="color: #B7D5C4;">Email</dt>
                    <dd class="col-8 mb-0 fw-medium text-white">reservasi@rasanusantara.id</dd>
                </dl>

                <div class="mt-3 pt-3 border-top small" style="border-color: rgba(255,255,255,0.18) !important; color: #CFE3D7;">
                    Area bebas rokok, Wi-Fi tersedia, dan parkir langsung di halaman depan.
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ==================== RINGKASAN DATA BERWARNA ==================== --}}
<section class="row g-3 mb-5">
    <div class="col-6 col-md-3">
        <div class="stat-block stat-green">
            <div class="stat-label mb-1">Meja Tersedia</div>
            <div class="stat-num" style="color: var(--brand);">{{ $jumlahTersedia }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-teal">
            <div class="stat-label mb-1">Total Meja</div>
            <div class="stat-num" style="color: var(--teal);">{{ $totalMeja }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-gold">
            <div class="stat-label mb-1">Total Kursi</div>
            <div class="stat-num" style="color: var(--gold-ink);">{{ $kapasitasTotal }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-spice">
            <div class="stat-label mb-1">Total Reservasi</div>
            <div class="stat-num" style="color: var(--accent);">{{ $totalReservasi }}</div>
        </div>
    </div>
</section>

{{-- ==================== DAFTAR MEJA TERSEDIA ==================== --}}
<section id="daftar-meja" class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <div class="eyebrow mb-1">Pilihan Tempat Duduk</div>
            <h2 class="h3 fw-semibold mb-1">Meja yang Tersedia Saat Ini</h2>
            <p class="small text-muted-warm mb-0">Klik pesan pada salah satu meja agar nomor meja otomatis terisi di formulir.</p>
        </div>

        @auth
            @if(Auth::user()->isAdmin())
                <div class="d-flex gap-2">
                    <a href="{{ route('meja.create') }}" class="btn btn-line btn-sm px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Meja
                    </a>
                    <a href="{{ route('meja.index') }}" class="btn btn-brand btn-sm px-3">
                        Kelola Semua Meja
                    </a>
                </div>
            @endif
        @endauth
    </div>

    @if($mejaTersedia->isEmpty())
        <div class="panel p-5 text-center">
            <h5 class="font-serif fw-semibold mb-1">Belum ada meja tersedia</h5>
            <p class="small text-muted-warm mb-3">Seluruh meja sedang dipesan atau tidak tersedia sementara. Silakan hubungi (021) 555-0198.</p>
            @auth
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('meja.index') }}" class="btn btn-brand btn-sm px-3">Atur Data Meja</a>
                @endif
            @endauth
        </div>
    @else
        <div class="row g-3">
            @foreach($mejaTersedia as $m)
                <div class="col-sm-6 col-lg-4">
                    <div class="meja-card p-4 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="small text-muted-warm">Nomor Meja</div>
                                <div class="font-serif fw-semibold fs-3 lh-1 mt-1" style="color: var(--ink-main);">
                                    {{ $m->nomor_meja }}
                                </div>
                            </div>
                            <span class="tag tag-ok">
                                <span class="tag-dot"></span>Tersedia
                            </span>
                        </div>

                        <div class="small text-muted-warm mb-4 mt-2 pt-2 border-top" style="border-color: #EFEAE0 !important;">
                            Kapasitas maksimal <strong style="color: var(--ink-main);">{{ $m->kapasitas }} orang</strong>
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('reservasi.create', ['meja_id' => $m->id]) }}" class="btn btn-outline-brand w-100">
                                Pesan Meja {{ $m->nomor_meja }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- ==================== CARA PEMESANAN ==================== --}}
<section class="panel-mint p-4 p-md-5">
    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <div class="eyebrow mb-1">Cara Memesan</div>
            <h3 class="h4 fw-semibold mb-2" style="color: var(--brand-dark);">Tiga langkah sederhana sebelum datang.</h3>
            <p class="small mb-0" style="line-height: 1.65; color: #3D5A4C;">
                Setiap reservasi dilengkapi kode unik dan dokumen tiket PDF yang bisa langsung disimpan ke ponsel atau dicetak sebelum tiba di restoran.
            </p>
        </div>

        <div class="col-lg-7">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 bg-white h-100" style="border: 1px solid #C6DFD1; border-top: 3px solid var(--brand); border-radius: 6px;">
                        <div class="font-serif fw-bold fs-5 mb-1" style="color: var(--brand);">01</div>
                        <div class="fw-semibold small mb-1">Isi Formulir</div>
                        <div class="small text-muted-warm">Tentukan meja, tanggal, jam, serta jumlah tamu.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white h-100" style="border: 1px solid #ECC87E; border-top: 3px solid var(--gold); border-radius: 6px;">
                        <div class="font-serif fw-bold fs-5 mb-1" style="color: var(--gold-ink);">02</div>
                        <div class="fw-semibold small mb-1">Tinjau Ulang</div>
                        <div class="small text-muted-warm">Periksa kembali seluruh detail sebelum dikirim.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white h-100" style="border: 1px solid #EAC5B8; border-top: 3px solid var(--accent); border-radius: 6px;">
                        <div class="font-serif fw-bold fs-5 mb-1" style="color: var(--accent);">03</div>
                        <div class="fw-semibold small mb-1">Unduh Tiket PDF</div>
                        <div class="small text-muted-warm">Tunjukkan kode reservasi saat tiba di meja resepsionis.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
