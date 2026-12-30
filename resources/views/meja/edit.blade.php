{{--
    Halaman Edit Meja (resources/views/meja/edit.blade.php)
--}}
@extends('layouts.admin')

@section('title', 'Edit Meja ' . $meja->nomor_meja)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom" style="border-color: var(--border-line) !important;">
            <div>
                <h1 class="h2 fw-semibold mb-1">Edit Meja {{ $meja->nomor_meja }}</h1>
                <p class="small text-muted-warm mb-0">Perbarui nomor meja, kapasitas kursi, atau status ketersediaan.</p>
            </div>
            <a href="{{ route('meja.index') }}" class="btn btn-line btn-sm px-3">Kembali</a>
        </div>

        <div class="panel panel-gold-top p-4">
            <form action="{{ route('meja.update', $meja->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nomor_meja" class="form-label fw-semibold small">Nomor Meja <span class="text-danger">*</span></label>
                    <input type="text"
                           id="nomor_meja"
                           name="nomor_meja"
                           class="form-control @error('nomor_meja') is-invalid @enderror"
                           value="{{ old('nomor_meja', $meja->nomor_meja) }}"
                           maxlength="20"
                           required>
                    @error('nomor_meja')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kapasitas" class="form-label fw-semibold small">Kapasitas (Orang) <span class="text-danger">*</span></label>
                    <input type="number"
                           id="kapasitas"
                           name="kapasitas"
                           class="form-control @error('kapasitas') is-invalid @enderror"
                           value="{{ old('kapasitas', $meja->kapasitas) }}"
                           min="1"
                           max="50"
                           required>
                    @error('kapasitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold small">Status Meja <span class="text-danger">*</span></label>
                    <select id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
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

                <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color: #EFEAE0 !important;">
                    <a href="{{ route('meja.index') }}" class="btn btn-line px-4">Batal</a>
                    <button type="submit" class="btn btn-brand px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
