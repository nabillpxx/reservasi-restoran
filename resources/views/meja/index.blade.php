{{--
    Halaman Daftar Meja (resources/views/meja/index.blade.php)
    ----------------------------------------------------------
    Konfirmasi hapus menggunakan SweetAlert2 (atribut data-confirm).
--}}
@extends('layouts.admin')

@section('title', 'Daftar Meja')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--border-line) !important;">
    <div>
        <h1 class="h2 fw-semibold mb-1">Daftar Meja Restoran</h1>
        <p class="small text-muted-warm mb-0">Kelola nomor meja, kapasitas kursi, dan status ketersediaan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-line px-3">Kembali</a>
        <a href="{{ route('meja.create') }}" class="btn btn-brand px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Meja
        </a>
    </div>
</div>

{{-- Statistik meja --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-block stat-teal">
            <div class="stat-label mb-1">Total Meja</div>
            <div class="stat-num" style="color: var(--teal);">{{ $totalMeja }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-green">
            <div class="stat-label mb-1">Tersedia</div>
            <div class="stat-num" style="color: var(--ok-ink);">{{ $mejaTersedia }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-gold">
            <div class="stat-label mb-1">Dipesan</div>
            <div class="stat-num" style="color: var(--warn-ink);">{{ $mejaDipesan }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-err">
            <div class="stat-label mb-1">Tidak Tersedia</div>
            <div class="stat-num" style="color: var(--err-ink);">{{ $mejaTidakTersedia }}</div>
        </div>
    </div>
</div>

{{-- Tabel data meja --}}
<div class="panel overflow-hidden">
    <div class="panel-header d-flex justify-content-between align-items-center">
        <h2 class="h5 fw-semibold mb-0">Data Pilihan Meja</h2>
        <span class="tag tag-neutral">{{ $totalMeja }} meja</span>
    </div>

    <div class="table-responsive">
        <table class="table table-clean mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 64px;">No</th>
                    <th>Nomor Meja</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th>Riwayat Reservasi</th>
                    <th class="text-end pe-4" style="width: 240px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($meja as $m)
                    <tr>
                        <td class="ps-4 text-muted-warm tabular-nums">{{ $loop->iteration }}</td>
                        <td>
                            <span class="font-serif fw-semibold fs-6">{{ $m->nomor_meja }}</span>
                        </td>
                        <td>{{ $m->kapasitas }} orang</td>
                        <td>
                            @if($m->status === 'tersedia')
                                <span class="tag tag-ok"><span class="tag-dot"></span>Tersedia</span>
                            @elseif($m->status === 'dipesan')
                                <span class="tag tag-warn"><span class="tag-dot"></span>Dipesan</span>
                            @else
                                <span class="tag tag-err"><span class="tag-dot"></span>Tidak Tersedia</span>
                            @endif
                        </td>
                        <td class="text-muted-warm">{{ $m->reservasi_count }} reservasi</td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                @if($m->status === 'tersedia')
                                    <a href="{{ route('reservasi.create', ['meja_id' => $m->id]) }}" class="btn btn-sm btn-outline-brand">
                                        Pesan
                                    </a>
                                @endif
                                <a href="{{ route('meja.edit', $m->id) }}" class="btn btn-sm btn-line">
                                    Edit
                                </a>
                                <form action="{{ route('meja.destroy', $m->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      data-confirm="{{ $m->reservasi_count > 0 ? 'Meja ' . $m->nomor_meja . ' memiliki ' . $m->reservasi_count . ' data reservasi terkait yang juga akan ikut terhapus.' : 'Data meja ' . $m->nomor_meja . ' akan dihapus permanen.' }}"
                                      data-confirm-title="Hapus meja {{ $m->nomor_meja }}?"
                                      data-confirm-btn="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger-soft">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted-warm">
                            Belum ada data meja restoran. Klik <strong>Tambah Meja</strong> untuk mulai menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
