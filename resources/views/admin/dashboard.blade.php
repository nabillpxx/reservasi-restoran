{{--
    Dashboard Administrator (resources/views/admin/dashboard.blade.php)
    -------------------------------------------------------------------
    Menerima data dari AdminDashboardController@index.
--}}
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-3 border-bottom" style="border-color: var(--border-line) !important;">
    <div>
        <h1 class="h2 fw-semibold mb-1">Ringkasan Operasional</h1>
        <p class="small text-muted-warm mb-0">Pantau ketersediaan meja, konfirmasi reservasi masuk, dan cetak laporan PDF.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('reservasi.exportPdf') }}" class="btn btn-accent px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Laporan PDF
        </a>
        <a href="{{ route('meja.create') }}" class="btn btn-outline-brand px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Meja
        </a>
        <a href="{{ route('reservasi.index') }}" class="btn btn-brand px-3">
            Data Reservasi
        </a>
    </div>
</div>

{{-- Statistik KPI --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-block stat-teal">
            <div class="stat-label mb-1">Total Reservasi</div>
            <div class="stat-num" style="color: var(--teal);">{{ $totalReservasi }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-block stat-gold">
            <div class="stat-label mb-1">Perlu Konfirmasi</div>
            <div class="stat-num" style="color: var(--warn-ink);">{{ $menunggu }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-block stat-green">
            <div class="stat-label mb-1">Meja Tersedia</div>
            <div class="stat-num" style="color: var(--ok-ink);">{{ $mejaTersedia }}<span class="fs-6 text-muted-warm fw-normal"> / {{ $totalMeja }}</span></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-block stat-spice">
            <div class="stat-label mb-1">Akun Pelanggan</div>
            <div class="stat-num" style="color: var(--accent);">{{ $totalUser }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Tabel 8 reservasi terbaru --}}
    <div class="col-xl-8">
        <div class="panel overflow-hidden h-100">
            <div class="panel-header d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-semibold mb-0">Reservasi Terbaru</h2>
                <a href="{{ route('reservasi.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--brand);">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Kode</th>
                            <th>Pelanggan</th>
                            <th>Meja</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Berkas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasiTerbaru as $r)
                            <tr>
                                <td class="ps-4">
                                    <span class="font-monospace small fw-semibold" style="color: var(--brand);">{{ $r->kode_reservasi }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $r->pelanggan->nama }}</div>
                                    <div class="small text-muted-warm">{{ $r->pelanggan->no_hp }}</div>
                                </td>
                                <td>
                                    <span class="tag tag-neutral fw-semibold">{{ $r->meja->nomor_meja }}</span>
                                </td>
                                <td>
                                    <div class="small fw-medium tabular-nums">{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('d M Y') }}</div>
                                    <div class="small text-muted-warm tabular-nums">{{ \Carbon\Carbon::parse($r->jam)->format('H:i') }} &middot; {{ $r->jumlah_tamu }} org</div>
                                </td>
                                <td>
                                    <form action="{{ route('reservasi.updateStatus', $r->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm" style="min-width: 128px;" onchange="this.form.submit()">
                                            <option value="menunggu" {{ $r->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="dikonfirmasi" {{ $r->status === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                            <option value="dibatalkan" {{ $r->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('reservasi.sukses', $r->id) }}" class="btn btn-sm btn-line" title="Lihat Tiket">
                                            <i class="bi bi-ticket-perforated"></i>
                                        </a>
                                        <a href="{{ route('reservasi.pdf', $r->id) }}" class="btn btn-sm btn-outline-brand" title="Unduh Tiket PDF">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted-warm">
                                    Belum ada reservasi masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Panel kanan: status meja & ringkasan status reservasi --}}
    <div class="col-xl-4">
        <div class="panel p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-semibold mb-0">Status Meja</h2>
                <a href="{{ route('meja.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--brand);">Kelola</a>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="tag tag-ok">Tersedia: {{ $mejaTersedia }}</span>
                <span class="tag tag-warn">Dipesan: {{ $mejaDipesan }}</span>
                <span class="tag tag-err">Nonaktif: {{ $mejaTidakTersedia }}</span>
            </div>

            <div class="row g-2">
                @foreach($daftarMeja as $m)
                    <div class="col-4">
                        <a href="{{ route('meja.edit', $m->id) }}" class="text-decoration-none d-block">
                            @php
                                $boxStyle = $m->status === 'tersedia'
                                    ? 'background: var(--ok-bg); border-color: var(--ok-line); color: var(--ok-ink);'
                                    : ($m->status === 'dipesan'
                                        ? 'background: var(--warn-bg); border-color: var(--warn-line); color: var(--warn-ink);'
                                        : 'background: var(--err-bg); border-color: var(--err-line); color: var(--err-ink);');
                            @endphp
                            <div class="p-2 text-center border" style="border-radius: 6px; {{ $boxStyle }}">
                                <div class="fw-bold small">{{ $m->nomor_meja }}</div>
                                <div style="font-size: 0.7rem; opacity: 0.85;">{{ $m->kapasitas }} org</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="panel p-4">
            <h2 class="h6 fw-semibold mb-3">Distribusi Status Reservasi</h2>
            <div class="d-flex justify-content-between py-2 border-bottom small" style="border-color: #EFEAE0 !important;">
                <span class="text-muted-warm">Menunggu</span>
                <span class="fw-bold tabular-nums" style="color: var(--warn-ink);">{{ $menunggu }}</span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom small" style="border-color: #EFEAE0 !important;">
                <span class="text-muted-warm">Dikonfirmasi</span>
                <span class="fw-bold tabular-nums" style="color: var(--ok-ink);">{{ $dikonfirmasi }}</span>
            </div>
            <div class="d-flex justify-content-between py-2 small">
                <span class="text-muted-warm">Dibatalkan</span>
                <span class="fw-bold tabular-nums" style="color: var(--err-ink);">{{ $dibatalkan }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
