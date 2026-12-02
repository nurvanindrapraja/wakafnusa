<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Laporan Berkas Masuk BPN Belum Terproses' }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 14mm 14mm 14mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #1e293b;
            line-height: 1.35;
        }
        .header {
            text-align: center;
            margin-bottom: 14px;
            border-bottom: 3px double #006400;
            padding-bottom: 8px;
        }
        .header h1 {
            font-size: 15px;
            color: #006400;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: bold;
        }
        .header h2 {
            font-size: 11px;
            color: #b8860b;
            margin: 3px 0 0;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .header-source {
            font-size: 8.5px;
            color: #475569;
            font-style: italic;
            margin-top: 4px;
        }
        .meta-box {
            margin-bottom: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 6px 10px;
            background-color: #f8fafc;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 2px 4px;
            border: none;
            font-size: 9px;
            vertical-align: top;
        }
        .meta-label {
            width: 115px;
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
        }
        .meta-sep {
            width: 10px;
            text-align: center;
            font-weight: bold;
            color: #475569;
        }
        .meta-val {
            font-weight: bold;
            color: #0f172a;
        }
        table.data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
            margin-top: 6px;
        }
        table.data-table th {
            background-color: #006400;
            color: #ffffff;
            padding: 6px 4px;
            text-align: left;
            text-transform: uppercase;
            font-size: 7.5px;
            letter-spacing: 0.3px;
            border-top: 1px solid #005000;
            border-bottom: 1px solid #005000;
            border-right: 1px solid #005000;
            vertical-align: middle;
        }
        table.data-table th:first-child {
            border-left: 1px solid #005000;
        }
        table.data-table td {
            padding: 4.5px 4px;
            border-bottom: 1px solid #cbd5e1;
            border-right: 1px solid #cbd5e1;
            font-size: 8px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        table.data-table td:first-child {
            border-left: 1px solid #cbd5e1;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        table.data-table tr.total-row td {
            background-color: #f1f5f9;
            font-weight: bold;
            color: #006400;
            border-top: 1.5px solid #006400;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .fw-bold {
            font-weight: bold;
        }
        .text-green {
            color: #006400;
        }
        .footer {
            margin-top: 14px;
            font-size: 8px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lembaga Wakaf dan Pertanahan Nahdlatul Ulama</h1>
        <h2>{{ $title ?? 'Laporan Berkas Wakaf Masuk BPN Belum Terproses Sertipikat' }}</h2>
        <div class="header-source">Diunduh dari Sistem Informasi Wakaf Nahdlatul Ulama (SIWAKNU)</div>
    </div>

    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td class="meta-label">Tanggal Unduh</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ date('d F Y H:i') }} WIB</td>
                <td class="meta-label">Total Berkas</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ number_format($items->count(), 0, ',', '.') }} Berkas ({{ number_format($totalLuas ?? 0, 2, ',', '.') }} m²)</td>
            </tr>
            @if(!empty($filterInfo))
            <tr>
                <td class="meta-label">Filter Aktif</td>
                <td class="meta-sep">:</td>
                <td class="meta-val" colspan="4">{{ $filterInfo }}</td>
            </tr>
            @endif
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 3%;">No</th>
                <th class="text-center" style="width: 10%;">No. Berkas</th>
                <th class="text-center" style="width: 8%;">Tgl Kantah</th>
                <th style="width: 12%;">Nama Pemohon</th>
                <th style="width: 10%;">Desa / Kel.</th>
                <th style="width: 10%;">Kecamatan</th>
                <th style="width: 10%;">Kab / Kota</th>
                <th style="width: 8%;">Provinsi</th>
                <th class="text-right" style="width: 7%;">Luas (m²)</th>
                <th style="width: 8%;">Penggunaan</th>
                <th class="text-center" style="width: 8%;">Bukti</th>
                <th class="text-center" style="width: 6%;">Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center fw-bold text-green">{{ $item->no_berkas ?: 'Belum Ada' }}</td>
                    <td class="text-center">{{ $item->tgl_terima_kantah ? $item->tgl_terima_kantah->format('d/m/Y') : '-' }}</td>
                    <td class="fw-bold">{{ $item->nama_pemohon }}</td>
                    <td>{{ $item->kelurahan }}</td>
                    <td>{{ $item->kecamatan }}</td>
                    <td>{{ $item->kabupaten }}</td>
                    <td>{{ $item->provinsi }}</td>
                    <td class="text-right fw-bold">{{ number_format((float) $item->luas, 2, ',', '.') }}</td>
                    <td>{{ $item->penggunaan }}</td>
                    <td class="text-center">{{ $item->has_bukti ? 'Ada' : '-' }}</td>
                    <td class="text-center">{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center" style="padding: 16px; color: #64748b; font-style: italic;">
                        Belum ada data laporan berkas BPN yang sesuai dengan kriteria filter.
                    </td>
                </tr>
            @endforelse

            @if($items->isNotEmpty())
                <tr class="total-row">
                    <td colspan="8" class="text-right">TOTAL LUAS TANAH (M²)</td>
                    <td class="text-right">{{ number_format($totalLuas ?? 0, 2, ',', '.') }}</td>
                    <td colspan="3" class="text-center">-</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh SIWAKNU • {{ date('d/m/Y H:i') }} WIB
    </div>
</body>
</html>
