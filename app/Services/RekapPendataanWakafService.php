<?php

namespace App\Services;

use App\Models\LandWaqf;
use App\Models\LaporanBpn;
use App\Models\Location;
use App\Models\PengajuanBpn;
use App\Models\WkPengajuan;
use App\Support\PengajuanBpnSpec;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Menghitung laporan rekapitulasi 3 kategori pendataan tanah wakaf:
 * 1. Tanah wakaf sudah bersertipikat wakaf NU (Master SIWAKNU &/atau Form Pendataan Publik)
 * 2. Tanah wakaf sedang diajukan ke BPN / belum terbit sertipikat (lwp_laporan_bpn)
 * 3. Tanah wakaf akan diajukan ke BPN / persiapan berkas (lwp_pengajuan_bpn)
 */
class RekapPendataanWakafService
{
    public function buildRekap(Request $request): array
    {
        $provinsiId = trim((string) $request->query('provinsi_id', ''));
        $kabupatenId = trim((string) $request->query('kabupaten_id', ''));
        $sumberSertifikat = trim((string) $request->query('sumber_sertifikat', 'gabungan'));
        if (!in_array($sumberSertifikat, ['gabungan', 'siwaknu', 'publik'], true)) {
            $sumberSertifikat = 'gabungan';
        }

        // Determine grouping level: Provinsi when no provinsi filter, Kabupaten/Kota when provinsi selected
        $groupByKab = $provinsiId !== '';

        // ── 1A. Master SIWAKNU (vw_wakaf_detail bersertifikat) ───────────
        $siwaknuByRegion = [];
        $siwaknuTotals = ['count' => 0, 'luas' => 0.0];

        try {
            $siwaknuConn = app()->environment('testing') ? config('database.default') : 'mysql_no_prefix';
            $siwaknuSchema = Schema::connection($siwaknuConn);
            if ($siwaknuSchema->hasTable('vw_wakaf_detail') || $siwaknuSchema->hasView('vw_wakaf_detail')) {
                $len = $groupByKab ? 5 : 2;
                $q = DB::connection($siwaknuConn)
                    ->table('vw_wakaf_detail')
                    ->where('ISDEL', 0)
                    ->whereNotNull('NO_SERT')
                    ->where('NO_SERT', '!=', '')
                    ->where('NO_SERT', '!=', '-');

                if ($provinsiId !== '') {
                    $q->where('KODE_LOKASI', 'like', $provinsiId . '%');
                }
                if ($kabupatenId !== '') {
                    $q->where('KODE_LOKASI', 'like', $kabupatenId . '%');
                }

                $rows = $q->selectRaw("SUBSTR(COALESCE(KODE_LOKASI, ''), 1, {$len}) as region_code, COUNT(*) as jml, COALESCE(SUM(LUAS), 0) as total_luas")
                    ->groupBy(DB::raw("SUBSTR(COALESCE(KODE_LOKASI, ''), 1, {$len})"))
                    ->get();

                foreach ($rows as $r) {
                    $code = trim((string) $r->region_code);
                    $key = strlen($code) === $len ? $code : '__UNMAPPED__';
                    if (!isset($siwaknuByRegion[$key])) {
                        $siwaknuByRegion[$key] = ['count' => 0, 'luas' => 0.0];
                    }
                    $siwaknuByRegion[$key]['count'] += (int) $r->jml;
                    $siwaknuByRegion[$key]['luas'] += (float) $r->total_luas;
                    $siwaknuTotals['count'] += (int) $r->jml;
                    $siwaknuTotals['luas'] += (float) $r->total_luas;
                }
            }
        } catch (\Throwable $e) {
            // Gracefully handle testing or unavailable legacy view
        }

        // ── 1B. Form Pendaftaran Aset Publik (wk_pengajuan sudah bersertifikat) ──
        $publikSertByRegion = [];
        $publikSertTotals = ['count' => 0, 'luas' => 0.0];

        if (Schema::hasTable('wk_pengajuan')) {
            $regionCol = $groupByKab ? 'kabupaten_id' : 'provinsi_id';
            $qPub = WkPengajuan::query()->where('sudah_sertifikat', true);
            if ($provinsiId !== '') {
                $qPub->where('provinsi_id', $provinsiId);
            }
            if ($kabupatenId !== '') {
                $qPub->where('kabupaten_id', $kabupatenId);
            }

            $rowsPub = $qPub->selectRaw("COALESCE({$regionCol}, '') as region_code, COUNT(*) as jml, COALESCE(SUM(luas), 0) as total_luas")
                ->groupBy($regionCol)
                ->get();

            foreach ($rowsPub as $r) {
                $code = trim((string) $r->region_code) ?: '__UNMAPPED__';
                if (!isset($publikSertByRegion[$code])) {
                    $publikSertByRegion[$code] = ['count' => 0, 'luas' => 0.0];
                }
                $publikSertByRegion[$code]['count'] += (int) $r->jml;
                $publikSertByRegion[$code]['luas'] += (float) $r->total_luas;
                $publikSertTotals['count'] += (int) $r->jml;
                $publikSertTotals['luas'] += (float) $r->total_luas;
            }
        }

        // ── 2. Sedang Diajukan ke BPN (lwp_laporan_bpn) ──────────────────
        $sedangByRegion = [];
        $sedangTotals = ['count' => 0, 'luas' => 0.0];

        if (Schema::hasTable('lwp_laporan_bpn')) {
            $regionCol = $groupByKab ? 'kabupaten_id' : 'provinsi_id';
            $qSedang = LaporanBpn::query();
            if ($provinsiId !== '') {
                $qSedang->where('provinsi_id', $provinsiId);
            }
            if ($kabupatenId !== '') {
                $qSedang->where('kabupaten_id', $kabupatenId);
            }

            $rowsSedang = $qSedang->selectRaw("COALESCE({$regionCol}, '') as region_code, COUNT(*) as jml, COALESCE(SUM(luas), 0) as total_luas")
                ->groupBy($regionCol)
                ->get();

            foreach ($rowsSedang as $r) {
                $code = trim((string) $r->region_code) ?: '__UNMAPPED__';
                if (!isset($sedangByRegion[$code])) {
                    $sedangByRegion[$code] = ['count' => 0, 'luas' => 0.0];
                }
                $sedangByRegion[$code]['count'] += (int) $r->jml;
                $sedangByRegion[$code]['luas'] += (float) $r->total_luas;
                $sedangTotals['count'] += (int) $r->jml;
                $sedangTotals['luas'] += (float) $r->total_luas;
            }
        }

        // ── 3. Akan Diajukan ke BPN (lwp_pengajuan_bpn) ──────────────────
        $akanByRegion = [];
        $akanTotals = ['count' => 0, 'luas' => 0.0];
        $akanByJenis = [];

        foreach (PengajuanBpnSpec::jenisTanah() as $jKey => $jSpec) {
            $akanByJenis[$jKey] = [
                'key' => $jKey,
                'label' => $jSpec['short_label'],
                'count' => 0,
                'luas' => 0.0,
            ];
        }

        if (Schema::hasTable('lwp_pengajuan_bpn')) {
            $regionCol = $groupByKab ? 'kabupaten_id' : 'provinsi_id';
            $qAkan = PengajuanBpn::query();
            if ($provinsiId !== '') {
                $qAkan->where('provinsi_id', $provinsiId);
            }
            if ($kabupatenId !== '') {
                $qAkan->where('kabupaten_id', $kabupatenId);
            }

            $rowsAkan = (clone $qAkan)
                ->selectRaw("COALESCE({$regionCol}, '') as region_code, COUNT(*) as jml, COALESCE(SUM(luas), 0) as total_luas")
                ->groupBy($regionCol)
                ->get();

            foreach ($rowsAkan as $r) {
                $code = trim((string) $r->region_code) ?: '__UNMAPPED__';
                if (!isset($akanByRegion[$code])) {
                    $akanByRegion[$code] = ['count' => 0, 'luas' => 0.0];
                }
                $akanByRegion[$code]['count'] += (int) $r->jml;
                $akanByRegion[$code]['luas'] += (float) $r->total_luas;
                $akanTotals['count'] += (int) $r->jml;
                $akanTotals['luas'] += (float) $r->total_luas;
            }

            $rowsJenis = (clone $qAkan)
                ->selectRaw('jenis_tanah, COUNT(*) as jml, COALESCE(SUM(luas), 0) as total_luas')
                ->groupBy('jenis_tanah')
                ->get();

            foreach ($rowsJenis as $rj) {
                $jk = (string) $rj->jenis_tanah;
                if (isset($akanByJenis[$jk])) {
                    $akanByJenis[$jk]['count'] = (int) $rj->jml;
                    $akanByJenis[$jk]['luas'] = (float) $rj->total_luas;
                }
            }
        }

        // ── Combine Regional Table ───────────────────────────────────────
        $allCodes = array_unique(array_merge(
            $sumberSertifikat !== 'publik' ? array_keys($siwaknuByRegion) : [],
            $sumberSertifikat !== 'siwaknu' ? array_keys($publikSertByRegion) : [],
            array_keys($sedangByRegion),
            array_keys($akanByRegion)
        ));

        $validLookupCodes = array_values(array_filter($allCodes, fn ($c) => $c !== '__UNMAPPED__' && $c !== ''));
        $locationNames = !empty($validLookupCodes)
            ? Location::whereIn('kode_lokasi', $validLookupCodes)->pluck('nama_lokasi', 'kode_lokasi')->toArray()
            : [];

        $regionalRows = [];
        foreach ($allCodes as $code) {
            $sertSiwaknu = $siwaknuByRegion[$code] ?? ['count' => 0, 'luas' => 0.0];
            $sertPublik = $publikSertByRegion[$code] ?? ['count' => 0, 'luas' => 0.0];

            $sertCount = match ($sumberSertifikat) {
                'siwaknu' => $sertSiwaknu['count'],
                'publik' => $sertPublik['count'],
                default => $sertSiwaknu['count'] + $sertPublik['count'],
            };
            $sertLuas = match ($sumberSertifikat) {
                'siwaknu' => $sertSiwaknu['luas'],
                'publik' => $sertPublik['luas'],
                default => $sertSiwaknu['luas'] + $sertPublik['luas'],
            };

            $sedang = $sedangByRegion[$code] ?? ['count' => 0, 'luas' => 0.0];
            $akan = $akanByRegion[$code] ?? ['count' => 0, 'luas' => 0.0];

            $totalCount = $sertCount + $sedang['count'] + $akan['count'];
            $totalLuas = $sertLuas + $sedang['luas'] + $akan['luas'];

            if ($totalCount === 0) {
                continue;
            }

            $regionalRows[] = [
                'kode' => $code === '__UNMAPPED__' ? '-' : $code,
                'nama' => $code === '__UNMAPPED__'
                    ? 'Belum Terpetakan Wilayah'
                    : ($locationNames[$code] ?? ('Wilayah ' . $code)),
                'sert_count' => $sertCount,
                'sert_luas' => $sertLuas,
                'sedang_count' => $sedang['count'],
                'sedang_luas' => $sedang['luas'],
                'akan_count' => $akan['count'],
                'akan_luas' => $akan['luas'],
                'total_count' => $totalCount,
                'total_luas' => $totalLuas,
            ];
        }

        usort($regionalRows, fn ($a, $b) => $b['total_count'] <=> $a['total_count']);

        $activeSertCount = match ($sumberSertifikat) {
            'siwaknu' => $siwaknuTotals['count'],
            'publik' => $publikSertTotals['count'],
            default => $siwaknuTotals['count'] + $publikSertTotals['count'],
        };
        $activeSertLuas = match ($sumberSertifikat) {
            'siwaknu' => $siwaknuTotals['luas'],
            'publik' => $publikSertTotals['luas'],
            default => $siwaknuTotals['luas'] + $publikSertTotals['luas'],
        };

        $summary = [
            'sert_count' => $activeSertCount,
            'sert_luas' => $activeSertLuas,
            'sert_siwaknu_count' => $siwaknuTotals['count'],
            'sert_siwaknu_luas' => $siwaknuTotals['luas'],
            'sert_publik_count' => $publikSertTotals['count'],
            'sert_publik_luas' => $publikSertTotals['luas'],
            'sedang_count' => $sedangTotals['count'],
            'sedang_luas' => $sedangTotals['luas'],
            'akan_count' => $akanTotals['count'],
            'akan_luas' => $akanTotals['luas'],
            'grand_count' => $activeSertCount + $sedangTotals['count'] + $akanTotals['count'],
            'grand_luas' => $activeSertLuas + $sedangTotals['luas'] + $akanTotals['luas'],
        ];

        $provinces = Location::provinsi()->orderBy('nama_lokasi')->get();
        $kabupatens = $provinsiId !== ''
            ? Location::kabupaten($provinsiId)->orderBy('nama_lokasi')->get()
            : collect();

        $filterParts = [];
        if ($provinsiId !== '') {
            $pName = $provinces->firstWhere('kode_lokasi', $provinsiId)?->nama_lokasi ?? $provinsiId;
            $filterParts[] = 'Provinsi: ' . $pName;
        }
        if ($kabupatenId !== '') {
            $kName = $kabupatens->firstWhere('kode_lokasi', $kabupatenId)?->nama_lokasi ?? $kabupatenId;
            $filterParts[] = 'Kab/Kota: ' . $kName;
        }
        $sumberLabels = [
            'gabungan' => 'Gabungan (Master SIWAKNU + Form Pendaftaran Publik)',
            'siwaknu' => 'Master Database SIWAKNU',
            'publik' => 'Form Pendaftaran Publik (/pendaftaran-aset-wakaf)',
        ];
        $filterParts[] = 'Sumber Bersertipikat: ' . $sumberLabels[$sumberSertifikat];

        return [
            'summary' => $summary,
            'regionalRows' => $regionalRows,
            'akanByJenis' => array_values($akanByJenis),
            'groupLabel' => $groupByKab ? 'Kabupaten / Kota' : 'Provinsi',
            'provinces' => $provinces,
            'kabupatens' => $kabupatens,
            'provinsiId' => $provinsiId,
            'kabupatenId' => $kabupatenId,
            'sumberSertifikat' => $sumberSertifikat,
            'filterInfo' => implode(' | ', $filterParts),
        ];
    }

