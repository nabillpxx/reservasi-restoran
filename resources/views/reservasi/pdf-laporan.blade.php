<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Reservasi</title>
    <style>
        @page {
            margin: 24px 28px;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #1F1B18;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }

        .doc-header {
            border-bottom: 3px solid #D9941E;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .doc-header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .brand {
            font-family: Times-Roman, Georgia, serif;
            font-size: 18px;
            font-weight: bold;
            color: #1B5E3F;
            margin: 0 0 2px 0;
        }

        .subtitle {
            font-size: 9.5px;
            color: #665E55;
        }

        .doc-title {
            text-align: right;
            font-size: 13px;
            font-weight: bold;
            color: #1F1B18;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            border: 1px solid #DFD8CC;
            background-color: #F7F4EE;
        }

        .summary-table td {
            width: 25%;
            padding: 9px 12px;
            border-right: 1px solid #DFD8CC;
        }

        .summary-table td:last-child {
            border-right: none;
        }

        .sum-label {
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #665E55;
        }

        .sum-value {
            font-size: 15px;
            font-weight: bold;
            color: #1F1B18;
            margin-top: 2px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data thead th {
            background-color: #1B5E3F;
            color: #FFFFFF;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 7px;
            text-align: left;
            border: 1px solid #1B5E3F;
        }

        table.data tbody td {
            padding: 7px;
            border: 1px solid #DFD8CC;
            vertical-align: top;
            font-size: 9.5px;
        }

        table.data tbody tr:nth-child(even) {
            background-color: #FAF8F4;
        }

        .mono {
            font-family: Courier, monospace;
            font-size: 8.5px;
            color: #1E3F32;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #DFD8CC;
        }

        .badge-dikonfirmasi {
            background-color: #E6F0EB;
            color: #1E4D37;
            border-color: #B9D1C4;
        }

        .badge-menunggu {
            background-color: #F8EFE0;
            color: #805315;
            border-color: #E4CFA9;
        }

        .badge-dibatalkan {
            background-color: #F6E6E6;
            color: #842929;
            border-color: #DFBCBC;
        }

        .empty {
            text-align: center;
            padding: 22px;
            color: #665E55;
        }

        .doc-footer {
            margin-top: 22px;
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            color: #665E55;
        }

        .signature {
            text-align: right;
            width: 200px;
        }

        .sig-space {
            height: 44px;
        }
    </style>
</head>
<body>
    <div class="doc-header">
        <table class="doc-header-table">
            <tr>
                <td style="width: 60%; vertical-align: bottom;">
                    <div class="brand">Restoran Rasa Nusantara</div>
                    <div class="subtitle">Jl. Melati Raya No. 45, Jakarta Selatan &bull; (021) 555-0198 &bull; reservasi@rasanusantara.id</div>
                </td>
                <td style="width: 40%; vertical-align: bottom;">
                    <div class="doc-title">Laporan Data Reservasi</div>
                    <div class="subtitle" style="text-align: right;">
                        Filter: {{ $filterLabel }} &bull; Dicetak {{ \Carbon\Carbon::now()->translatedFormat('d M Y, H:i') }} WIB
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="sum-label">Total Data</div>
                <div class="sum-value">{{ $totalReservasi }}</div>
            </td>
            <td>
                <div class="sum-label">Menunggu</div>
                <div class="sum-value" style="color: #805315;">{{ $menunggu }}</div>
            </td>
            <td>
                <div class="sum-label">Dikonfirmasi</div>
                <div class="sum-value" style="color: #1E4D37;">{{ $dikonfirmasi }}</div>
            </td>
            <td>
                <div class="sum-label">Dibatalkan</div>
                <div class="sum-value" style="color: #842929;">{{ $dibatalkan }}</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">No</th>
                <th style="width: 17%;">Kode</th>
                <th style="width: 20%;">Pelanggan</th>
                <th style="width: 13%;">Kontak</th>
                <th style="width: 8%; text-align: center;">Meja</th>
                <th style="width: 11%;">Tanggal</th>
                <th style="width: 7%; text-align: center;">Jam</th>
                <th style="width: 7%; text-align: center;">Tamu</th>
                <th style="width: 13%; text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservasi as $r)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td><span class="mono">{{ $r->kode_reservasi }}</span></td>
                    <td>
                        <strong>{{ $r->pelanggan->nama }}</strong>
                        @if($r->catatan)
                            <div style="font-size: 8px; color: #665E55; margin-top: 2px;">{{ $r->catatan }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $r->pelanggan->no_hp }}
                        <div style="font-size: 8px; color: #665E55;">{{ $r->pelanggan->email }}</div>
                    </td>
                    <td style="text-align: center;"><strong>{{ $r->meja->nomor_meja }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('d M Y') }}</td>
                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($r->jam)->format('H:i') }}</td>
                    <td style="text-align: center;">{{ $r->jumlah_tamu }} org</td>
                    <td style="text-align: center;">
                        @php
                            $bClass = $r->status === 'dikonfirmasi'
                                ? 'badge-dikonfirmasi'
                                : ($r->status === 'dibatalkan' ? 'badge-dibatalkan' : 'badge-menunggu');
                        @endphp
                        <span class="badge {{ $bClass }}">{{ ucfirst($r->status) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="empty">Tidak ada data reservasi untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="doc-footer">
        <tr>
            <td style="vertical-align: top;">
                Dicetak oleh: {{ Auth::user()->name ?? 'Administrator' }}<br>
                Sistem Reservasi Restoran Rasa Nusantara
            </td>
            <td class="signature">
                Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                <div class="sig-space"></div>
                <strong>__________________________</strong><br>
                Penanggung Jawab Restoran
            </td>
        </tr>
    </table>
</body>
</html>
