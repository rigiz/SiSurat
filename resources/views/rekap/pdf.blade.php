<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekap Surat {{ $namaBulan }} {{ $tahun }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            background: #1565C0;
            color: white;
            padding: 16px 20px;
            margin-bottom: 16px;
            border-radius: 6px;
        }

        .header h1 {
            font-size: 15px;
            font-weight: bold;
        }

        .header p {
            font-size: 10px;
            opacity: .85;
            margin-top: 3px;
        }

        .stats {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }

        .stat-box {
            flex: 1;
            border: 1px solid #BBDEFB;
            border-radius: 6px;
            padding: 10px 12px;
            border-top: 3px solid #2196F3;
            text-align: center;
        }

        .stat-box.green {
            border-top-color: #4CAF50;
        }

        .stat-box .val {
            font-size: 20px;
            font-weight: bold;
            color: #0D47A1;
        }

        .stat-box .lbl {
            font-size: 9px;
            color: #90CAF9;
            margin-top: 2px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0D47A1;
            border-bottom: 1.5px solid #2196F3;
            padding-bottom: 5px;
            margin-bottom: 8px;
            margin-top: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        th {
            background: #E3F2FD;
            color: #1565C0;
            font-size: 9px;
            text-transform: uppercase;
            padding: 5px 8px;
            text-align: left;
            border: 0.5px solid #BBDEFB;
        }

        td {
            padding: 5px 8px;
            font-size: 10px;
            border: 0.5px solid #E3F2FD;
            color: #333;
        }

        tr:nth-child(even) td {
            background: #F5FAFE;
        }

        .pill {
            display: inline-block;
            padding: 1px 7px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
        }

        .pill-blue {
            background: #E3F2FD;
            color: #1565C0;
        }

        .pill-green {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .pill-amber {
            background: #FFF8E1;
            color: #E65100;
        }

        .pill-gray {
            background: #F5F5F5;
            color: #616161;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #90CAF9;
            border-top: 0.5px solid #BBDEFB;
            padding-top: 8px;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <div class="header">
        <h1>Rekap Laporan Surat — {{ $namaBulan }} {{ $tahun }}</h1>
        <p>PT Citra Wahana Nusantara &nbsp;|&nbsp;
            Dicetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} &nbsp;|&nbsp;
            Oleh: {{ auth()->user()->name }}</p>
    </div>

    {{-- Statistik --}}
    <table style="margin-bottom:16px;">
        <tr>
            <td style="border:none;width:50%;padding:0 6px 0 0;">
                <div style="border:1px solid #BBDEFB;border-top:3px solid #2196F3;
                    border-radius:6px;padding:10px 14px;text-align:center;">
                    <div style="font-size:22px;font-weight:bold;color:#1565C0;">{{ $totalMasuk }}</div>
                    <div style="font-size:9px;color:#90CAF9;margin-top:2px;">Total Surat Masuk</div>
                </div>
            </td>
            <td style="border:none;width:50%;padding:0 0 0 6px;">
                <div style="border:1px solid #BBDEFB;border-top:3px solid #4CAF50;
                    border-radius:6px;padding:10px 14px;text-align:center;">
                    <div style="font-size:22px;font-weight:bold;color:#2E7D32;">{{ $totalKeluar }}</div>
                    <div style="font-size:9px;color:#90CAF9;margin-top:2px;">Total Surat Keluar</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- Tabel Surat Masuk --}}
    <div class="section-title">
        &#9660; Daftar Surat Masuk
    </div>
    <table>
        <thead>
            <tr>
                <th style="width:5%;">No</th>
                <th style="width:18%;">No. Surat</th>
                <th style="width:15%;">Tgl Terima</th>
                <th style="width:22%;">Pengirim</th>
                <th style="width:28%;">Perihal</th>
                <th style="width:12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suratMasuk as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $s->nomor_surat }}</strong></td>
                <td>{{ $s->tanggal_terima->format('d/m/Y') }}</td>
                <td>{{ $s->pengirim }}</td>
                <td>{{ $s->perihal }}</td>
                <td>
                    @if($s->status == 'baru')
                    <span class="pill pill-blue">Baru</span>
                    @elseif($s->status == 'diproses')
                    <span class="pill pill-amber">Diproses</span>
                    @else
                    <span class="pill pill-green">Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:#90CAF9;padding:12px;">
                    Tidak ada data
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tabel Surat Keluar --}}
    <div class="section-title">
        &#9660; Daftar Surat Keluar
    </div>
    <table>
        <thead>
            <tr>
                <th style="width:5%;">No</th>
                <th style="width:18%;">No. Surat</th>
                <th style="width:15%;">Tgl Surat</th>
                <th style="width:22%;">Tujuan</th>
                <th style="width:28%;">Perihal</th>
                <th style="width:12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suratKeluar as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $s->nomor_surat }}</strong></td>
                <td>{{ $s->tanggal_surat->format('d/m/Y') }}</td>
                <td>{{ $s->tujuan }}</td>
                <td>{{ $s->perihal }}</td>
                <td>
                    @if($s->status == 'draft')
                    <span class="pill pill-gray">Draft</span>
                    @elseif($s->status == 'terkirim')
                    <span class="pill pill-blue">Terkirim</span>
                    @else
                    <span class="pill pill-green">Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:#90CAF9;padding:12px;">
                    Tidak ada data
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Sistem Pengelolaan Surat — PT Citra Wahana Nusantara &nbsp;|&nbsp;
        {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>

</body>

</html>