<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Pendataan Tanah Wakaf</title>
    <style>
        @page { margin: 14mm 12mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 8.5pt; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #006400; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 13pt; color: #006400; }
        .header h2 { margin: 3px 0 0 0; font-size: 10pt; color: #b8860b; }
        .meta { font-size: 8pt; color: #475569; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th { background: #006400; color: #fff; padding: 5px; font-size: 7.5pt; border: 1px solid #cbd5e1; text-align: center; }
        td { padding: 5px; border: 1px solid #cbd5e1; font-size: 8pt; }
        tr:nth-child(even) td { background: #f8fafc; }
        .tr { text-align: right; }
        .tc { text-align: center; }
        .total-row td { background: #ecfdf5 !important; font-weight: bold; color: #064e3b; }
        .kpi-table td { background: #f8fafc; padding: 8px; border: 1px solid #cbd5e1; width: 25%; vertical-align: top; }
        .kpi-lbl { font-size: 7pt; text-transform: uppercase; font-weight: bold; color: #475569; }
        .kpi-val { font-size: 13pt; font-weight: bold; color: #0f172a; margin-top: 2px; }
        .kpi-sub { font-size: 7.5pt; color: #006400; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LEMBAGA ASET DAN WAKAF NAHDLATUL ULAMA</h1>
        <h2>LAPORAN REKAPITULASI PENDATAAN TANAH WAKAF (3 KATEGORI SERTIPIKASI)</h2>
    </div>
    <div class="meta">
        Dicetak: {{ date('d F Y H:i') }} WIB | {{ $filterInfo }}
    </div>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-lbl">1. Sudah Bersertipikat Wakaf NU</div>
                <div class="kpi-val">{{ number_format($summary['sert_count'], 0, ',', '.') }} Bidang</div>
                <div class="kpi-sub">{{ number_format($summary['sert_luas'] / 10000, 2, ',', '.') }} Ha ({{ number_format($summary['sert_luas'], 2, ',', '.') }} m²)</div>
            </td>
            <td>
                <div class="kpi-lbl">2. Sedang Diajukan ke BPN</div>
                <div class="kpi-val">{{ number_format($summary['sedang_count'], 0, ',', '.') }} Bidang</div>
                <div class="kpi-sub">{{ number_format($summary['sedang_luas'] / 10000, 2, ',', '.') }} Ha ({{ number_format($summary['sedang_luas'], 2, ',', '.') }} m²)</div>
            </td>
            <td>
                <div class="kpi-lbl">3. Akan Diajukan ke BPN</div>
                <div class="kpi-val">{{ number_format($summary['akan_count'], 0, ',', '.') }} Bidang</div>
                <div class="kpi-sub">{{ number_format($summary['akan_luas'] / 10000, 2, ',', '.') }} Ha ({{ number_format($summary['akan_luas'], 2, ',', '.') }} m²)</div>
            </td>
            <td>
                <div class="kpi-lbl">Total Keseluruhan</div>
                <div class="kpi-val">{{ number_format($summary['grand_count'], 0, ',', '.') }} Bidang</div>
                <div class="kpi-sub">{{ number_format($summary['grand_luas'] / 10000, 2, ',', '.') }} Ha ({{ number_format($summary['grand_luas'], 2, ',', '.') }} m²)</div>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width:24px;">No</th>
                <th rowspan="2" style="width:45px;">Kode</th>
                <th rowspan="2">{{ $groupLabel }}</th>
                <th colspan="2">Sudah Bersertipikat Wakaf NU</th>
                <th colspan="2">Sedang Diajukan ke BPN</th>
                <th colspan="2">Akan Diajukan ke BPN</th>
                <th colspan="2">Total</th>
            </tr>
            <tr>
                <th>Bidang</th>
                <th>Luas (m²)</th>
                <th>Bidang</th>
                <th>Luas (m²)</th>
                <th>Bidang</th>
                <th>Luas (m²)</th>
                <th>Bidang</th>
                <th>Luas (m²)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($regionalRows as $idx => $r)
                <tr>
                    <td class="tc">{{ $idx + 1 }}</td>
                    <td class="tc">{{ $r['kode'] }}</td>
                    <td>{{ $r['nama'] }}</td>
                    <td class="tr">{{ number_format($r['sert_count'], 0, ',', '.') }}</td>
                    <td class="tr">{{ number_format($r['sert_luas'], 2, ',', '.') }}</td>
                    <td class="tr">{{ number_format($r['sedang_count'], 0, ',', '.') }}</td>
                    <td class="tr">{{ number_format($r['sedang_luas'], 2, ',', '.') }}</td>
                    <td class="tr">{{ number_format($r['akan_count'], 0, ',', '.') }}</td>
                    <td class="tr">{{ number_format($r['akan_luas'], 2, ',', '.') }}</td>
                    <td class="tr"><strong>{{ number_format($r['total_count'], 0, ',', '.') }}</strong></td>
                    <td class="tr"><strong>{{ number_format($r['total_luas'], 2, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="tc">Belum ada data rekapitulasi.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="3" class="tr">TOTAL KESELURUHAN</td>
                <td class="tr">{{ number_format($summary['sert_count'], 0, ',', '.') }}</td>
                <td class="tr">{{ number_format($summary['sert_luas'], 2, ',', '.') }}</td>
                <td class="tr">{{ number_format($summary['sedang_count'], 0, ',', '.') }}</td>
                <td class="tr">{{ number_format($summary['sedang_luas'], 2, ',', '.') }}</td>
                <td class="tr">{{ number_format($summary['akan_count'], 0, ',', '.') }}</td>
                <td class="tr">{{ number_format($summary['akan_luas'], 2, ',', '.') }}</td>
                <td class="tr">{{ number_format($summary['grand_count'], 0, ',', '.') }}</td>
                <td class="tr">{{ number_format($summary['grand_luas'], 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
