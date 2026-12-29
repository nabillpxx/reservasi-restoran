{{--
    Halaman Edit Meja (resources/views/meja/edit.blade.php)
    -------------------------------------------------------
    Menerima variabel `$meja` dari MejaController@edit.
    Perubahan dikirim melalui metode PUT ke route `meja.update`.
--}}
@extends('layouts.app')

@section('title', 'Edit Meja ' . $meja->nomor_meja)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        {{-- ==================== BLOK 1: HEADER & TOMBOL KEMBALI ==================== --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="fw-bold mb-1">Edit Meja {{ $meja->nomor_meja }}</h2>
                <p class="text-muted mb-0">Perbarui nomor meja, kapasitas tempat duduk, atau status ketersediaan.</p>
            </div>
            <a href="{{ route('meja.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        {{-- ==================== BLOK 2: KARTU FORMULIR EDIT MEJA ==================== --}}
        <div class="card-clean overflow-hidden">
            <div class="card-header bg-warning text-dark py-3 px-4">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-pencil-square me-2"></i>Formulir Edit Meja Restoran
                </h5>
            </div>

            <div class="card-body p-4">
                {{-- Form menggunakan method spoofing @method('PUT') agar sesuai route resource update --}}
                <form action="{{ route('meja.update', $meja->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Input Nomor Meja; default memakai data lama dari database --}}
                    <div class="mb-3">
                        <label for="nomor_meja" class="form-label fw-semibold">Nomor Meja <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nomor_meja"
                               name="nomor_meja"
                               class="form-control form-control-lg @error('nomor_meja') is-invalid @enderror"
                               value="{{ old('nomor_meja', $meja->nomor_meja) }}"
                               maxlength="20"
                               required>
                        @error('nomor_meja')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Input Kapasitas Meja --}}
                    <div class="mb-3">
                        <label for="kapasitas" class="form-label fw-semibold">Kapasitas (Orang) <span class="text-danger">*</span></label>
                        <input type="number"
                               id="kapasitas"
                               name="kapasitas"
                               class="form-control form-control-lg @error('kapasitas') is-invalid @enderror"
                               value="{{ old('kapasitas', $meja->kapasitas) }}"
                               min="1"
                               max="50"
                               required>
                        @error('kapasitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Dropdown Status Meja dengan opsi aktif sesuai status saat ini --}}
                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Status Meja <span class="text-danger">*</span></label>
                        <select id="status"
                                name="status"
                                class="form-select form-select-lg @error('status') is-invalid @enderror"
                                required>
                            <option value="tersedia" {{ old('status', $meja->status) === 'tersedia' ? 'selected' : '' }}>
                                Tersedia — Bisa dipesan pelanggan
                            </option>
                            <option value="dipesan" {{ old('status', $meja->status) === 'dipesan' ? 'selected' : '' }}>
                                Dipesan — Sedang dalam reservasi
                            </option>
                            <option value="tidak_tersedia" {{ old('status', $meja->status) === 'tidak_tersedia' ? 'selected' : '' }}>
                                Tidak Tersedia — Dalam perawatan / tutup sementara
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol aksi Batal dan Simpan Perubahan --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('meja.index') }}" class="btn btn-light border rounded-pill px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
