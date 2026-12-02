<?php

namespace App\Services;

use App\Models\LwpPengurus;
use App\Models\Pcnu;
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

class LwpPengurusExportService
{
    /**
     * Query filtered LWP Pengurus entries based on request search & pcnu_id.
     *
     * @return array{items: Collection, filterInfo: string|null}
     */
    public function queryFiltered(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));
        $pcnuId = $request->query('pcnu_id');

        $query = LwpPengurus::query();
        $filterParts = [];

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pcnu', 'like', '%' . $search . '%')
                    ->orWhere('kode_pcnu', 'like', '%' . $search . '%')
                    ->orWhere('nama_ketua', 'like', '%' . $search . '%')
                    ->orWhere('nama_sekretaris', 'like', '%' . $search . '%')
                    ->orWhere('hp_ketua', 'like', '%' . $search . '%')
                    ->orWhere('hp_sekretaris', 'like', '%' . $search . '%');
            });
            $filterParts[] = 'Pencarian: "' . $search . '"';
        }

        if (!empty($pcnuId)) {
            $query->where('pcnu_id', $pcnuId);
            $pcnu = Pcnu::where('ID_PCNU', $pcnuId)->first();
            $filterParts[] = 'PCNU: ' . ($pcnu ? 'LWP ' . $pcnu->NAMA_PCNU : '#' . $pcnuId);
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
     * Export LWP Pengurus entries to Excel (.xlsx) or PDF (.pdf).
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
        $filename = 'Daftar_Pengurus_LWP_PCNU_Jatim_' . date('Ymd_His') . '.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pengurus LWP PCNU');

        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);

        // Title Kop
        $sheet->setCellValue('A1', 'LEMBAGA WAKAF DAN PERTANAHAN NAHDLATUL ULAMA');
        $sheet->mergeCells('A1:I1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new Color('006400'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'DAFTAR PENGURUS LWP PCNU SE-JAWA TIMUR');
        $sheet->mergeCells('A2:I2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11)->setColor(new Color('B8860B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', 'Diunduh dari Sistem Informasi Wakaf Nahdlatul Ulama (SIWAKNU)');
        $sheet->mergeCells('A3:I3');
        $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(9.5)->setColor(new Color('475569'));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Metadata
        $currentRow = 5;
        $sheet->setCellValue('A' . $currentRow, 'TANGGAL UNDUH');
        $sheet->mergeCells("A{$currentRow}:B{$currentRow}");
        $sheet->setCellValue('C' . $currentRow, ': ' . date('d F Y H:i') . ' WIB');
        $sheet->mergeCells("C{$currentRow}:I{$currentRow}");
        $sheet->getStyle('A' . $currentRow)->getFont()->setBold(true);
        $currentRow++;

        $sheet->setCellValue('A' . $currentRow, 'TOTAL DATA');
        $sheet->mergeCells("A{$currentRow}:B{$currentRow}");
        $sheet->setCellValue('C' . $currentRow, ': ' . number_format($items->count(), 0, ',', '.') . ' Entrian Pengurus LWP');
        $sheet->mergeCells("C{$currentRow}:I{$currentRow}");
        $sheet->getStyle('A' . $currentRow)->getFont()->setBold(true);

        if ($filterInfo) {
            $currentRow++;
            $sheet->setCellValue('A' . $currentRow, 'FILTER AKTIF');
            $sheet->mergeCells("A{$currentRow}:B{$currentRow}");
            $sheet->setCellValue('C' . $currentRow, ': ' . $filterInfo);
            $sheet->mergeCells("C{$currentRow}:I{$currentRow}");
            $sheet->getStyle('A' . $currentRow)->getFont()->setBold(true);
        }

        $currentRow += 2;
        $headerRow = $currentRow;

        $headers = [
            'A' => 'NO',
            'B' => 'KODE PCNU',
            'C' => 'LWP PCNU',
            'D' => 'NAMA KETUA',
            'E' => 'NO. HP KETUA',
            'F' => 'NAMA SEKRETARIS',
            'G' => 'NO. HP SEKRETARIS',
            'H' => 'DOKUMEN SK (PDF)',
            'I' => 'WAKTU ENTRI',
        ];

        foreach ($headers as $col => $label) {
            $sheet->setCellValue($col . $headerRow, $label);
        }

        $sheet->getStyle("A{$headerRow}:I{$headerRow}")->applyFromArray([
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
        if ($items->isEmpty()) {
            $sheet->setCellValue('A' . $currentRow, 'Belum ada data pengurus LWP yang sesuai dengan kriteria filter.');
            $sheet->mergeCells("A{$currentRow}:I{$currentRow}");
            $sheet->getStyle('A' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $currentRow)->getFont()->setItalic(true);
            $lastRow = $currentRow;
        } else {
            foreach ($items as $index => $item) {
                $sheet->setCellValue('A' . $currentRow, $index + 1);
                $sheet->setCellValueExplicit('B' . $currentRow, (string) ($item->kode_pcnu ?: '-'), DataType::TYPE_STRING);
                $sheet->setCellValue('C' . $currentRow, $item->nama_lwp_pcnu);
                $sheet->setCellValue('D' . $currentRow, $item->nama_ketua);
                $sheet->setCellValueExplicit('E' . $currentRow, (string) $item->hp_ketua, DataType::TYPE_STRING);
                $sheet->setCellValue('F' . $currentRow, $item->nama_sekretaris);
                $sheet->setCellValueExplicit('G' . $currentRow, (string) $item->hp_sekretaris, DataType::TYPE_STRING);
                $sheet->setCellValue('H' . $currentRow, $item->file_sk_original_name ?: basename((string) $item->file_sk_path));
                $sheet->setCellValue('I' . $currentRow, $item->created_at ? $item->created_at->format('d/m/Y H:i') . ' WIB' : '-');

                $sheet->getStyle('A' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('E' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('G' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('I' . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                if ($index % 2 === 1) {
                    $sheet->getStyle("A{$currentRow}:I{$currentRow}")
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('F8FAFC');
                }

                $currentRow++;
            }
            $lastRow = $currentRow - 1;
        }

        $sheet->getStyle("A{$headerRow}:I{$lastRow}")->applyFromArray([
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

        foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'I'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getColumnDimension('H')->setWidth(34);
        $sheet->getStyle("H{$headerRow}:H{$lastRow}")->getAlignment()->setWrapText(true);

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
        $filename = 'Daftar_Pengurus_LWP_PCNU_Jatim_' . date('Ymd_His') . '.pdf';
        $title = 'DAFTAR PENGURUS LWP PCNU SE-JAWA TIMUR';

        $pdf = Pdf::loadView('lwp.pengurus-lwp.pdf', compact('items', 'filterInfo', 'title'))
            ->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}
