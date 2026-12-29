{{--
    Halaman Utama / Homepage (resources/views/home.blade.php)
    ---------------------------------------------------------
    Menerima data dari HomeController@index:
    - $mejaTersedia   : koleksi meja dengan status 'tersedia'
    - $totalMeja      : jumlah seluruh meja
    - $jumlahTersedia : jumlah meja yang sedang tersedia
    - $totalReservasi : total seluruh data reservasi
    - $kapasitasTotal : penjumlahan kapasitas seluruh meja
--}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- ==================== BLOK 1: HERO SECTION & INFORMASI RESTORAN ==================== --}}
{{-- Banner sambutan utama berisi judul, deskripsi, tombol aksi cepat, dan panel info restoran --}}
<section class="hero-section p-4 p-md-5 mb-4 shadow">
    <div class="row align-items-center position-relative" style="z-index: 1;">
        {{-- Kolom kiri: sambutan & tombol navigasi utama --}}
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3 fw-semibold">
                <i class="bi bi-stars me-1"></i>Sistem Reservasi Online
            </span>
            <h1 class="display-5 fw-bold mb-3">Selamat Datang di Restoran Rasa Nusantara</h1>
            <p class="lead opacity-90 mb-4">
                Nikmati cita rasa autentik Nusantara bersama keluarga dan rekan Anda. Pilih meja favorit Anda secara online, periksa detail pesanan, dan dapatkan tiket reservasi instan.
            </p>
            {{-- Tombol menuju halaman form reservasi dan halaman kelola meja --}}
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('reservasi.create') }}" class="btn btn-warning btn-lg rounded-pill px-4 fw-semibold text-dark">
                    <i class="bi bi-calendar-check me-2"></i>Reservasi Sekarang
                </a>
                <a href="{{ route('meja.index') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Kelola Daftar Meja
                </a>
            </div>
        </div>

        {{-- Kolom kanan: kartu ringkas jam operasional, alamat, dan kontak restoran --}}
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="bg-white bg-opacity-10 rounded-4 p-4 border border-light border-opacity-25">
                <h6 class="text-warning fw-bold text-uppercase small mb-3">
                    <i class="bi bi-info-circle me-1"></i>Informasi Restoran
                </h6>
                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-clock-fill text-warning fs-5"></i>
                    <div>
                        <div class="fw-semibold">Jam Operasional</div>
                        <div class="small opacity-75">Senin - Minggu, 10.00 - 22.00 WIB</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <i class="bi bi-geo-alt-fill text-warning fs-5"></i>
                    <div>
                        <div class="fw-semibold">Alamat</div>
                        <div class="small opacity-75">Jl. Melati Raya No. 45, Jakarta Selatan</div>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <i class="bi bi-telephone-fill text-warning fs-5"></i>
                    <div>
                        <div class="fw-semibold">Kontak & Bantuan</div>
                        <div class="small opacity-75">(021) 555-0198 • reservasi@rasanusantara.id</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ==================== BLOK 2: KARTU RINGKASAN STATISTIK ==================== --}}
{{-- Menampilkan 4 angka ringkas dari database untuk memudahkan pemantauan ketersediaan --}}
<section class="row g-3 mb-4">
    {{-- Kartu jumlah meja yang sedang berstatus tersedia --}}
    <div class="col-6 col-lg-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-success-subtle text-success">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <div class="text-muted small">Meja Tersedia</div>
                <div class="fs-4 fw-bold">{{ $jumlahTersedia }}</div>
            </div>
        </div>
    </div>
    {{-- Kartu total seluruh meja restoran --}}
    <div class="col-6 col-lg-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-primary-subtle text-primary">
                <i class="bi bi-grid-fill"></i>
            </div>
            <div>
                <div class="text-muted small">Total Meja</div>
                <div class="fs-4 fw-bold">{{ $totalMeja }}</div>
            </div>
        </div>
    </div>
    {{-- Kartu akumulasi total kursi dari semua meja --}}
    <div class="col-6 col-lg-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-warning-subtle text-warning">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="text-muted small">Total Kapasitas</div>
                <div class="fs-4 fw-bold">{{ $kapasitasTotal }} <span class="fs-6 fw-normal text-muted">orang</span></div>
            </div>
        </div>
    </div>
    {{-- Kartu total seluruh transaksi reservasi yang pernah dibuat --}}
    <div class="col-6 col-lg-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon bg-info-subtle text-info">
                <i class="bi bi-receipt"></i>
            </div>
            <div>
                <div class="text-muted small">Total Reservasi</div>
                <div class="fs-4 fw-bold">{{ $totalReservasi }}</div>
            </div>
        </div>
    </div>
</section>

