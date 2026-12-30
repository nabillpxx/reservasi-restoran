{{--
    Halaman Konfirmasi Reservasi (resources/views/reservasi/konfirmasi.blade.php)
--}}
@extends('layouts.app')

@section('title', 'Konfirmasi Reservasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center mb-4">
            <div class="eyebrow mb-1">Reservasi Meja</div>
            <h1 class="h2 fw-semibold mb-1">Periksa Detail Pesanan</h1>
            <p class="small text-muted-warm mb-3">Pastikan seluruh data berikut sudah benar sebelum reservasi disimpan.</p>

            <div class="step-track">
                <div class="step-node done">
                    <span class="step-num"><i class="bi bi-check"></i></span> Isi Formulir
                </div>
                <span class="text-muted-warm small">/</span>
                <div class="step-node active">
                    <span class="step-num">2</span> Konfirmasi Data
                </div>
                <span class="text-muted-warm small">/</span>
                <div class="step-node">
                    <span class="step-num">3</span> Tiket PDF
                </div>
            </div>
        </div>

        <div class="panel panel-gold-top overflow-hidden">
            <div class="panel-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h5 fw-semibold mb-0">Ringkasan Pemesanan</h2>
                <span class="tag tag-warn"><span class="tag-dot"></span>Belum Disimpan</span>
            </div>

            <div class="p-4">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 h-100" style="background-color: var(--bg-canvas); border: 1px solid var(--border-line); border-radius: 6px;">
                            <div class="stat-label mb-3">Data Pelanggan</div>
                            <div class="mb-2">
                                <div class="small text-muted-warm">Nama Lengkap</div>
                                <div class="fw-semibold">{{ $data['nama'] }}</div>
                            </div>
                            <div class="mb-2">
                                <div class="small text-muted-warm">Email</div>
                                <div class="fw-medium">{{ $data['email'] }}</div>
                            </div>
                            <div>
                                <div class="small text-muted-warm">No. HP / WhatsApp</div>
                                <div class="fw-medium">{{ $data['no_hp'] }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 h-100" style="background-color: var(--bg-canvas); border: 1px solid var(--border-line); border-radius: 6px;">
                            <div class="stat-label mb-3">Meja &amp; Jadwal</div>
                            <div class="mb-2">
                                <div class="small text-muted-warm">Pilihan Meja</div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="font-serif fw-semibold fs-5" style="color: var(--brand);">Meja {{ $meja->nomor_meja }}</span>
                                    <span class="tag tag-neutral">Maks. {{ $meja->kapasitas }} org</span>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <div class="small text-muted-warm">Tanggal</div>
                                    <div class="fw-semibold tabular-nums">{{ \Carbon\Carbon::parse($data['tanggal'])->translatedFormat('d M Y') }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="small text-muted-warm">Jam</div>
                                    <div class="fw-semibold tabular-nums">{{ \Carbon\Carbon::parse($data['jam'])->format('H:i') }} WIB</div>
                                </div>
                            </div>
                            <div>
                                <div class="small text-muted-warm">Jumlah Tamu</div>
                                <div class="fw-semibold">{{ $data['jumlah_tamu'] }} orang</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3 border" style="border-color: var(--border-line) !important; border-radius: 6px;">
                            <div class="small text-muted-warm fw-semibold mb-1">Catatan Tambahan</div>
                            <div class="small">{{ !empty($data['catatan']) ? $data['catatan'] : 'Tidak ada catatan tambahan.' }}</div>
                        </div>
                    </div>
                </div>

                <div class="panel-linen p-3 small mb-4" style="border-left: 3px solid var(--accent); border-radius: 4px;">
                    Setelah dikonfirmasi, reservasi tercatat dengan status awal <strong>Menunggu</strong> dan tiket PDF langsung tersedia untuk diunduh.
                </div>

                <form action="{{ route('reservasi.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="nama" value="{{ $data['nama'] }}">
                    <input type="hidden" name="email" value="{{ $data['email'] }}">
                    <input type="hidden" name="no_hp" value="{{ $data['no_hp'] }}">
                    <input type="hidden" name="meja_id" value="{{ $data['meja_id'] }}">
                    <input type="hidden" name="tanggal" value="{{ $data['tanggal'] }}">
                    <input type="hidden" name="jam" value="{{ $data['jam'] }}">
                    <input type="hidden" name="jumlah_tamu" value="{{ $data['jumlah_tamu'] }}">
                    <input type="hidden" name="catatan" value="{{ $data['catatan'] ?? '' }}">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top" style="border-color: var(--border-line) !important;">
                        <a href="{{ route('reservasi.create') }}" class="btn btn-line px-4">Ubah Data</a>
                        <button type="submit" class="btn btn-brand px-4 py-2">
                            <i class="bi bi-check2 me-1"></i> Konfirmasi &amp; Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
