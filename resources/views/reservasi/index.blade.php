{{--
    Halaman Daftar Reservasi (resources/views/reservasi/index.blade.php)
    --------------------------------------------------------------------
    Menerima data dari ReservasiController@index:
    - $reservasi      : koleksi reservasi beserta relasi pelanggan & meja
    - $totalReservasi : jumlah seluruh reservasi
    - $menunggu       : jumlah reservasi berstatus 'menunggu'
    - $dikonfirmasi   : jumlah reservasi berstatus 'dikonfirmasi'
    - $dibatalkan     : jumlah reservasi berstatus 'dibatalkan'
    Mempertahankan seluruh fitur LK 5 (lihat, ubah status, hapus) + tautan lihat tiket LK 8.
--}}
@extends('layouts.app')

@section('title', 'Daftar Reservasi')

@section('content')
{{-- ==================== BLOK 1: HEADER HALAMAN & TOMBOL AKSI ==================== --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Daftar Reservasi</h2>
        <p class="text-muted mb-0">Pantau seluruh pemesanan meja, lihat tiket bukti reservasi, ubah status, atau hapus data reservasi.</p>
    </div>
    {{-- Tombol menuju halaman daftar meja dan form tambah reservasi --}}
    <div class="d-flex gap-2">
        <a href="{{ route('meja.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-grid-3x3-gap me-1"></i>Daftar Meja
        </a>
        <a href="{{ route('reservasi.create') }}" class="btn btn-brand rounded-pill px-4">
            <i class="bi bi-plus-circle me-1"></i>Tambah Reservasi
        </a>
    </div>
</div>

{{-- ==================== BLOK 2: RINGKASAN STATUS RESERVASI ==================== --}}
{{-- 4 kartu statistik untuk memantau jumlah reservasi per status --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small mb-1">Total Reservasi</div>
            <div class="fs-4 fw-bold">{{ $totalReservasi }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card border-warning-subtle">
            <div class="text-warning-emphasis small mb-1">Menunggu</div>
            <div class="fs-4 fw-bold text-warning">{{ $menunggu }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card border-success-subtle">
            <div class="text-success small mb-1">Dikonfirmasi</div>
            <div class="fs-4 fw-bold text-success">{{ $dikonfirmasi }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card border-danger-subtle">
            <div class="text-danger small mb-1">Dibatalkan</div>
            <div class="fs-4 fw-bold text-danger">{{ $dibatalkan }}</div>
        </div>
    </div>
</div>

{{-- ==================== BLOK 3: TABEL DAFTAR RESERVASI (LK 5 + TIKET LK 8) ==================== --}}
<div class="card-clean overflow-hidden">
    <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-card-list me-2"></i>Data Reservasi Pelanggan</h5>
        <span class="badge bg-secondary rounded-pill px-3 py-2">{{ $totalReservasi }} data</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Meja</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Tamu</th>
                    <th style="min-width: 155px;">Status</th>
                    <th class="text-end pe-4" style="min-width: 185px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Looping seluruh data reservasi; jika kosong tampilkan baris pesan @empty --}}
                @forelse($reservasi as $r)
                    <tr>
                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                        {{-- Kode unik tiket reservasi dari accessor model Reservasi --}}
                        <td>
                            <span class="font-monospace small fw-semibold text-success">{{ $r->kode_reservasi }}</span>
                        </td>
                        {{-- Nama dan nomor HP pelanggan dari relasi belongsTo `pelanggan` --}}
                        <td>
                            <div class="fw-semibold">{{ $r->pelanggan->nama }}</div>
                            <div class="small text-muted">{{ $r->pelanggan->no_hp }}</div>
                        </td>
                        {{-- Nomor meja dari relasi belongsTo `meja` --}}
                        <td>
                            <span class="badge bg-light text-dark border fw-semibold">{{ $r->meja->nomor_meja }}</span>
                        </td>
                        <td>{{ $r->tanggal }}</td>
                        {{-- Format jam ke HH:MM agar lebih ringkas tanpa detik --}}
                        <td>{{ \Carbon\Carbon::parse($r->jam)->format('H:i') }}</td>
                        <td>{{ $r->jumlah_tamu }} org</td>
                        {{-- Fitur LK 5: ubah status otomatis mengirim PATCH saat pilihan dropdown berubah --}}
                        <td>
                            <form action="{{ route('reservasi.updateStatus', $r->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <select name="status"
                                        class="form-select form-select-sm"
                                        onchange="this.form.submit()">
                                    <option value="menunggu" {{ $r->status == 'menunggu' ? 'selected' : '' }}>
                                        Menunggu
                                    </option>
                                    <option value="dikonfirmasi" {{ $r->status == 'dikonfirmasi' ? 'selected' : '' }}>
                                        Dikonfirmasi
                                    </option>
                                    <option value="dibatalkan" {{ $r->status == 'dibatalkan' ? 'selected' : '' }}>
                                        Dibatalkan
                                    </option>
                                </select>
                            </form>
                        </td>
                        {{-- Kolom aksi: buka bukti tiket (LK 8) dan hapus reservasi (LK 5) --}}
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('reservasi.sukses', $r->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3" title="Lihat Tiket">
                                    <i class="bi bi-ticket-perforated"></i> Tiket
                                </a>
                                {{-- Form hapus dengan method spoofing DELETE & dialog konfirmasi --}}
                                <form action="{{ route('reservasi.destroy', $r->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus reservasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3" title="Hapus Reservasi">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    {{-- Tampilan saat belum ada data reservasi --}}
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                            Belum ada data reservasi. Klik <strong>Tambah Reservasi</strong> untuk membuat pemesanan baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
