{{--
    Halaman Tambah Meja (resources/views/meja/create.blade.php)
    -----------------------------------------------------------
    Menampilkan formulir untuk menambahkan data meja baru ke tabel `meja`.
    Data form dikirim melalui POST ke route `meja.store` (MejaController@store).
--}}
@extends('layouts.app')

@section('title', 'Tambah Meja')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        {{-- ==================== BLOK 1: HEADER & TOMBOL KEMBALI ==================== --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="fw-bold mb-1">Tambah Data Meja</h2>
                <p class="text-muted mb-0">Lengkapi informasi meja baru yang akan tersedia untuk reservasi pelanggan.</p>
            </div>
            <a href="{{ route('meja.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        {{-- ==================== BLOK 2: KARTU FORMULIR TAMBAH MEJA ==================== --}}
        <div class="card-clean overflow-hidden">
            <div class="card-header bg-success text-white py-3 px-4">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-plus-circle me-2"></i>Formulir Tambah Meja Restoran
                </h5>
            </div>

            <div class="card-body p-4">
                {{-- Form POST ke MejaController@store dengan proteksi @csrf --}}
                <form action="{{ route('meja.store') }}" method="POST">
                    @csrf

                    {{-- Input Nomor Meja (kode unik, otomatis diubah huruf besar oleh controller) --}}
                    <div class="mb-3">
                        <label for="nomor_meja" class="form-label fw-semibold">Nomor Meja <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nomor_meja"
                               name="nomor_meja"
                               class="form-control form-control-lg @error('nomor_meja') is-invalid @enderror"
                               value="{{ old('nomor_meja') }}"
                               placeholder="Contoh: M06 atau VIP1"
                               maxlength="20"
                               required>
                        <div class="form-text">Gunakan kode unik untuk setiap meja (otomatis diubah ke huruf besar).</div>
                        @error('nomor_meja')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Input Kapasitas Maksimal Tamu per Meja --}}
                    <div class="mb-3">
                        <label for="kapasitas" class="form-label fw-semibold">Kapasitas (Orang) <span class="text-danger">*</span></label>
                        <input type="number"
                               id="kapasitas"
                               name="kapasitas"
                               class="form-control form-control-lg @error('kapasitas') is-invalid @enderror"
                               value="{{ old('kapasitas', 2) }}"
                               min="1"
                               max="50"
                               required>
                        @error('kapasitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Dropdown Status Awal Ketersediaan Meja --}}
                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Status Meja <span class="text-danger">*</span></label>
                        <select id="status"
                                name="status"
                                class="form-select form-select-lg @error('status') is-invalid @enderror"
                                required>
                            <option value="tersedia" {{ old('status', 'tersedia') === 'tersedia' ? 'selected' : '' }}>
                                Tersedia — Bisa dipesan pelanggan
                            </option>
                            <option value="dipesan" {{ old('status') === 'dipesan' ? 'selected' : '' }}>
                                Dipesan — Sedang dalam reservasi
                            </option>
                            <option value="tidak_tersedia" {{ old('status') === 'tidak_tersedia' ? 'selected' : '' }}>
                                Tidak Tersedia — Dalam perawatan / tutup sementara
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol aksi Batal dan Simpan --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('meja.index') }}" class="btn btn-light border rounded-pill px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-brand rounded-pill px-4">
                            <i class="bi bi-save me-1"></i>Simpan Meja
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
