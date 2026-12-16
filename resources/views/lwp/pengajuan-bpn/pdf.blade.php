<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pendataan Tanah Wakaf Akan Diajukan ke BPN</title>
    <style>
        @page { margin: 14mm 12mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 8.5pt; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #006400; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 13pt; color: #006400; }
        .header h2 { margin: 3px 0 0 0; font-size: 10pt; color: #b8860b; }
        .meta { font-size: 8pt; color: #475569; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #006400; color: #fff; padding: 6px 5px; font-size: 8pt; border: 1px solid #cbd5e1; text-align: left; }
        td { padding: 5px; border: 1px solid #cbd5e1; vertical-align: top; font-size: 8pt; }
        tr:nth-child(even) td { background: #f8fafc; }
        .tr { text-align: right; }
        .tc { text-align: center; }
        .total-row td { background: #f1f5f9 !important; font-weight: bold; color: #006400; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LEMBAGA ASET DAN WAKAF NAHDLATUL ULAMA</h1>
        <h2>DAFTAR PENDATAAN TANAH WAKAF YANG AKAN DIAJUKAN KE BPN</h2>
    </div>
    <div class="meta">
        Dicetak: {{ date('d F Y H:i') }} WIB | Total Data: {{ number_format($items->count(), 0, ',', '.') }} Bidang | Total Luas: {{ number_format($totalLuas, 2, ',', '.') }} m²
        @if($filterInfo)
            <br>Filter Aktif: {{ $filterInfo }}
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th class="tc" style="width:24px;">No</th>
                <th>Kode</th>
                <th>Jenis Tanah</th>
                <th>Pemohon / Wakif</th>
                <th>Letak &amp; Alamat Tanah</th>
                <th class="tr">Luas (m²)</th>
                <th>Penggunaan</th>
                <th class="tc">Dokumen</th>
                <th class="tc">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $item)
                <tr>
                    <td class="tc">{{ $idx + 1 }}</td>
                    <td>{{ $item->kode_pengajuan }}</td>
                    <td>{{ $item->jenis_tanah_short_label }}</td>
                    <td><strong>{{ $item->nama_pemohon }}</strong> ({{ $item->no_hp }})<br>Wakif: {{ $item->nama_wakif }}</td>
                    <td>{{ $item->letak_tanah }}<br>{{ $item->alamat }}</td>
                    <td class="tr">{{ number_format((float) $item->luas, 2, ',', '.') }}</td>
                    <td>{{ $item->penggunaan }}</td>
                    <td class="tc">{{ $item->uploaded_required_docs_count }}/{{ $item->required_docs_count }} ({{ $item->completeness_percent }}%)</td>
                    <td class="tc">{{ $item->status_label }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="tc">Belum ada data pengajuan tanah wakaf ke BPN.</td>
                </tr>
            @endforelse
            @if($items->count() > 0)
                <tr class="total-row">
                    <td colspan="5" class="tr">TOTAL LUAS KESELURUHAN</td>
                    <td class="tr">{{ number_format($totalLuas, 2, ',', '.') }} m²</td>
                    <td colspan="3">{{ number_format($items->count(), 0, ',', '.') }} Bidang</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
