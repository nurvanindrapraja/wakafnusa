<?php

namespace App\Services;

use App\Models\Location;
use App\Models\PengajuanBpn;
use App\Support\PengajuanBpnSpec;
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

class PengajuanBpnExportService
{
    /**
     * Query filtered PengajuanBpn rows.
     *
     * @return array{items: Collection, filterInfo: string|null}
     */
    public function queryFiltered(Request $request): array
    {
        $search = trim((string) $request->query('search', ''));
        $jenisTanah = trim((string) $request->query('jenis_tanah', ''));
        $provinsiId = trim((string) $request->query('provinsi_id', ''));
        $status = trim((string) $request->query('status', ''));

        $query = PengajuanBpn::query();
        $filterParts = [];

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pengajuan', 'like', '%' . $search . '%')
                    ->orWhere('nama_pemohon', 'like', '%' . $search . '%')
                    ->orWhere('nama_wakif', 'like', '%' . $search . '%')
                    ->orWhere('nama_nazhir', 'like', '%' . $search . '%')
                    ->orWhere('kelurahan', 'like', '%' . $search . '%')
                    ->orWhere('kecamatan', 'like', '%' . $search . '%')
                    ->orWhere('kabupaten', 'like', '%' . $search . '%')
                    ->orWhere('provinsi', 'like', '%' . $search . '%')
                    ->orWhere('alamat', 'like', '%' . $search . '%')
                    ->orWhere('penggunaan', 'like', '%' . $search . '%');
            });
            $filterParts[] = 'Pencarian: "' . $search . '"';
        }

        if ($jenisTanah !== '') {
            $query->where('jenis_tanah', $jenisTanah);
            $spec = PengajuanBpnSpec::jenisTanah();
            $filterParts[] = 'Jenis Tanah: ' . ($spec[$jenisTanah]['short_label'] ?? $jenisTanah);
        }

        if ($provinsiId !== '') {
            $query->where('provinsi_id', $provinsiId);
            $prov = Location::where('kode_lokasi', $provinsiId)->first();
            $filterParts[] = 'Provinsi: ' . ($prov ? $prov->nama_lokasi : $provinsiId);
        }

        if ($status !== '') {
            $query->where('status', $status);
            $statuses = PengajuanBpnSpec::statuses();
            $filterParts[] = 'Status: ' . ($statuses[$status]['label'] ?? $status);
        }

        $items = $query->orderByDesc('created_at')->orderByDesc('id')->get();

        return [
            'items' => $items,
            'filterInfo' => empty($filterParts) ? null : implode(' | ', $filterParts),
        ];
    }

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
        $filename = 'Pendataan_Tanah_Wakaf_Akan_Diajukan_BPN_' . date('Ymd_His') . '.xlsx';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pengajuan BPN');
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);

        $sheet->setCellValue('A1', 'LEMBAGA ASET DAN WAKAF NAHDLATUL ULAMA');
        $sheet->mergeCells('A1:N1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new Color('006400'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'DAFTAR PENDATAAN TANAH WAKAF YANG AKAN DIAJUKAN KE BPN');
        $sheet->mergeCells('A2:N2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11)->setColor(new Color('B8860B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $row = 4;
        $sheet->setCellValue('A' . $row, 'Tanggal Unduh: ' . date('d F Y H:i') . ' WIB' . ($filterInfo ? ' | Filter: ' . $filterInfo : ''));
        $sheet->mergeCells("A{$row}:N{$row}");
        $sheet->getStyle('A' . $row)->getFont()->setItalic(true)->setSize(9.5)->setColor(new Color('475569'));

        $headerRow = 6;
        $headers = [
            'A' => 'NO',
            'B' => 'KODE',
            'C' => 'JENIS TANAH',
            'D' => 'NAMA PEMOHON',
            'E' => 'NO. HP',
            'F' => 'NAMA WAKIF',
            'G' => 'NAMA NAZHIR',
            'H' => 'LETAK TANAH',
            'I' => 'ALAMAT',
            'J' => 'LUAS (M²)',
            'K' => 'PENGGUNAAN',
            'L' => 'DOKUMEN',
            'M' => 'STATUS',
            'N' => 'WAKTU ENTRI',
        ];
        foreach ($headers as $col => $label) {
            $sheet->setCellValue($col . $headerRow, $label);
        }
        $sheet->getStyle("A{$headerRow}:N{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 9.5],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '006400']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(24);

        $row = $headerRow + 1;
        $dataStart = $row;
        foreach ($items as $idx => $item) {
            $sheet->setCellValue('A' . $row, $idx + 1);
            $sheet->setCellValueExplicit('B' . $row, (string) $item->kode_pengajuan, DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $row, $item->jenis_tanah_short_label);
            $sheet->setCellValue('D' . $row, $item->nama_pemohon);
            $sheet->setCellValueExplicit('E' . $row, (string) $item->no_hp, DataType::TYPE_STRING);
            $sheet->setCellValue('F' . $row, $item->nama_wakif);
            $sheet->setCellValue('G' . $row, $item->nama_nazhir ?: '-');
            $sheet->setCellValue('H' . $row, $item->letak_tanah);
            $sheet->setCellValue('I' . $row, $item->alamat);
            $sheet->setCellValue('J' . $row, (float) $item->luas);
            $sheet->setCellValue('K' . $row, $item->penggunaan);
            $sheet->setCellValue('L' . $row, $item->uploaded_required_docs_count . '/' . $item->required_docs_count . ' (' . $item->completeness_percent . '%)');
            $sheet->setCellValue('M' . $row, $item->status_label);
            $sheet->setCellValue('N' . $row, $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-');

            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('L' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('M' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:N{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }
            $row++;
        }

        $dataEnd = $row - 1;
        $totalRow = $row;
        if ($dataEnd >= $dataStart) {
            $sheet->getStyle("J{$dataStart}:J{$dataEnd}")->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->setCellValue('A' . $totalRow, 'TOTAL LUAS (M²):');
            $sheet->mergeCells("A{$totalRow}:I{$totalRow}");
            $sheet->setCellValue('J' . $totalRow, "=SUM(J{$dataStart}:J{$dataEnd})");
            $sheet->getStyle('J' . $totalRow)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->setCellValue('K' . $totalRow, $items->count() . ' Bidang');
            $sheet->mergeCells("K{$totalRow}:N{$totalRow}");
        } else {
            $sheet->setCellValue('A' . $totalRow, 'Belum ada data pengajuan yang sesuai filter.');
            $sheet->mergeCells("A{$totalRow}:N{$totalRow}");
        }

        $sheet->getStyle("A{$totalRow}:N{$totalRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '006400'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
        ]);
        $sheet->getStyle("A{$headerRow}:N{$totalRow}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        foreach (range('A', 'N') as $col) {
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
        $filename = 'Pendataan_Tanah_Wakaf_Akan_Diajukan_BPN_' . date('Ymd_His') . '.pdf';
        $totalLuas = (float) $items->sum('luas');

        $pdf = Pdf::loadView('lwp.pengajuan-bpn.pdf', compact('items', 'filterInfo', 'totalLuas'))
            ->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}
