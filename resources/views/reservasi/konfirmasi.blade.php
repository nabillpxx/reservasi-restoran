{{--
    Halaman Konfirmasi Reservasi (resources/views/reservasi/konfirmasi.blade.php)
    -----------------------------------------------------------------------------
    Menerima data dari ReservasiController@showKonfirmasi:
    - $data : array draft reservasi yang tersimpan sementara di session
    - $meja : model Meja sesuai $data['meja_id']
    Tujuan: pengguna memeriksa ulang seluruh detail sebelum disimpan ke database.
--}}
@extends('layouts.app')

@section('title', 'Konfirmasi Reservasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- ==================== BLOK 1: JUDUL & INDIKATOR LANGKAH (STEPPER) ==================== --}}
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Konfirmasi Detail Reservasi</h2>
            <p class="text-muted mb-3">Periksa kembali seluruh informasi pemesanan Anda sebelum menyimpan reservasi.</p>

            {{-- Langkah 1 ditandai selesai, Langkah 2 ditandai aktif --}}
            <div class="stepper">
                <div class="step-item completed">
                    <i class="bi bi-check-circle-fill"></i> Isi Formulir
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
                <div class="step-item active">
                    <i class="bi bi-2-circle-fill"></i> Konfirmasi Data
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
                <div class="step-item">
                    <i class="bi bi-3-circle"></i> Reservasi Berhasil
                </div>
            </div>
        </div>

        {{-- ==================== BLOK 2: RINGKASAN DATA PEMESANAN ==================== --}}
        <div class="card-clean overflow-hidden">
            {{-- Header kartu konfirmasi --}}
            <div class="card-header bg-warning-subtle border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                <h5 class="mb-0 fw-bold text-warning-emphasis">
                    <i class="bi bi-clipboard-check me-2"></i>Ringkasan Pemesanan
                </h5>
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Menunggu Konfirmasi Anda</span>
            </div>

            <div class="card-body p-4">
                <div class="row g-4">
                    {{-- Kolom kiri: ringkasan identitas pelanggan --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-light h-100">
                            <h6 class="text-success fw-bold text-uppercase small mb-3">
                                <i class="bi bi-person-fill me-1"></i>Data Pelanggan
                            </h6>
                            <div class="mb-2">
                                <div class="small text-muted">Nama Lengkap</div>
                                <div class="fw-semibold fs-6">{{ $data['nama'] }}</div>
                            </div>
                            <div class="mb-2">
                                <div class="small text-muted">Email</div>
                                <div class="fw-semibold">{{ $data['email'] }}</div>
                            </div>
                            <div>
                                <div class="small text-muted">Nomor HP / WhatsApp</div>
                                <div class="fw-semibold">{{ $data['no_hp'] }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom kanan: ringkasan pilihan meja, tanggal, jam, dan jumlah tamu --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-light h-100">
                            <h6 class="text-success fw-bold text-uppercase small mb-3">
                                <i class="bi bi-grid-3x3-gap-fill me-1"></i>Detail Meja & Jadwal
                            </h6>
                            <div class="mb-2">
                                <div class="small text-muted">Pilihan Meja</div>
                                <div class="fw-bold fs-5 text-success">
                                    Meja {{ $meja->nomor_meja }}
                                    <span class="badge bg-success-subtle text-success fs-6 fw-normal ms-1">
                                        Maks. {{ $meja->kapasitas }} orang
                                    </span>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <div class="small text-muted">Tanggal</div>
                                    {{-- Format tanggal menjadi bahasa Indonesia dengan Carbon --}}
                                    <div class="fw-semibold">{{ \Carbon\Carbon::parse($data['tanggal'])->translatedFormat('d M Y') }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="small text-muted">Jam</div>
                                    <div class="fw-semibold">{{ \Carbon\Carbon::parse($data['jam'])->format('H:i') }} WIB</div>
                                </div>
                            </div>
                            <div>
                                <div class="small text-muted">Jumlah Tamu</div>
                                <div class="fw-semibold">{{ $data['jumlah_tamu'] }} orang</div>
                            </div>
                        </div>
                    </div>

                    {{-- Baris penuh: ringkasan catatan tambahan --}}
                    <div class="col-12">
                        <div class="p-3 rounded-4 border bg-white">
                            <div class="small text-muted fw-semibold mb-1">
                                <i class="bi bi-chat-left-text me-1"></i>Catatan Tambahan
                            </div>
                            <div class="text-dark">
                                {{ !empty($data['catatan']) ? $data['catatan'] : 'Tidak ada catatan tambahan.' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pesan informasi alur setelah tombol konfirmasi ditekan --}}
                <div class="alert alert-info border-0 rounded-3 mt-4 mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Setelah menekan tombol <strong>Konfirmasi Pemesanan</strong>, data reservasi akan disimpan dengan status awal <strong>Menunggu</strong> dan tiket reservasi akan langsung ditampilkan.
                </div>

                {{-- ==================== BLOK 3: FORM TOMBOL KONFIRMASI SIMPAN ==================== --}}
                {{-- Data dikirim ulang lewat hidden input dan tetap divalidasi di sisi server --}}
                <form action="{{ route('reservasi.store') }}" method="POST" class="mt-4">
                    @csrf
                    <input type="hidden" name="nama" value="{{ $data['nama'] }}">
                    <input type="hidden" name="email" value="{{ $data['email'] }}">
                    <input type="hidden" name="no_hp" value="{{ $data['no_hp'] }}">
                    <input type="hidden" name="meja_id" value="{{ $data['meja_id'] }}">
                    <input type="hidden" name="tanggal" value="{{ $data['tanggal'] }}">
                    <input type="hidden" name="jam" value="{{ $data['jam'] }}">
                    <input type="hidden" name="jumlah_tamu" value="{{ $data['jumlah_tamu'] }}">
                    <input type="hidden" name="catatan" value="{{ $data['catatan'] ?? '' }}">

                    {{-- Tombol kembali untuk mengubah data (draft masih tersimpan di session) & tombol simpan --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <a href="{{ route('reservasi.create') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-pencil me-1"></i>Ubah Data
                        </a>
                        <button type="submit" class="btn btn-brand btn-lg rounded-pill px-4">
                            <i class="bi bi-check2-circle me-1"></i>Konfirmasi Pemesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
