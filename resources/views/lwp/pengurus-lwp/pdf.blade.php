<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Daftar Pengurus LWP PCNU se-Jawa Timur' }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 14mm 14mm 14mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5px;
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
            width: 120px;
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
            padding: 6px 5px;
            text-align: left;
            text-transform: uppercase;
            font-size: 8px;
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
            padding: 5px;
            border-bottom: 1px solid #cbd5e1;
            border-right: 1px solid #cbd5e1;
            font-size: 8.5px;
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
        .text-center {
            text-align: center;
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
        <h2>{{ $title ?? 'Daftar Pengurus LWP PCNU se-Jawa Timur' }}</h2>
        <div class="header-source">Diunduh dari Sistem Informasi Wakaf Nahdlatul Ulama (SIWAKNU)</div>
    </div>

    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td class="meta-label">Tanggal Unduh</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ date('d F Y H:i') }} WIB</td>
                <td class="meta-label">Total Data</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">{{ number_format($items->count(), 0, ',', '.') }} Entrian Pengurus LWP</td>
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
                <th class="text-center" style="width: 4%;">No</th>
                <th class="text-center" style="width: 7%;">Kode</th>
                <th style="width: 17%;">LWP PCNU</th>
                <th style="width: 15%;">Nama Ketua</th>
                <th class="text-center" style="width: 11%;">No. HP Ketua</th>
                <th style="width: 15%;">Nama Sekretaris</th>
                <th class="text-center" style="width: 11%;">No. HP Sekretaris</th>
                <th style="width: 12%;">Dokumen SK</th>
                <th class="text-center" style="width: 8%;">Waktu Entri</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $item->kode_pcnu ?: '-' }}</td>
                    <td class="fw-bold text-green">{{ $item->nama_lwp_pcnu }}</td>
                    <td class="fw-bold">{{ $item->nama_ketua }}</td>
                    <td class="text-center">{{ $item->hp_ketua }}</td>
                    <td class="fw-bold">{{ $item->nama_sekretaris }}</td>
                    <td class="text-center">{{ $item->hp_sekretaris }}</td>
                    <td>{{ $item->file_sk_original_name ?: basename((string) $item->file_sk_path) }}</td>
                    <td class="text-center">{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 16px; color: #64748b; font-style: italic;">
                        Belum ada data pengurus LWP yang sesuai dengan kriteria filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh SIWAKNU • {{ date('d/m/Y H:i') }} WIB
    </div>
</body>
</html>
