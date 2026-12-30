{{--
    Halaman Daftar Reservasi (resources/views/reservasi/index.blade.php)
    --------------------------------------------------------------------
    Menampilkan seluruh data reservasi, ekspor laporan PDF (Dompdf),
    ubah status langsung, tautan tiket & PDF per reservasi, dan hapus (SweetAlert2).
--}}
@extends('layouts.admin')

@section('title', 'Data Reservasi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--border-line) !important;">
    <div>
        <h1 class="h2 fw-semibold mb-1">Data Reservasi</h1>
        <p class="small text-muted-warm mb-0">Kelola status pemesanan meja, unduh tiket pelanggan, atau ekspor laporan ke PDF.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        {{-- Dropdown ekspor laporan PDF berdasarkan status --}}
        <div class="dropdown">
            <button class="btn btn-accent dropdown-toggle px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-file-earmark-pdf me-1"></i> Ekspor PDF
            </button>
            <ul class="dropdown-menu dropdown-menu-end py-1" style="border: 1px solid var(--border-line); border-radius: 8px; box-shadow: 0 6px 18px rgba(31,27,24,0.08);">
                <li><a class="dropdown-item small py-2" href="{{ route('reservasi.exportPdf') }}">Semua Status ({{ $totalReservasi }})</a></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li><a class="dropdown-item small py-2" href="{{ route('reservasi.exportPdf', ['status' => 'menunggu']) }}">Hanya Menunggu ({{ $menunggu }})</a></li>
                <li><a class="dropdown-item small py-2" href="{{ route('reservasi.exportPdf', ['status' => 'dikonfirmasi']) }}">Hanya Dikonfirmasi ({{ $dikonfirmasi }})</a></li>
                <li><a class="dropdown-item small py-2" href="{{ route('reservasi.exportPdf', ['status' => 'dibatalkan']) }}">Hanya Dibatalkan ({{ $dibatalkan }})</a></li>
            </ul>
        </div>

        <a href="{{ route('reservasi.create') }}" class="btn btn-brand px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Reservasi
        </a>
    </div>
</div>

{{-- Statistik reservasi --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-block stat-teal">
            <div class="stat-label mb-1">Total Reservasi</div>
            <div class="stat-num" style="color: var(--teal);">{{ $totalReservasi }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-gold">
            <div class="stat-label mb-1">Menunggu</div>
            <div class="stat-num" style="color: var(--warn-ink);">{{ $menunggu }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-green">
            <div class="stat-label mb-1">Dikonfirmasi</div>
            <div class="stat-num" style="color: var(--ok-ink);">{{ $dikonfirmasi }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-err">
            <div class="stat-label mb-1">Dibatalkan</div>
            <div class="stat-num" style="color: var(--err-ink);">{{ $dibatalkan }}</div>
        </div>
    </div>
</div>

{{-- Tabel daftar reservasi --}}
<div class="panel overflow-hidden">
    <div class="panel-header d-flex justify-content-between align-items-center">
        <h2 class="h5 fw-semibold mb-0">Daftar Reservasi Pelanggan</h2>
        <span class="tag tag-neutral">{{ $totalReservasi }} data</span>
    </div>

    <div class="table-responsive">
        <table class="table table-clean mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No</th>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Meja</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Tamu</th>
                    <th style="min-width: 145px;">Status</th>
                    <th class="text-end pe-4" style="min-width: 210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasi as $r)
                    <tr>
                        <td class="ps-4 text-muted-warm tabular-nums">{{ $loop->iteration }}</td>
                        <td>
                            <span class="font-monospace small fw-semibold" style="color: var(--brand);">{{ $r->kode_reservasi }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $r->pelanggan->nama }}</div>
                            <div class="small text-muted-warm">{{ $r->pelanggan->no_hp }}</div>
                        </td>
                        <td>
                            <span class="tag tag-neutral fw-semibold">{{ $r->meja->nomor_meja }}</span>
                        </td>
                        <td class="tabular-nums">{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('d M Y') }}</td>
                        <td class="tabular-nums">{{ \Carbon\Carbon::parse($r->jam)->format('H:i') }}</td>
                        <td>{{ $r->jumlah_tamu }} org</td>
                        <td>
                            <form action="{{ route('reservasi.updateStatus', $r->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="menunggu" {{ $r->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="dikonfirmasi" {{ $r->status === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                    <option value="dibatalkan" {{ $r->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('reservasi.sukses', $r->id) }}" class="btn btn-sm btn-line" title="Lihat Tiket">
                                    Tiket
                                </a>
                                <a href="{{ route('reservasi.pdf', $r->id) }}" class="btn btn-sm btn-outline-brand" title="Unduh Tiket PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <form action="{{ route('reservasi.destroy', $r->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      data-confirm="Data reservasi {{ $r->kode_reservasi }} atas nama {{ $r->pelanggan->nama }} akan dihapus permanen."
                                      data-confirm-title="Hapus reservasi?"
                                      data-confirm-btn="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger-soft" title="Hapus Reservasi">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted-warm">
                            Belum ada data reservasi. Klik <strong>Tambah Reservasi</strong> untuk membuat pemesanan baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