    public function export(Request $request)
    {
        $format = strtolower((string) $request->query('format', 'excel'));
        $rekap = $this->buildRekap($request);

        if ($format === 'pdf') {
            $filename = 'Rekap_Pendataan_Tanah_Wakaf_' . date('Ymd_His') . '.pdf';
            $pdf = Pdf::loadView('lwp.rekap-pendataan.pdf', $rekap)
                ->setPaper('a4', 'landscape');
            return $pdf->download($filename);
        }

        return $this->exportExcel($rekap);
    }

    protected function exportExcel(array $rekap)
    {
        $filename = 'Rekap_Pendataan_Tanah_Wakaf_' . date('Ymd_His') . '.xlsx';
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Pendataan Wakaf');
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);

        $sheet->setCellValue('A1', 'LEMBAGA ASET DAN WAKAF NAHDLATUL ULAMA');
        $sheet->mergeCells('A1:K1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new Color('006400'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'LAPORAN REKAPITULASI PENDATAAN TANAH WAKAF (BERSERTIPIKAT NU, SEDANG & AKAN DIAJUKAN KE BPN)');
        $sheet->mergeCells('A2:K2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11)->setColor(new Color('B8860B'));
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A4', 'Tanggal Cetak: ' . date('d F Y H:i') . ' WIB | ' . $rekap['filterInfo']);
        $sheet->mergeCells('A4:K4');
        $sheet->getStyle('A4')->getFont()->setItalic(true)->setSize(9.5)->setColor(new Color('475569'));

        $headerRow = 6;
        $headers = [
            'A' => 'NO',
            'B' => 'KODE',
            'C' => strtoupper($rekap['groupLabel']),
            'D' => 'BERSERTIPIKAT NU (BIDANG)',
            'E' => 'BERSERTIPIKAT NU (M²)',
            'F' => 'SEDANG AJUKAN BPN (BIDANG)',
            'G' => 'SEDANG AJUKAN BPN (M²)',
            'H' => 'AKAN AJUKAN BPN (BIDANG)',
            'I' => 'AKAN AJUKAN BPN (M²)',
            'J' => 'TOTAL BIDANG',
            'K' => 'TOTAL LUAS (M²)',
        ];
        foreach ($headers as $col => $label) {
            $sheet->setCellValue($col . $headerRow, $label);
        }
        $sheet->getStyle("A{$headerRow}:K{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 9.5],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '006400']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        $row = $headerRow + 1;
        $dataStart = $row;
        foreach ($rekap['regionalRows'] as $idx => $r) {
            $sheet->setCellValue('A' . $row, $idx + 1);
            $sheet->setCellValue('B' . $row, $r['kode']);
            $sheet->setCellValue('C' . $row, $r['nama']);
            $sheet->setCellValue('D' . $row, $r['sert_count']);
            $sheet->setCellValue('E' . $row, $r['sert_luas']);
            $sheet->setCellValue('F' . $row, $r['sedang_count']);
            $sheet->setCellValue('G' . $row, $r['sedang_luas']);
            $sheet->setCellValue('H' . $row, $r['akan_count']);
            $sheet->setCellValue('I' . $row, $r['akan_luas']);
            $sheet->setCellValue('J' . $row, $r['total_count']);
            $sheet->setCellValue('K' . $row, $r['total_luas']);

            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$row}:K{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:K{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }
            $row++;
        }

        $totalRow = $row;
        $s = $rekap['summary'];
        $sheet->setCellValue('A' . $totalRow, 'TOTAL KESELURUHAN');
        $sheet->mergeCells("A{$totalRow}:C{$totalRow}");
        $sheet->setCellValue('D' . $totalRow, $s['sert_count']);
        $sheet->setCellValue('E' . $totalRow, $s['sert_luas']);
        $sheet->setCellValue('F' . $totalRow, $s['sedang_count']);
        $sheet->setCellValue('G' . $totalRow, $s['sedang_luas']);
        $sheet->setCellValue('H' . $totalRow, $s['akan_count']);
        $sheet->setCellValue('I' . $totalRow, $s['akan_luas']);
        $sheet->setCellValue('J' . $totalRow, $s['grand_count']);
        $sheet->setCellValue('K' . $totalRow, $s['grand_luas']);

        foreach (['D', 'F', 'H', 'J'] as $c) {
            $sheet->getStyle("{$c}{$dataStart}:{$c}{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');
        }
        foreach (['E', 'G', 'I', 'K'] as $c) {
            $sheet->getStyle("{$c}{$dataStart}:{$c}{$totalRow}")->getNumberFormat()->setFormatCode('#,##0.00');
        }

        $sheet->getStyle("A{$totalRow}:K{$totalRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '006400'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
        ]);
        $sheet->getStyle("A{$headerRow}:K{$totalRow}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        foreach (range('A', 'K') as $col) {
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
}
