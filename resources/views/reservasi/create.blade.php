{{--
    Halaman Formulir Reservasi (resources/views/reservasi/create.blade.php)
    -----------------------------------------------------------------------
    Menerima data dari ReservasiController@create:
    - $meja           : daftar seluruh meja restoran
    - $selectedMejaId : ID meja yang otomatis dipilih (dari URL ?meja_id=, old input, atau draft)
    - $draft          : data sebelumnya dari session jika pengguna kembali dari halaman konfirmasi
    Form dikirim ke route `reservasi.konfirmasi` (belum langsung disimpan ke database).
--}}
@extends('layouts.app')

@section('title', 'Formulir Reservasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        {{-- ==================== BLOK 1: JUDUL & INDIKATOR LANGKAH (STEPPER) ==================== --}}
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Formulir Reservasi Meja</h2>
            <p class="text-muted mb-3">Isi data pemesanan di bawah ini. Anda akan memeriksa ulang detailnya pada tahap konfirmasi.</p>

            {{-- Penanda bahwa pengguna sedang berada di Langkah 1 dari 3 --}}
            <div class="stepper">
                <div class="step-item active">
                    <i class="bi bi-1-circle-fill"></i> Isi Formulir
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
                <div class="step-item">
                    <i class="bi bi-2-circle"></i> Konfirmasi Data
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
                <div class="step-item">
                    <i class="bi bi-3-circle"></i> Reservasi Berhasil
                </div>
            </div>
        </div>

        {{-- ==================== BLOK 2: KARTU FORMULIR RESERVASI ==================== --}}
        <div class="card-clean overflow-hidden">
            <div class="card-header bg-success text-white py-3 px-4">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-calendar-plus me-2"></i>Data Reservasi Pelanggan
                </h5>
            </div>

            <div class="card-body p-4">
                {{-- Submit menuju tahap validasi awal & halaman konfirmasi --}}
                <form action="{{ route('reservasi.konfirmasi') }}" method="POST">
                    @csrf

                    {{-- Sub-bagian A: Identitas Pelanggan --}}
                    <h6 class="text-success fw-bold text-uppercase small mb-3">
                        <i class="bi bi-person-lines-fill me-1"></i>Informasi Pelanggan
                    </h6>
                    <div class="row g-3 mb-4">
                        {{-- Input Nama Lengkap --}}
                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-semibold">Nama Pelanggan <span class="text-danger">*</span></label>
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

                        {{-- Input Email (digunakan sebagai kunci unik pelanggan) --}}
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

                        {{-- Input Nomor HP / WhatsApp --}}
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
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

                    <hr class="my-4">

                    {{-- Sub-bagian B: Pilihan Meja, Jadwal, & Catatan --}}
                    <h6 class="text-success fw-bold text-uppercase small mb-3">
                        <i class="bi bi-calendar-event me-1"></i>Detail Pemesanan Meja
                    </h6>
                    <div class="row g-3 mb-4">
                        {{-- Dropdown Meja; opsi yang statusnya bukan 'tersedia' otomatis dinonaktifkan --}}
                        <div class="col-md-6">
                            <label for="meja_id" class="form-label fw-semibold">Pilih Meja <span class="text-danger">*</span></label>
                            <select id="meja_id"
                                    name="meja_id"
                                    class="form-select @error('meja_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Meja --</option>
                                @foreach($meja as $m)
                                    {{-- Atribut data-kapasitas dibaca JavaScript untuk batas maksimal tamu --}}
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
                            {{-- Teks bantuan kapasitas yang diperbarui otomatis saat pilihan meja berubah --}}
                            <div class="form-text" id="kapasitasHint">Pilih meja sesuai jumlah tamu Anda.</div>
                            @error('meja_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Input Jumlah Tamu (atribut max disesuaikan dinamis oleh JS) --}}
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

                        {{-- Input Tanggal Kedatangan (default hari ini) --}}
                        <div class="col-md-6">
                            <label for="tanggal" class="form-label fw-semibold">Tanggal Reservasi <span class="text-danger">*</span></label>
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

                        {{-- Input Jam Kedatangan (default 19:00) --}}
                        <div class="col-md-6">
                            <label for="jam" class="form-label fw-semibold">Jam Reservasi <span class="text-danger">*</span></label>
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

                        {{-- Input Catatan Tambahan (opsional) --}}
                        <div class="col-12">
                            <label for="catatan" class="form-label fw-semibold">Catatan Tambahan <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea id="catatan"
                                      name="catatan"
                                      rows="3"
                                      class="form-control @error('catatan') is-invalid @enderror"
                                      placeholder="Contoh: Kursi bayi, area dekat jendela, atau perayaan ulang tahun">{{ old('catatan', $draft['catatan'] ?? '') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol navigasi kembali ke beranda & lanjut ke halaman konfirmasi --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                        <a href="{{ route('home') }}" class="btn btn-light border rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                        </a>
                        <button type="submit" class="btn btn-brand btn-lg rounded-pill px-4">
                            Lanjut ke Konfirmasi <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- ==================== BLOK 3: SCRIPT BANTUAN KAPASITAS MEJA ==================== --}}
@push('scripts')
<script>
    // Ambil elemen dropdown meja, teks petunjuk kapasitas, dan input jumlah tamu
    const mejaSelect = document.getElementById('meja_id');
    const kapasitasHint = document.getElementById('kapasitasHint');
    const jumlahTamuInput = document.getElementById('jumlah_tamu');

    // Perbarui petunjuk kapasitas & batas atribut max pada input jumlah tamu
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

    // Jalankan saat pilihan meja diubah dan juga sekali saat halaman pertama dimuat
    mejaSelect.addEventListener('change', updateKapasitasHint);
    updateKapasitasHint();
</script>
@endpush