{{-- ==================== BLOK 3: TENTANG RESTORAN & KEUNGGULAN ==================== --}}
{{-- Profil singkat restoran beserta 3 kartu keunggulan layanan --}}
<section class="card-clean p-4 mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-5">
            <h4 class="fw-bold text-success mb-2">Tentang Rasa Nusantara</h4>
            <p class="text-muted mb-0">
                Restoran Rasa Nusantara menghadirkan pengalaman bersantap modern dengan ragam pilihan meja—mulai dari meja intim untuk 2 orang hingga meja keluarga untuk 6 orang atau lebih. Semua pemesanan terverifikasi dengan tiket reservasi digital.
            </p>
        </div>
        <div class="col-lg-7">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light h-100">
                        <i class="bi bi-lightning-charge-fill text-warning fs-4 mb-2 d-block"></i>
                        <div class="fw-semibold mb-1">Pemesanan Cepat</div>
                        <div class="small text-muted">Isi form, konfirmasi detail, dan tiket langsung terbit.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light h-100">
                        <i class="bi bi-shield-check text-success fs-4 mb-2 d-block"></i>
                        <div class="fw-semibold mb-1">Konfirmasi Jelas</div>
                        <div class="small text-muted">Tinjau kembali meja, tanggal, dan jumlah tamu sebelum disimpan.</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light h-100">
                        <i class="bi bi-cup-hot-fill text-danger fs-4 mb-2 d-block"></i>
                        <div class="fw-semibold mb-1">Suasana Nyaman</div>
                        <div class="small text-muted">Area bebas asap rokok, Wi-Fi gratis, dan parkir luas.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ==================== BLOK 4: DAFTAR MEJA YANG TERSEDIA ==================== --}}
{{-- Menampilkan kartu setiap meja berstatus 'tersedia' beserta tombol pesan langsung --}}
<section class="mb-4">
    {{-- Header bagian dan tombol pintasan ke halaman tambah meja & daftar semua meja --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-1">Daftar Meja yang Tersedia</h3>
            <p class="text-muted mb-0">Pilih meja yang sesuai dengan jumlah tamu Anda untuk langsung melakukan reservasi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('meja.create') }}" class="btn btn-outline-brand rounded-pill">
                <i class="bi bi-plus-lg me-1"></i>Tambah Meja
            </a>
            <a href="{{ route('meja.index') }}" class="btn btn-brand rounded-pill">
                Lihat Semua Meja <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    {{-- Cek apakah ada meja tersedia; jika kosong tampilkan pesan informatif --}}
    @if($mejaTersedia->isEmpty())
        <div class="card-clean p-5 text-center">
            <i class="bi bi-calendar-x text-muted display-4 mb-3 d-block"></i>
            <h5 class="fw-bold">Belum Ada Meja Tersedia</h5>
            <p class="text-muted mb-3">Saat ini belum ada meja berstatus tersedia. Silakan tambahkan meja baru atau perbarui status meja.</p>
            <a href="{{ route('meja.index') }}" class="btn btn-brand rounded-pill px-4">Kelola Data Meja</a>
        </div>
    @else
        {{-- Perulangan untuk mencetak kartu tiap meja tersedia dalam grid 3 kolom (layar besar) --}}
        <div class="row g-3">
            @foreach($mejaTersedia as $m)
                <div class="col-sm-6 col-lg-4">
                    <div class="card table-card h-100 bg-white">
                        <div class="card-body p-4 d-flex flex-column">
                            {{-- Bagian atas kartu: nomor meja & badge status --}}
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <div class="text-muted small">Nomor Meja</div>
                                    <h4 class="fw-bold text-success mb-0">{{ $m->nomor_meja }}</h4>
                                </div>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                    <i class="bi bi-check-circle me-1"></i>Tersedia
                                </span>
                            </div>

                            {{-- Informasi kapasitas maksimal tamu meja --}}
                            <div class="d-flex align-items-center gap-2 text-secondary mb-4">
                                <i class="bi bi-people-fill fs-5 text-success"></i>
                                <span>Kapasitas maksimal <strong>{{ $m->kapasitas }} orang</strong></span>
                            </div>

                            {{-- Tombol menuju form reservasi dengan parameter meja_id agar otomatis terpilih --}}
                            <div class="mt-auto">
                                <a href="{{ route('reservasi.create', ['meja_id' => $m->id]) }}" class="btn btn-brand w-100 rounded-pill">
                                    <i class="bi bi-calendar-plus me-1"></i>Pesan Meja Ini
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- ==================== BLOK 5: PANDUAN ALUR RESERVASI 3 LANGKAH ==================== --}}
{{-- Menjelaskan tahapan pemesanan dari mengisi form hingga mendapatkan tiket --}}
<section class="card-clean p-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-signpost-split text-success me-2"></i>Alur Reservasi Mudah (3 Langkah)</h5>
    <div class="row g-3 text-center">
        {{-- Langkah 1 --}}
        <div class="col-md-4">
            <div class="p-3">
                <div class="rounded-circle bg-success text-white fw-bold d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">1</div>
                <div class="fw-semibold">Isi Formulir Reservasi</div>
                <div class="small text-muted">Pilih meja, tanggal, jam, jumlah tamu, dan data pelanggan.</div>
            </div>
        </div>
        {{-- Langkah 2 --}}
        <div class="col-md-4">
            <div class="p-3">
                <div class="rounded-circle bg-success text-white fw-bold d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">2</div>
                <div class="fw-semibold">Konfirmasi Pemesanan</div>
                <div class="small text-muted">Periksa kembali seluruh detail pesanan sebelum disimpan.</div>
            </div>
        </div>
        {{-- Langkah 3 --}}
        <div class="col-md-4">
            <div class="p-3">
                <div class="rounded-circle bg-success text-white fw-bold d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">3</div>
                <div class="fw-semibold">Terima Tiket Reservasi</div>
                <div class="small text-muted">Simpan atau cetak bukti reservasi Anda untuk ditunjukkan saat datang.</div>
            </div>
        </div>
    </div>
</section>
@endsection
