{{--
    Halaman Reservasi Berhasil / Tiket (resources/views/reservasi/sukses.blade.php)
    -------------------------------------------------------------------------------
    Menerima model `$reservasi` (beserta relasi pelanggan & meja) dari ReservasiController@sukses.
    Menampilkan bukti reservasi digital / tiket yang dapat dicetak melalui window.print().
--}}
@extends('layouts.app')

@section('title', 'Reservasi Berhasil — Tiket ' . $reservasi->kode_reservasi)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- ==================== BLOK 1: BANNER SUKSES & STEPPER ==================== --}}
        {{-- Disembunyikan saat dicetak (class `no-print`) agar kertas hanya memuat tiket --}}
        <div class="text-center mb-4 no-print">
            <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 68px; height: 68px;">
                <i class="bi bi-check-lg display-5"></i>
            </div>
            <h2 class="fw-bold text-success mb-1">Reservasi Berhasil!</h2>
            <p class="text-muted mb-3">Terima kasih! Pesanan meja Anda telah tercatat. Simpan atau cetak bukti tiket reservasi berikut.</p>

            {{-- Langkah 1 & 2 selesai, Langkah 3 aktif --}}
            <div class="stepper">
                <div class="step-item completed">
                    <i class="bi bi-check-circle-fill"></i> Isi Formulir
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
                <div class="step-item completed">
                    <i class="bi bi-check-circle-fill"></i> Konfirmasi Data
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
                <div class="step-item active">
                    <i class="bi bi-3-circle-fill"></i> Reservasi Berhasil
                </div>
            </div>
        </div>

        {{-- ==================== BLOK 2: KARTU TIKET / BUKTI RESERVASI ==================== --}}
        <div class="ticket-card mb-4">
            {{-- Header tiket: identitas restoran dan kode unik reservasi --}}
            <div class="ticket-header p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="small text-uppercase opacity-75 fw-semibold">Bukti Tiket Reservasi</div>
                        <h3 class="fw-bold mb-0">Restoran Rasa Nusantara</h3>
                        <div class="small opacity-75">Jl. Melati Raya No. 45, Jakarta Selatan • (021) 555-0198</div>
                    </div>
                    {{-- Kode reservasi otomatis dari accessor `getKodeReservasiAttribute()` di model Reservasi --}}
                    <div class="text-md-end bg-white bg-opacity-15 rounded-3 px-3 py-2">
                        <div class="small opacity-75">Kode Reservasi</div>
                        <div class="fs-5 fw-bold font-monospace">{{ $reservasi->kode_reservasi }}</div>
                    </div>
                </div>
            </div>

            <div class="p-4">
                {{-- Baris waktu pembuatan dan badge status reservasi saat ini --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div class="text-muted small">
                        Dibuat pada {{ $reservasi->created_at ? $reservasi->created_at->translatedFormat('d M Y, H:i') : date('d M Y, H:i') }} WIB
                    </div>
                    <div>
                        @if($reservasi->status === 'dikonfirmasi')
                            <span class="badge bg-success rounded-pill px-3 py-2 fs-6">
                                <i class="bi bi-patch-check-fill me-1"></i>Dikonfirmasi
                            </span>
                        @elseif($reservasi->status === 'dibatalkan')
                            <span class="badge bg-danger rounded-pill px-3 py-2 fs-6">
                                <i class="bi bi-x-circle-fill me-1"></i>Dibatalkan
                            </span>
                        @else
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fs-6">
                                <i class="bi bi-hourglass-split me-1"></i>Menunggu
                            </span>
                        @endif
                    </div>
                </div>

                {{-- 4 kotak sorotan utama tiket: Meja, Tanggal, Jam, Jumlah Tamu --}}
                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 bg-light text-center h-100">
                            <div class="small text-muted">Nomor Meja</div>
                            <div class="fs-4 fw-bold text-success">{{ $reservasi->meja->nomor_meja }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 bg-light text-center h-100">
                            <div class="small text-muted">Tanggal</div>
                            <div class="fw-bold mt-1">{{ \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 bg-light text-center h-100">
                            <div class="small text-muted">Jam</div>
                            <div class="fw-bold mt-1">{{ \Carbon\Carbon::parse($reservasi->jam)->format('H:i') }} WIB</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 bg-light text-center h-100">
                            <div class="small text-muted">Jumlah Tamu</div>
                            <div class="fw-bold mt-1">{{ $reservasi->jumlah_tamu }} orang</div>
                        </div>
                    </div>
                </div>

                <div class="ticket-divider my-3"></div>

                {{-- Detail identitas pelanggan dan catatan khusus --}}
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="small text-muted">Nama Pelanggan</div>
                        <div class="fw-semibold fs-6">{{ $reservasi->pelanggan->nama }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Kontak</div>
                        <div class="fw-semibold">{{ $reservasi->pelanggan->no_hp }}</div>
                        <div class="small text-muted">{{ $reservasi->pelanggan->email }}</div>
                    </div>
                    <div class="col-12">
                        <div class="small text-muted">Catatan Khusus</div>
                        <div class="fw-medium">{{ $reservasi->catatan ?: 'Tidak ada catatan.' }}</div>
                    </div>
                </div>

                <div class="ticket-divider my-3"></div>

                {{-- Instruksi kedatangan bagi pelanggan --}}
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <i class="bi bi-info-circle text-success fs-5"></i>
                    <span>Mohon tunjukkan tiket atau sebutkan kode reservasi <strong>{{ $reservasi->kode_reservasi }}</strong> kepada staf restoran minimal 10 menit sebelum jadwal kedatangan.</span>
                </div>
            </div>
        </div>

        {{-- ==================== BLOK 3: TOMBOL AKSI & NAVIGASI ==================== --}}
        {{-- Disembunyikan saat dicetak ke kertas/PDF --}}
        <div class="d-flex flex-wrap justify-content-center gap-2 no-print">
            {{-- Memicu dialog cetak bawaan browser (bisa disimpan sebagai PDF) --}}
            <button type="button" onclick="window.print()" class="btn btn-brand rounded-pill px-4">
                <i class="bi bi-printer me-1"></i>Cetak / Simpan Tiket
            </button>
            <a href="{{ route('reservasi.index') }}" class="btn btn-outline-brand rounded-pill px-4">
                <i class="bi bi-card-list me-1"></i>Lihat Daftar Reservasi
            </a>
            <a href="{{ route('reservasi.create') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-plus-circle me-1"></i>Buat Reservasi Lagi
            </a>
            <a href="{{ route('home') }}" class="btn btn-light border rounded-pill px-4">
                <i class="bi bi-house-door me-1"></i>Beranda
            </a>
        </div>
    </div>
</div>
@endsection
