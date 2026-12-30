{{--
    Dashboard User / Pelanggan (resources/views/user/dashboard.blade.php)
    ---------------------------------------------------------------------
    Menampilkan ringkasan dan riwayat reservasi milik akun pelanggan yang login,
    lengkap dengan unduh tiket PDF (Dompdf) dan konfirmasi pembatalan (SweetAlert2).
--}}
@extends('layouts.app')

@section('title', 'Reservasi Saya')

@section('content')
<div class="panel-pandan p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <div class="small fw-semibold mb-1" style="color: #FDEFD0; letter-spacing: 0.08em; text-transform: uppercase;">Akun Pelanggan</div>
        <h1 class="h2 fw-semibold text-white mb-1">Halo, {{ $user->name }}</h1>
        <p class="small mb-0" style="color: #D2E5DA;">Pantau status pesanan meja Anda, unduh tiket PDF, atau buat reservasi baru.</p>
    </div>
    <a href="{{ route('reservasi.create') }}" class="btn btn-gold px-4 py-2">
        <i class="bi bi-calendar-plus me-1"></i> Pesan Meja Baru
    </a>
</div>

{{-- Statistik pribadi --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-block stat-teal">
            <div class="stat-label mb-1">Total Pesanan</div>
            <div class="stat-num" style="color: var(--teal);">{{ $totalSaya }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-gold">
            <div class="stat-label mb-1">Menunggu</div>
            <div class="stat-num" style="color: var(--warn-ink);">{{ $menungguSaya }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-green">
            <div class="stat-label mb-1">Dikonfirmasi</div>
            <div class="stat-num" style="color: var(--ok-ink);">{{ $dikonfirmasiSaya }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-block stat-spice">
            <div class="stat-label mb-1">Dibatalkan</div>
            <div class="stat-num" style="color: var(--err-ink);">{{ $dibatalkanSaya }}</div>
        </div>
    </div>
</div>

{{-- Riwayat reservasi --}}
<div class="panel overflow-hidden mb-5">
    <div class="panel-header d-flex justify-content-between align-items-center">
        <h2 class="h5 fw-semibold mb-0">Riwayat Reservasi Saya</h2>
        <span class="tag tag-neutral">{{ $totalSaya }} pesanan</span>
    </div>

    <div class="table-responsive">
        <table class="table table-clean mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Meja</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Tamu</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasiSaya as $r)
                    <tr>
                        <td class="ps-4">
                            <span class="font-monospace small fw-semibold" style="color: var(--brand);">{{ $r->kode_reservasi }}</span>
                        </td>
                        <td>
                            <span class="tag tag-neutral fw-semibold">{{ $r->meja->nomor_meja }}</span>
                        </td>
                        <td class="tabular-nums">{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('d M Y') }}</td>
                        <td class="tabular-nums">{{ \Carbon\Carbon::parse($r->jam)->format('H:i') }} WIB</td>
                        <td>{{ $r->jumlah_tamu }} orang</td>
                        <td>
                            @if($r->status === 'dikonfirmasi')
                                <span class="tag tag-ok"><span class="tag-dot"></span>Dikonfirmasi</span>
                            @elseif($r->status === 'dibatalkan')
                                <span class="tag tag-err"><span class="tag-dot"></span>Dibatalkan</span>
                            @else
                                <span class="tag tag-warn"><span class="tag-dot"></span>Menunggu</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('reservasi.sukses', $r->id) }}" class="btn btn-sm btn-line" title="Lihat Tiket">
                                    Tiket
                                </a>
                                <a href="{{ route('reservasi.pdf', $r->id) }}" class="btn btn-sm btn-outline-brand" title="Unduh PDF">
                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                </a>
                                @if($r->status === 'menunggu')
                                    <form action="{{ route('user.reservasi.batal', $r->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm="Reservasi {{ $r->kode_reservasi }} akan diubah menjadi dibatalkan."
                                          data-confirm-title="Batalkan reservasi?"
                                          data-confirm-btn="Ya, Batalkan">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm" style="background: var(--err-bg); border: 1px solid var(--err-line); color: var(--err-ink); font-weight: 600; border-radius: 6px;">
                                            Batal
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted-warm">
                            Anda belum memiliki reservasi. Klik <strong>Pesan Meja Baru</strong> untuk membuat pesanan pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pilihan meja tersedia --}}
<div>
    <h2 class="h5 fw-semibold mb-3">Meja Tersedia Saat Ini</h2>
    @if($mejaTersedia->isEmpty())
        <div class="panel p-4 text-center small text-muted-warm">
            Saat ini belum ada meja berstatus tersedia.
        </div>
    @else
        <div class="row g-3">
            @foreach($mejaTersedia as $m)
                <div class="col-sm-6 col-lg-3">
                    <div class="meja-card p-3 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="font-serif fw-semibold fs-5">{{ $m->nomor_meja }}</span>
                            <span class="tag tag-ok"><span class="tag-dot"></span>Tersedia</span>
                        </div>
                        <div class="small text-muted-warm mb-3">Maks. {{ $m->kapasitas }} orang</div>
                        <a href="{{ route('reservasi.create', ['meja_id' => $m->id]) }}" class="btn btn-sm btn-outline-brand w-100 mt-auto">
                            Pesan Meja Ini
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
