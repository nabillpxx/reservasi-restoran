{{--
    Halaman Daftar Meja (resources/views/meja/index.blade.php)
    ----------------------------------------------------------
    Menerima data dari MejaController@index:
    - $meja              : koleksi seluruh meja beserta atribut `reservasi_count`
    - $totalMeja         : jumlah total meja
    - $mejaTersedia      : jumlah meja berstatus 'tersedia'
    - $mejaDipesan       : jumlah meja berstatus 'dipesan'
    - $mejaTidakTersedia : jumlah meja berstatus 'tidak_tersedia'
--}}
@extends('layouts.app')

@section('title', 'Daftar Meja')

@section('content')
{{-- ==================== BLOK 1: HEADER HALAMAN & TOMBOL AKSI ==================== --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Daftar Meja Restoran</h2>
        <p class="text-muted mb-0">Kelola pilihan meja restoran: tambah meja baru, ubah informasi, atau hapus data meja.</p>
    </div>
    {{-- Tombol kembali ke beranda dan tombol tambah meja baru --}}
    <div class="d-flex gap-2">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Beranda
        </a>
        <a href="{{ route('meja.create') }}" class="btn btn-brand rounded-pill px-4">
            <i class="bi bi-plus-circle me-1"></i>Tambah Meja
        </a>
    </div>
</div>

{{-- ==================== BLOK 2: RINGKASAN STATUS MEJA ==================== --}}
{{-- Kartu statistik jumlah meja berdasarkan status ketersediaannya --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small mb-1">Total Meja</div>
            <div class="fs-4 fw-bold">{{ $totalMeja }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card border-success-subtle">
            <div class="text-success small mb-1">Tersedia</div>
            <div class="fs-4 fw-bold text-success">{{ $mejaTersedia }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card border-warning-subtle">
            <div class="text-warning small mb-1">Dipesan</div>
            <div class="fs-4 fw-bold text-warning">{{ $mejaDipesan }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card border-danger-subtle">
            <div class="text-danger small mb-1">Tidak Tersedia</div>
            <div class="fs-4 fw-bold text-danger">{{ $mejaTidakTersedia }}</div>
        </div>
    </div>
</div>

{{-- ==================== BLOK 3: TABEL DATA PILIHAN MEJA ==================== --}}
<div class="card-clean overflow-hidden">
    {{-- Header kartu tabel beserta badge total jumlah baris --}}
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap text-success me-2"></i>Data Pilihan Meja</h5>
        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">{{ $totalMeja }} meja</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4" style="width: 70px;">No</th>
                    <th>Nomor Meja</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th>Riwayat Reservasi</th>
                    <th class="text-end pe-4" style="width: 260px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Looping seluruh data meja; jika kosong tampilkan blok @empty --}}
                @forelse($meja as $m)
                    <tr>
                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <span class="fw-bold fs-6 text-dark">{{ $m->nomor_meja }}</span>
                        </td>
                        <td>
                            <i class="bi bi-people text-success me-1"></i>{{ $m->kapasitas }} orang
                        </td>
                        {{-- Badge warna status meja menyesuaikan nilai kolom `status` --}}
                        <td>
                            @if($m->status === 'tersedia')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                    <i class="bi bi-check-circle me-1"></i>Tersedia
                                </span>
                            @elseif($m->status === 'dipesan')
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-2">
                                    <i class="bi bi-clock me-1"></i>Dipesan
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2">
                                    <i class="bi bi-x-circle me-1"></i>Tidak Tersedia
                                </span>
                            @endif
                        </td>
                        {{-- Jumlah riwayat reservasi yang terhubung ke meja ini --}}
                        <td>
                            <span class="text-muted">{{ $m->reservasi_count }} reservasi</span>
                        </td>
                        {{-- Kolom tombol aksi: Pesan (jika tersedia), Edit, dan Hapus --}}
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                                {{-- Tombol Pesan hanya ditampilkan jika meja sedang tersedia --}}
                                @if($m->status === 'tersedia')
                                    <a href="{{ route('reservasi.create', ['meja_id' => $m->id]) }}" class="btn btn-sm btn-outline-success rounded-pill px-3" title="Pesan Meja">
                                        <i class="bi bi-calendar-plus"></i> Pesan
                                    </a>
                                @endif
                                {{-- Tombol menuju halaman form edit meja --}}
                                <a href="{{ route('meja.edit', $m->id) }}" class="btn btn-sm btn-warning rounded-pill px-3" title="Edit Meja">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                {{-- Form hapus meja dengan method spoofing DELETE & dialog konfirmasi --}}
                                <form action="{{ route('meja.destroy', $m->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('{{ $m->reservasi_count > 0 ? 'Meja ' . $m->nomor_meja . ' memiliki ' . $m->reservasi_count . ' data reservasi terkait yang juga akan terhapus. Yakin hapus meja ini?' : 'Yakin ingin menghapus meja ' . $m->nomor_meja . '?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3" title="Hapus Meja">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    {{-- Tampilan saat belum ada data meja sama sekali --}}
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data meja restoran. Klik tombol <strong>Tambah Meja</strong> untuk mulai menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
