{{--
    Halaman Formulir Reservasi (resources/views/reservasi/create.blade.php)
--}}
@extends('layouts.app')

@section('title', 'Formulir Reservasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="text-center mb-4">
            <div class="eyebrow mb-1">Reservasi Meja</div>
            <h1 class="h2 fw-semibold mb-1">Formulir Pemesanan</h1>
            <p class="small text-muted-warm mb-3">Lengkapi data pemesanan di bawah ini untuk ditinjau pada tahap konfirmasi.</p>

            <div class="step-track">
                <div class="step-node active">
                    <span class="step-num">1</span> Isi Formulir
                </div>
                <span class="text-muted-warm small">/</span>
                <div class="step-node">
                    <span class="step-num">2</span> Konfirmasi Data
                </div>
                <span class="text-muted-warm small">/</span>
                <div class="step-node">
                    <span class="step-num">3</span> Tiket PDF
                </div>
            </div>
        </div>

        <div class="panel panel-accent-top p-4 p-md-5">
            <form action="{{ route('reservasi.konfirmasi') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <h2 class="h6 fw-semibold mb-3 pb-2 border-bottom" style="border-color: var(--border-line) !important; color: var(--brand);">
                        Informasi Pelanggan
                    </h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="nama"
                                   name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $draft['nama'] ?? '') }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $draft['email'] ?? '') }}"
                                   placeholder="contoh@email.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label fw-semibold">No. HP / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="no_hp"
                                   name="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp', $draft['no_hp'] ?? '') }}"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h2 class="h6 fw-semibold mb-3 pb-2 border-bottom" style="border-color: var(--border-line) !important; color: var(--brand);">
                        Detail Meja &amp; Jadwal
                    </h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="meja_id" class="form-label fw-semibold">Pilih Meja <span class="text-danger">*</span></label>
                            <select id="meja_id"
                                    name="meja_id"
                                    class="form-select @error('meja_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Meja --</option>
                                @foreach($meja as $m)
                                    <option value="{{ $m->id }}"
                                            data-kapasitas="{{ $m->kapasitas }}"
                                            {{ (string) $selectedMejaId === (string) $m->id ? 'selected' : '' }}
                                            {{ $m->status !== 'tersedia' ? 'disabled' : '' }}>
                                        {{ $m->nomor_meja }} — Kapasitas {{ $m->kapasitas }} orang
                                        @if($m->status !== 'tersedia')
                                            ({{ ucfirst(str_replace('_', ' ', $m->status)) }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text small text-muted-warm" id="kapasitasHint">Pilih meja sesuai jumlah tamu Anda.</div>
                            @error('meja_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jumlah_tamu" class="form-label fw-semibold">Jumlah Tamu <span class="text-danger">*</span></label>
                            <input type="number"
                                   id="jumlah_tamu"
                                   name="jumlah_tamu"
                                   class="form-control @error('jumlah_tamu') is-invalid @enderror"
                                   value="{{ old('jumlah_tamu', $draft['jumlah_tamu'] ?? 2) }}"
                                   min="1"
                                   required>
                            @error('jumlah_tamu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal" class="form-label fw-semibold">Tanggal Kedatangan <span class="text-danger">*</span></label>
                            <input type="date"
                                   id="tanggal"
                                   name="tanggal"
                                   class="form-control @error('tanggal') is-invalid @enderror"
                                   value="{{ old('tanggal', $draft['tanggal'] ?? date('Y-m-d')) }}"
                                   required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jam" class="form-label fw-semibold">Jam Kedatangan <span class="text-danger">*</span></label>
                            <input type="time"
                                   id="jam"
                                   name="jam"
                                   class="form-control @error('jam') is-invalid @enderror"
                                   value="{{ old('jam', $draft['jam'] ?? '19:00') }}"
                                   required>
                            @error('jam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="catatan" class="form-label fw-semibold">Catatan Tambahan <span class="text-muted-warm fw-normal">(Opsional)</span></label>
                            <textarea id="catatan"
                                      name="catatan"
                                      rows="3"
                                      class="form-control @error('catatan') is-invalid @enderror"
                                      placeholder="Misal: kursi bayi, dekat jendela, atau permintaan khusus lainnya">{{ old('catatan', $draft['catatan'] ?? '') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top" style="border-color: var(--border-line) !important;">
                    <a href="{{ route('home') }}" class="btn btn-line px-4">Kembali</a>
                    <button type="submit" class="btn btn-brand px-4 py-2">
                        Lanjut ke Konfirmasi <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const mejaSelect = document.getElementById('meja_id');
    const kapasitasHint = document.getElementById('kapasitasHint');
    const jumlahTamuInput = document.getElementById('jumlah_tamu');

    function updateKapasitasHint() {
        const option = mejaSelect.options[mejaSelect.selectedIndex];
        const kapasitas = option ? option.getAttribute('data-kapasitas') : null;

        if (kapasitas) {
            kapasitasHint.textContent = 'Kapasitas maksimal meja yang dipilih: ' + kapasitas + ' orang.';
            jumlahTamuInput.setAttribute('max', kapasitas);
        } else {
            kapasitasHint.textContent = 'Pilih meja sesuai jumlah tamu Anda.';
            jumlahTamuInput.removeAttribute('max');
        }
    }

    mejaSelect.addEventListener('change', updateKapasitasHint);
    updateKapasitasHint();
</script>
@endpush
