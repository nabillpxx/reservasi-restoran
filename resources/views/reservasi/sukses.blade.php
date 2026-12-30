{{--
    Halaman Reservasi Berhasil / Tiket (resources/views/reservasi/sukses.blade.php)
    -------------------------------------------------------------------------------
    Menampilkan bukti reservasi bergaya slip cetak restoran beserta tombol
    Unduh Tiket PDF (Dompdf) dan Cetak halaman.
--}}
@extends('layouts.app')

@section('title', 'Tiket ' . $reservasi->kode_reservasi)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- Header konfirmasi & stepper --}}
        <div class="text-center mb-4 no-print">
            <div class="eyebrow mb-1">Reservasi Tercatat</div>
            <h1 class="h2 fw-semibold mb-1" style="color: var(--brand);">Bukti Reservasi Anda</h1>
            <p class="small text-muted-warm mb-3">Simpan berkas PDF di bawah ini atau tunjukkan kode reservasi saat tiba di restoran.</p>

            <div class="step-track">
                <div class="step-node done">
                    <span class="step-num"><i class="bi bi-check"></i></span> Isi Formulir
                </div>
                <span class="text-muted-warm small">/</span>
                <div class="step-node done">
                    <span class="step-num"><i class="bi bi-check"></i></span> Konfirmasi Data
                </div>
                <span class="text-muted-warm small">/</span>
                <div class="step-node active">
                    <span class="step-num">3</span> Tiket PDF
                </div>
            </div>
        </div>

        {{-- Slip bukti tiket reservasi --}}
        <div class="slip-card mb-4">
            <div class="slip-head">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div style="font-size: 0.72rem; letter-spacing: 0.12em; text-transform: uppercase; color: #C7D7CD;" class="mb-1">
                            Bukti Reservasi Meja
                        </div>
                        <div class="font-serif fw-semibold fs-3 lh-1 mb-1">Restoran Rasa Nusantara</div>
                        <div class="small" style="color: #D2DED7;">Jl. Melati Raya No. 45, Jakarta Selatan &middot; (021) 555-0198</div>
                    </div>
                    <div class="px-3 py-2 text-md-end" style="background-color: #144930; border: 1px solid #E5A93B; border-radius: 4px;">
                        <div style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.08em; color: #FDEFD0;">Kode Reservasi</div>
                        <div class="font-monospace fw-bold fs-5 text-white">{{ $reservasi->kode_reservasi }}</div>
                    </div>
                </div>
            </div>

            <div class="p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="small text-muted-warm">
                        Dibuat pada {{ $reservasi->created_at ? $reservasi->created_at->translatedFormat('d M Y, H:i') : date('d M Y, H:i') }} WIB
                    </div>
                    <div>
                        @if($reservasi->status === 'dikonfirmasi')
                            <span class="tag tag-ok"><span class="tag-dot"></span>Dikonfirmasi</span>
                        @elseif($reservasi->status === 'dibatalkan')
                            <span class="tag tag-err"><span class="tag-dot"></span>Dibatalkan</span>
                        @else
                            <span class="tag tag-warn"><span class="tag-dot"></span>Menunggu Konfirmasi</span>
                        @endif
                    </div>
                </div>

                {{-- Strip 4 data utama --}}
                <div class="row g-0 text-center mb-4 border" style="border-color: var(--border-line) !important; background-color: var(--bg-canvas); border-radius: 6px; overflow: hidden;">
                    <div class="col-6 col-md-3 p-3 border-end border-bottom border-bottom-md-0" style="border-color: var(--border-line) !important;">
                        <div class="stat-label mb-1">Meja</div>
                        <div class="font-serif fw-semibold fs-4" style="color: var(--brand);">{{ $reservasi->meja->nomor_meja }}</div>
                    </div>
                    <div class="col-6 col-md-3 p-3 border-end-md border-bottom border-bottom-md-0" style="border-color: var(--border-line) !important;">
                        <div class="stat-label mb-1">Tanggal</div>
                        <div class="fw-semibold tabular-nums mt-1">{{ \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d M Y') }}</div>
                    </div>
                    <div class="col-6 col-md-3 p-3 border-end" style="border-color: var(--border-line) !important;">
                        <div class="stat-label mb-1">Jam</div>
                        <div class="fw-semibold tabular-nums mt-1">{{ \Carbon\Carbon::parse($reservasi->jam)->format('H:i') }} WIB</div>
                    </div>
                    <div class="col-6 col-md-3 p-3">
                        <div class="stat-label mb-1">Tamu</div>
                        <div class="fw-semibold mt-1">{{ $reservasi->jumlah_tamu }} orang</div>
                    </div>
                </div>

                <div class="row g-3 small mb-3">
                    <div class="col-md-6">
                        <div class="text-muted-warm">Nama Pelanggan</div>
                        <div class="fw-semibold fs-6" style="color: var(--ink-main);">{{ $reservasi->pelanggan->nama }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted-warm">Kontak</div>
                        <div class="fw-semibold" style="color: var(--ink-main);">{{ $reservasi->pelanggan->no_hp }}</div>
                        <div class="text-muted-warm">{{ $reservasi->pelanggan->email }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted-warm">Catatan Khusus</div>
                        <div class="fw-medium">{{ $reservasi->catatan ?: 'Tidak ada catatan tambahan.' }}</div>
                    </div>
                </div>

                <div class="slip-rule my-3"></div>

                <p class="small text-muted-warm mb-0">
                    Mohon tunjukkan tiket ini atau sebutkan kode <strong>{{ $reservasi->kode_reservasi }}</strong> kepada staf kami minimal 10 menit sebelum jadwal kedatangan.
                </p>
            </div>
        </div>

        {{-- Tombol aksi --}}
        <div class="d-flex flex-wrap justify-content-center gap-2 no-print">
            <a href="{{ route('reservasi.pdf', $reservasi->id) }}" class="btn btn-accent px-4 py-2">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh Tiket PDF
            </a>
            <button type="button" onclick="window.print()" class="btn btn-line px-4 py-2">
                <i class="bi bi-printer me-1"></i> Cetak Halaman
            </button>
            @auth
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('reservasi.index') }}" class="btn btn-outline-brand px-4 py-2">
                        Data Reservasi
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline-brand px-4 py-2">
                        Reservasi Saya
                    </a>
                @endif
            @endauth
            <a href="{{ route('home') }}" class="btn btn-line px-3 py-2">Beranda</a>
        </div>
    </div>
</div>
@endsection
