<?php

namespace App\Services;

use App\Models\LaporanBpn;
use App\Models\Location;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanBpnExportService
{
    /**
     * Query filtered BPN pending certificate reports.
     *
     * @return array{items: Collection, filterInfo: string|null}
     */
    public function queryFiltered(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));
        $kabupatenId = trim((string) $request->query('kabupaten_id', ''));
        $penggunaan = trim((string) $request->query('penggunaan', ''));

        $query = LaporanBpn::query();
        $filterParts = [];

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('no_berkas', 'like', '%' . $search . '%')
                    ->orWhere('nama_pemohon', 'like', '%' . $search . '%')
                    ->orWhere('kelurahan', 'like', '%' . $search . '%')
                    ->orWhere('kecamatan', 'like', '%' . $search . '%')
                    ->orWhere('kabupaten', 'like', '%' . $search . '%')
                    ->orWhere('provinsi', 'like', '%' . $search . '%')
                    ->orWhere('penggunaan', 'like', '%' . $search . '%');
            });
            $filterParts[] = 'Pencarian: "' . $search . '"';
        }

        if ($kabupatenId !== '') {
            $query->where('kabupaten_id', $kabupatenId);
            $kab = Location::where('kode_lokasi', $kabupatenId)->first();
            $filterParts[] = 'Kab/Kota: ' . ($kab ? $kab->nama_lokasi : $kabupatenId);
        }

        if ($penggunaan !== '') {
            $query->where('penggunaan', $penggunaan);
            $filterParts[] = 'Penggunaan: ' . $penggunaan;
        }

        $items = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return [
            'items' => $items,
            'filterInfo' => empty($filterParts) ? null : implode(' | ', $filterParts),
        ];
    }

    /**
     * Export filtered reports as Excel (.xlsx) or PDF (.pdf).
     */
    public function export(Request $request)
    {
        $format = strtolower((string) $request->query('format', 'excel'));
        ['items' => $items, 'filterInfo' => $filterInfo] = $this->queryFiltered($request);

        if ($format === 'pdf') {
            return $this->exportPdf($items, $filterInfo);
        }

        return $this->exportExcel($items, $filterInfo);
    }

    protected function exportExcel(Collection $items, ?string $filterInfo = null)
    {
        $filename = 'Laporan_Berkas_BPN_Belum_Terproses_' . date('Ymd_His') . '.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Berkas BPN');

        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);

        // Title Kop
        $sheet->setCellValue('A1', 'LEMBAGA WAKAF DAN PERTANAHAN NAHDLATUL ULAMA');
        $sheet->mergeCells('A1:L1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new Color('006400'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'LAPORAN BERKAS WAKAF MASUK BPN BELUM TERPROSES SERTIPIKAT');
        $sheet->mergeCells('A2:L2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11)->setColor(new Color('B8860B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', 'Diunduh dari Sistem Informasi Wakaf Nahdlatul Ulama (SIWAKNU)');
        $sheet->mergeCells('A3:L3');
        $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(9.5)->setColor(new Color('475569'));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Metadata
        $currentRow = 5;
        $sheet->setCellValue('A' . $currentRow, 'TANGGAL UNDUH');
        $sheet->mergeCells("A{$currentRow}:B{$currentRow}");
        $sheet->setCellValue('C' . $currentRow, ': ' . date('d F Y H:i') . ' WIB');
        $sheet->mergeCells("C{$currentRow}:L{$currentRow}");
        $sheet->getStyle('A' . $currentRow)->getFont()->setBold(true);
        $currentRow++;

        $sheet->setCellValue('A' . $currentRow, 'TOTAL DATA');
        $sheet->mergeCells("A{$currentRow}:B{$currentRow}");
        $sheet->setCellValue('C' . $currentRow, ': ' . number_format($items->count(), 0, ',', '.') . ' Berkas');
        $sheet->mergeCells("C{$currentRow}:L{$currentRow}");
        $sheet->getStyle('A' . $currentRow)->getFont()->setBold(true);

        if ($filterInfo) {
            $currentRow++;
            $sheet->setCellValue('A' . $currentRow, 'FILTER AKTIF');
            $sheet->mergeCells("A{$currentRow}:B{$currentRow}");
            $sheet->setCellValue('C' . $currentRow, ': ' . $filterInfo);
            $sheet->mergeCells("C{$currentRow}:L{$currentRow}");
            $sheet->getStyle('A' . $currentRow)->getFont()->setBold(true);
        }

        $currentRow += 2;
        $headerRow = $currentRow;

        $headers = [
            'A' => 'NO',
            'B' => 'NO. BERKAS',
            'C' => 'TGL TERIMA KANTAH',
            'D' => 'NAMA PEMOHON',
            'E' => 'DESA / KELURAHAN',
            'F' => 'KECAMATAN',
            'G' => 'KABUPATEN / KOTA',
            'H' => 'PROVINSI',
            'I' => 'LUAS (M²)',
            'J' => 'PENGGUNAAN',
            'K' => 'BUKTI PENDAFTARAN',
            'L' => 'WAKTU LAPOR',
        ];

        foreach ($headers as $col => $label) {
            $sheet->setCellValue($col . $headerRow, $label);
        }

        $sheet->getStyle("A{$headerRow}:L{$headerRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 10,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '006400'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(26);

        $currentRow++;
        $dataStartRow = $currentRow;

        foreach ($items as $index => $item) {
            $sheet->setCellValue('A' . $currentRow, $index + 1);
            $sheet->setCellValueExplicit('B' . $currentRow, (string) ($item->no_berkas ?: 'Belum Ada'), DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $currentRow, $item->tgl_terima_kantah ? $item->tgl_terima_kantah->format('d/m/Y') : '-');
            $sheet->setCellValue('D' . $currentRow, $item->nama_pemohon);
            $sheet->setCellValue('E' . $currentRow, $item->kelurahan);
            $sheet->setCellValue('F' . $currentRow, $item->kecamatan);
            $sheet->setCellValue('G' . $currentRow, $item->kabupaten);
            $sheet->setCellValue('H' . $currentRow, $item->provinsi);
            $sheet->setCellValue('I' . $currentRow, (float) $item->luas);
            $sheet->setCellValue('J' . $currentRow, $item->penggunaan);
            $sheet->setCellValue('K' . $currentRow, $item->has_bukti ? ($item->file_bukti_original_name ?: 'Ada') : '-');
            $sheet->setCellValue('L' . $currentRow, $item->created_at ? $item->created_at->format('d/m/Y H:i') . ' WIB' : '-');

            $sheet->getStyle('A' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('I' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('L' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            if ($index % 2 === 1) {
                $sheet->getStyle("A{$currentRow}:L{$currentRow}")
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('F8FAFC');
            }

            $currentRow++;
        }

        $dataEndRow = $currentRow - 1;
        $totalRow = $currentRow;

        if ($dataEndRow >= $dataStartRow) {
            $sheet->getStyle("I{$dataStartRow}:I{$dataEndRow}")->getNumberFormat()->setFormatCode('#,##0.00');

            $sheet->setCellValue('A' . $totalRow, 'TOTAL LUAS (M²):');
            $sheet->mergeCells("A{$totalRow}:H{$totalRow}");
            $sheet->setCellValue('I' . $totalRow, "=SUM(I{$dataStartRow}:I{$dataEndRow})");
            $sheet->setCellValue('J' . $totalRow, '-');
            $sheet->setCellValue('K' . $totalRow, '-');
            $sheet->setCellValue('L' . $totalRow, '-');
        } else {
            $sheet->setCellValue('A' . $totalRow, 'Belum ada data laporan berkas BPN yang sesuai dengan kriteria filter.');
            $sheet->mergeCells("A{$totalRow}:L{$totalRow}");
            $sheet->getStyle('A' . $totalRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $totalRow)->getFont()->setItalic(true);
        }

        $sheet->getStyle("A{$totalRow}:L{$totalRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '006400'],
                'size' => 10,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F1F5F9'],
            ],
        ]);
        if ($dataEndRow >= $dataStartRow) {
            $sheet->getStyle("A{$totalRow}:H{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("I{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("I{$totalRow}")->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle("J{$totalRow}:L{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }
        $sheet->getRowDimension($totalRow)->setRowHeight(22);

        $sheet->getStyle("A{$headerRow}:L{$totalRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    protected function exportPdf(Collection $items, ?string $filterInfo = null)
    {
        $filename = 'Laporan_Berkas_BPN_Belum_Terproses_' . date('Ymd_His') . '.pdf';
        $title = 'LAPORAN BERKAS WAKAF MASUK BPN BELUM TERPROSES SERTIPIKAT';
        $totalLuas = (float) $items->sum('luas');

        $pdf = Pdf::loadView('lwp.laporan-bpn.pdf', compact('items', 'filterInfo', 'title', 'totalLuas'))
            ->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}
