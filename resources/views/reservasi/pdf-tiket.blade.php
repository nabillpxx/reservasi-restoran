<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket Reservasi {{ $reservasi->kode_reservasi }}</title>
    <style>
        @page {
            margin: 28px 32px;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #1F1B18;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        .ticket {
            border: 1.5px solid #1B5E3F;
            padding: 0;
        }

        .header {
            background-color: #1B5E3F;
            border-bottom: 4px solid #D9941E;
            color: #FFFFFF;
            padding: 20px 24px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .eyebrow {
            font-size: 9px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #D9E4DD;
            margin-bottom: 4px;
        }

        .brand {
            font-family: Times-Roman, Georgia, serif;
            font-size: 22px;
            font-weight: bold;
            margin: 0 0 3px 0;
        }

        .address {
            font-size: 10px;
            color: #D9E4DD;
        }

        .code-box {
            text-align: right;
            background-color: #144930;
            padding: 10px 14px;
            border: 1px solid #D9941E;
        }

        .code-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #FDEFD0;
        }

        .code-value {
            font-family: Courier, monospace;
            font-size: 14px;
            font-weight: bold;
            color: #FFFFFF;
            margin-top: 2px;
        }

        .body {
            padding: 22px 24px;
        }

        .meta-bar {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            border-bottom: 1px solid #DFD8CC;
            padding-bottom: 10px;
        }

        .meta-bar td {
            padding-bottom: 10px;
            vertical-align: middle;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border: 1px solid #DFD8CC;
        }

        .status-dikonfirmasi {
            background-color: #E6F0EB;
            color: #1E4D37;
            border-color: #B9D1C4;
        }

        .status-menunggu {
            background-color: #F8EFE0;
            color: #805315;
            border-color: #E4CFA9;
        }

        .status-dibatalkan {
            background-color: #F6E6E6;
            color: #842929;
            border-color: #DFBCBC;
        }

        .highlight-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border: 1px solid #E4D7C5;
            background-color: #FAF4E8;
        }

        .highlight-table td {
            width: 25%;
            padding: 12px 10px;
            text-align: center;
            border-right: 1px solid #E4D7C5;
            vertical-align: top;
        }

        .highlight-table td:last-child {
            border-right: none;
        }

        .hl-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #665E55;
            margin-bottom: 4px;
        }

        .hl-value {
            font-size: 14px;
            font-weight: bold;
            color: #1F1B18;
        }

        .hl-value-accent {
            font-size: 18px;
            color: #1E3F32;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .detail-table th {
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #665E55;
            font-weight: bold;
            padding: 6px 0;
            width: 30%;
            border-bottom: 1px solid #EFEAE0;
            vertical-align: top;
        }

        .detail-table td {
            padding: 6px 0;
            border-bottom: 1px solid #EFEAE0;
            color: #1F1B18;
            vertical-align: top;
        }

        .section-title {
            font-family: Times-Roman, Georgia, serif;
            font-size: 13px;
            font-weight: bold;
            color: #1E3F32;
            margin: 0 0 8px 0;
        }

        .note-box {
            margin-top: 14px;
            padding: 10px 14px;
            background-color: #FDF1D3;
            border-left: 3px solid #C4512D;
            font-size: 10.5px;
            color: #4A3820;
        }

        .footer {
            border-top: 1px dashed #C9BFAE;
            padding: 12px 24px;
            font-size: 9.5px;
            color: #665E55;
            background-color: #FAF8F4;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <table class="header-table">
                <tr>
                    <td style="width: 65%; vertical-align: middle;">
                        <div class="eyebrow">Bukti Reservasi Meja</div>
                        <div class="brand">Restoran Rasa Nusantara</div>
                        <div class="address">Jl. Melati Raya No. 45, Jakarta Selatan &bull; (021) 555-0198</div>
                    </td>
                    <td style="width: 35%; vertical-align: middle;">
                        <div class="code-box">
                            <div class="code-label">Kode Reservasi</div>
                            <div class="code-value">{{ $reservasi->kode_reservasi }}</div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="body">
            <table class="meta-bar">
                <tr>
                    <td style="font-size: 10.5px; color: #665E55;">
                        Tanggal cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
                    </td>
                    <td style="text-align: right;">
                        @php
                            $statusClass = 'status-menunggu';
                            $statusLabel = 'Menunggu Konfirmasi';
                            if ($reservasi->status === 'dikonfirmasi') {
                                $statusClass = 'status-dikonfirmasi';
                                $statusLabel = 'Dikonfirmasi';
                            } elseif ($reservasi->status === 'dibatalkan') {
                                $statusClass = 'status-dibatalkan';
                                $statusLabel = 'Dibatalkan';
                            }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                    </td>
                </tr>
            </table>

            <table class="highlight-table">
                <tr>
                    <td>
                        <div class="hl-label">Nomor Meja</div>
                        <div class="hl-value hl-value-accent">{{ $reservasi->meja->nomor_meja }}</div>
                    </td>
                    <td>
                        <div class="hl-label">Tanggal</div>
                        <div class="hl-value">{{ \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d M Y') }}</div>
                    </td>
                    <td>
                        <div class="hl-label">Jam Kedatangan</div>
                        <div class="hl-value">{{ \Carbon\Carbon::parse($reservasi->jam)->format('H:i') }} WIB</div>
                    </td>
                    <td>
                        <div class="hl-label">Jumlah Tamu</div>
                        <div class="hl-value">{{ $reservasi->jumlah_tamu }} orang</div>
                    </td>
                </tr>
            </table>

            <div class="section-title">Informasi Pemesan</div>
            <table class="detail-table">
                <tr>
                    <th>Nama Lengkap</th>
                    <td><strong>{{ $reservasi->pelanggan->nama }}</strong></td>
                </tr>
                <tr>
                    <th>Nomor HP / WhatsApp</th>
                    <td>{{ $reservasi->pelanggan->no_hp }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $reservasi->pelanggan->email }}</td>
                </tr>
                <tr>
                    <th>Kapasitas Meja</th>
                    <td>Maksimal {{ $reservasi->meja->kapasitas }} orang</td>
                </tr>
                <tr>
                    <th>Waktu Pemesanan</th>
                    <td>{{ $reservasi->created_at ? $reservasi->created_at->translatedFormat('d F Y, H:i') : '-' }} WIB</td>
                </tr>
                <tr>
                    <th>Catatan Khusus</th>
                    <td>{{ $reservasi->catatan ?: 'Tidak ada catatan tambahan.' }}</td>
                </tr>
            </table>

            <div class="note-box">
                <strong>Petunjuk kedatangan:</strong> Mohon tunjukkan tiket PDF ini atau sebutkan kode reservasi
                <strong>{{ $reservasi->kode_reservasi }}</strong> kepada staf kami minimal 10 menit sebelum waktu kedatangan.
                Meja akan dipertahankan hingga 15 menit setelah jadwal reservasi.
            </div>
        </div>

        <div class="footer">
            <table class="footer-table">
                <tr>
                    <td>reservasi@rasanusantara.id &bull; Buka setiap hari, 10.00 &ndash; 22.00 WIB</td>
                    <td style="text-align: right;">Dokumen sah diterbitkan oleh sistem reservasi</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
