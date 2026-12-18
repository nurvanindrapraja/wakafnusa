<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use ZipArchive;

/**
 * Menghasilkan template dokumen persyaratan pendaftaran tanah wakaf ke BPN
 * dalam format Word (.docx) siap edit maupun PDF (.pdf) siap cetak,
 * mengacu pada Buku Saku Tata Cara Pendaftaran Tanah Wakaf (Permen ATR/BPN No. 2 Tahun 2017).
 */
class PengajuanBpnTemplateService
{
    /**
     * Bangun struktur isi dokumen untuk template key tertentu.
     */
    public function buildTemplate(string $templateKey, array $prefill = []): ?array
    {
        $v = static function (string $key, string $fallback = '........................................................') use ($prefill): string {
            $val = trim((string) ($prefill[$key] ?? ''));
            return $val !== '' ? $val : $fallback;
        };

        $namaPemohon = $v('nama_pemohon');
        $noHp = $v('no_hp', '....................................');
        $namaWakif = $v('nama_wakif');
        $namaNazhir = $v('nama_nazhir', 'Perkumpulan Nahdlatul Ulama');
        $luas = $v('luas', '....................');
        $penggunaan = $v('penggunaan', '....................................');
        $alamat = $v('alamat');
        $kelurahan = $v('kelurahan', '....................................');
        $kecamatan = $v('kecamatan', '....................................');
        $kabupaten = $v('kabupaten', '....................................');
        $provinsi = $v('provinsi', '....................................');
        $jenisTanah = $v('jenis_tanah_label', '........................................................');

        $templates = [
            'surat_permohonan' => [
                'filename' => 'Template_Surat_Permohonan_Pendaftaran_Tanah_Wakaf',
                'title' => 'SURAT PERMOHONAN PENDAFTARAN TANAH WAKAF',
                'recipient_lines' => [
                    'Kepada Yth.',
                    "Kepala Kantor Pertanahan {$kabupaten}",
                    'di Tempat',
                ],
                'salutation' => 'Dengan hormat,',
                'paragraphs_before' => [
                    'Yang bertanda tangan di bawah ini (Nazhir / PPAIW atas nama Nazhir):',
                ],
                'fields' => [
                    ['Nama Pemohon / Nazhir', $namaPemohon],
                    ['Bertindak atas nama Nazhir', $namaNazhir],
                    ['No. HP / WhatsApp', $noHp],
                    ['Alamat Pemohon', '........................................................'],
                    ['NIK / Identitas', '........................................................'],
                ],
                'middle_heading' => 'DATA BIDANG TANAH WAKAF YANG DIMOHONKAN',
                'fields_2' => [
                    ['Jenis / Status Tanah', $jenisTanah],
                    ['Nama Wakif', $namaWakif],
                    ['No. & Tanggal AIW / APAIW', 'No.: ..........................  Tgl.: ..........................'],
                    ['Luas Tanah', "{$luas} m²"],
                    ['Peruntukan / Penggunaan', $penggunaan],
                    ['Letak Tanah (Alamat)', $alamat],
                    ['Desa / Kelurahan', $kelurahan],
                    ['Kecamatan', $kecamatan],
                    ['Kabupaten / Kota', $kabupaten],
                    ['Provinsi', $provinsi],
                ],
                'paragraphs_after' => [
                    'Dengan ini mengajukan permohonan pendaftaran tanah wakaf (dan/atau penegasan sebagai Tanah Wakaf sesuai ketentuan jenis tanah) agar diterbitkan Sertipikat Tanah Wakaf atas nama Nazhir tersebut di atas.',
                ],
                'list_heading' => 'Sebagai bahan pertimbangan, bersama ini kami lampirkan berkas persyaratan sesuai Permen ATR/Kepala BPN Nomor 2 Tahun 2017:',
                'list_items' => [
                    'Akta Ikrar Wakaf (AIW) atau Akta Pengganti Akta Ikrar Wakaf (APAIW);',
                    'Surat Pengesahan Nazhir dari KUA Kecamatan setempat;',
                    'Surat Pernyataan tidak dalam sengketa, perkara, sita, dan tidak dijaminkan;',
                    'Surat Ukur / Peta Bidang Tanah;',
                    'Sertipikat hak yang diwakafkan atau Bukti kepemilikan/perolehan tanah yang sah;',
                    'Surat izin pelepasan / izin pejabat berwenang (apabila dipersyaratkan sesuai jenis tanah).',
                ],
                'closing_paragraphs' => [
                    'Demikian surat permohonan ini kami sampaikan. Atas perhatian dan bantuannya, kami ucapkan terima kasih.',
                ],
                'signatures' => [
                    ['role' => 'Pemohon / Nazhir,', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000', 'show_date' => true],
                ],
            ],

            'permohonan_pengesahan_nazhir' => [
                'filename' => 'Template_Permohonan_Pengesahan_Nazhir_KUA',
                'title' => 'SURAT PERMOHONAN PENGESAHAN NAZHIR WAKAF',
                'recipient_lines' => [
                    'Kepada Yth.',
                    "Kepala Kantor Urusan Agama (KUA) Kecamatan {$kecamatan}",
                    'di Tempat',
                ],
                'salutation' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh,',
                'paragraphs_before' => [
                    'Sehubungan dengan akan dilaksanakannya pendaftaran tanah wakaf pada Kantor Pertanahan, bersama ini kami mengajukan permohonan penerbitan Surat Pengesahan Nazhir dengan data sebagai berikut:',
                ],
                'fields' => [
                    ['Nama Nazhir', $namaNazhir],
                    ['Nama Ketua / Penanggung Jawab', $namaPemohon],
                    ['No. HP / WhatsApp', $noHp],
                    ['SK / Legalitas Nazhir', 'Perkumpulan Nahdlatul Ulama / SK No.: ....................'],
                    ['Alamat Sekretariat Nazhir', '........................................................'],
                ],
                'middle_heading' => 'DATA OBJEK TANAH WAKAF YANG DIKELOLA',
                'fields_2' => [
                    ['Nama Wakif', $namaWakif],
                    ['Luas & Penggunaan', "{$luas} m² — {$penggunaan}"],
                    ['Letak Tanah', "{$alamat}, Ds./Kel. {$kelurahan}, Kec. {$kecamatan}, {$kabupaten}, {$provinsi}"],
                ],
                'paragraphs_after' => [],
                'list_heading' => null,
                'list_items' => [],
                'closing_paragraphs' => [
                    'Demikian permohonan ini kami ajukan untuk dapat diterbitkan Surat Pengesahan Nazhir sebagai salah satu syarat wajib pendaftaran tanah wakaf di Kantor Pertanahan sesuai Permen ATR/Kepala BPN Nomor 2 Tahun 2017.',
                    'Wassalamu’alaikum Warahmatullahi Wabarakatuh.',
                ],
                'signatures' => [
                    ['role' => 'Pemohon / Pengurus Nazhir,', 'name' => $namaPemohon, 'note' => 'Stempel & Tanda Tangan', 'show_date' => true],
                ],
            ],

            'pernyataan_bebas_sengketa' => [
                'filename' => 'Template_Surat_Pernyataan_Bebas_Sengketa_Nazhir',
                'title' => 'SURAT PERNYATAAN TIDAK DALAM SENGKETA, PERKARA, SITA, DAN TIDAK DIJAMINKAN',
                'recipient_lines' => [],
                'salutation' => null,
                'paragraphs_before' => [
                    'Yang bertanda tangan di bawah ini:',
                ],
                'fields' => [
                    ['Nama Lengkap (Nazhir)', $namaPemohon],
                    ['Jabatan / Bertindak untuk', $namaNazhir],
                    ['NIK', '........................................................'],
                    ['Alamat', '........................................................'],
                    ['No. HP / WhatsApp', $noHp],
                ],
                'middle_heading' => 'OBJEK BIDANG TANAH WAKAF',
                'fields_2' => [
                    ['Status / Jenis Tanah', $jenisTanah],
                    ['Nomor Sertipikat / Hak', '........................................................'],
                    ['Nama Wakif', $namaWakif],
                    ['Luas Tanah', "{$luas} m²"],
                    ['Penggunaan', $penggunaan],
                    ['Letak Tanah', "{$alamat}, Ds./Kel. {$kelurahan}, Kec. {$kecamatan}, {$kabupaten}, {$provinsi}"],
                ],
                'paragraphs_after' => [],
                'list_heading' => 'Dengan ini menyatakan dengan sebenarnya dan sanggup diangkat sumpah bahwa bidang tanah wakaf tersebut di atas:',
                'list_items' => [
                    'Tidak sedang dalam sengketa dengan pihak mana pun, baik mengenai batas maupun kepemilikan;',
                    'Tidak sedang menjadi objek perkara di pengadilan atau instansi berwenang lainnya;',
                    'Tidak sedang dalam sita jaminan atau sita eksekusi;',
                    'Tidak sedang dijaminkan / dibebani hak tanggungan atau jaminan utang dalam bentuk apa pun.',
                ],
                'closing_paragraphs' => [
                    'Apabila di kemudian hari pernyataan ini terbukti tidak benar, maka segala akibat hukum yang timbul sepenuhnya menjadi tanggung jawab saya selaku penandatangan pernyataan ini.',
                    'Demikian surat pernyataan ini dibuat dengan sebenarnya untuk melengkapi persyaratan pendaftaran Tanah Wakaf di Kantor Pertanahan.',
                ],
                'signatures' => [
                    ['role' => 'Yang Menyatakan (Nazhir),', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000', 'show_date' => true],
                ],
            ],

            'pernyataan_bebas_sengketa_desa' => [
                'filename' => 'Template_Surat_Pernyataan_Keterangan_Bebas_Sengketa_Adat_TN',
                'title' => 'SURAT PERNYATAAN / KETERANGAN TIDAK DALAM SENGKETA, PERKARA, SITA, DAN TIDAK DIJAMINKAN',
                'recipient_lines' => [],
                'salutation' => null,
                'paragraphs_before' => [
                    'Yang bertanda tangan di bawah ini (Nazhir / Wakif):',
                ],
                'fields' => [
                    ['Nama Lengkap', $namaPemohon],
                    ['Kedudukan', "Nazhir ({$namaNazhir}) / Wakif ({$namaWakif})"],
                    ['NIK', '........................................................'],
                    ['Alamat', '........................................................'],
                    ['No. HP / WhatsApp', $noHp],
                ],
                'middle_heading' => 'DATA BIDANG TANAH WAKAF',
                'fields_2' => [
                    ['Status / Jenis Tanah', $jenisTanah],
                    ['Alas Hak / Bukti Perolehan', 'Letter C / Girik / Petok D / Lainnya: ..........................'],
                    ['Nama Wakif', $namaWakif],
                    ['Luas Tanah', "{$luas} m²"],
                    ['Penggunaan', $penggunaan],
                    ['Letak Tanah', "{$alamat}, Ds./Kel. {$kelurahan}, Kec. {$kecamatan}, {$kabupaten}, {$provinsi}"],
                ],
                'paragraphs_after' => [],
                'list_heading' => 'Dengan ini menyatakan dengan sebenarnya bahwa bidang tanah wakaf tersebut di atas:',
                'list_items' => [
                    'Tidak sedang dalam sengketa batas maupun kepemilikan dengan pihak mana pun;',
                    'Tidak sedang menjadi objek perkara di pengadilan atau instansi lainnya;',
                    'Tidak sedang dalam sita jaminan atau sita eksekusi;',
                    'Tidak sedang dijaminkan kepada pihak mana pun.',
                ],
                'closing_paragraphs' => [
                    'Surat pernyataan ini turut diketahui dan dibenarkan oleh Kepala Desa / Lurah / Tokoh Masyarakat setempat sebagaimana tanda tangan di bawah ini untuk keperluan permohonan Keputusan Penegasan dan penerbitan Sertipikat Tanah Wakaf di Kantor Pertanahan.',
                ],
                'signatures' => [
                    ['role' => "Mengetahui,\nKepala Desa / Lurah {$kelurahan}", 'name' => '....................................', 'note' => 'Stempel & Tanda Tangan', 'show_date' => false],
                    ['role' => 'Yang Menyatakan (Nazhir / Wakif),', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000', 'show_date' => true],
                ],
            ],

            'permohonan_pengukuran_kadasteral' => [
                'filename' => 'Template_Formulir_Permohonan_Pengukuran_Peta_Bidang_Tanah',
                'title' => 'FORMULIR PERMOHONAN PENGUKURAN KADASTERAL (PETA BIDANG TANAH)',
                'recipient_lines' => [
                    'Kepada Yth.',
                    "Kepala Kantor Pertanahan {$kabupaten}",
                    'di Tempat',
                ],
                'salutation' => 'Dengan hormat,',
                'paragraphs_before' => [
                    'Yang bertanda tangan di bawah ini mengajukan permohonan Pengukuran Kadasteral untuk penerbitan Peta Bidang Tanah / Surat Ukur dalam rangka pendaftaran Tanah Wakaf:',
                ],
                'fields' => [
                    ['Nama Pemohon / Kuasa', $namaPemohon],
                    ['Bertindak atas nama Nazhir', $namaNazhir],
                    ['NIK / No. KTP', '........................................................'],
                    ['No. HP / WhatsApp', $noHp],
                    ['Alamat Pemohon', '........................................................'],
                ],
                'middle_heading' => 'DATA BIDANG TANAH & BATAS BIDANG',
                'fields_2' => [
                    ['Letak Bidang Tanah', $alamat],
                    ['Desa / Kelurahan / Kec.', "{$kelurahan} / Kec. {$kecamatan}"],
                    ['Kabupaten / Kota / Prov.', "{$kabupaten} / {$provinsi}"],
                    ['Perkiraan Luas & Penggunaan', "{$luas} m² — {$penggunaan}"],
                    ['Batas Utara (Pemilik & TTD)', 'Nama: ..................................  (TTD: ...............)'],
                    ['Batas Selatan (Pemilik & TTD)', 'Nama: ..................................  (TTD: ...............)'],
                    ['Batas Timur (Pemilik & TTD)', 'Nama: ..................................  (TTD: ...............)'],
                    ['Batas Barat (Pemilik & TTD)', 'Nama: ..................................  (TTD: ...............)'],
                ],
                'paragraphs_after' => [
                    'Pernyataan Pemasangan Tanda Batas: Dengan ini saya menyatakan bahwa tanda batas bidang tanah (patok) telah dipasang secara permanen dan disetujui oleh pemilik tanah yang berbatasan. Saya atau kuasa saya bersedia hadir di lokasi pada saat petugas ukur Kantor Pertanahan melaksanakan pengukuran lapangan.',
                ],
                'list_heading' => 'Bersama ini kami lampirkan berkas pengukuran:',
                'list_items' => [
                    'Fotokopi KTP & KK Pemohon (dan Kuasa beserta Surat Kuasa bila dikuasakan);',
                    'Fotokopi Akta Pendirian & Pengesahan Badan Hukum (bagi Nazhir Badan Hukum);',
                    'Alas hak / bukti kepemilikan dan dokumen wakaf (AIW/APAIW);',
                    'Fotokopi SPPT PBB tahun berjalan (apabila ada).',
                ],
                'closing_paragraphs' => [],
                'signatures' => [
                    ['role' => 'Pemohon / Nazhir,', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000', 'show_date' => true],
                ],
            ],

            'pernyataan_penguasaan_fisik' => [
                'filename' => 'Template_Surat_Pernyataan_Penguasaan_Fisik_dan_Riwayat_Tanah',
                'title' => 'SURAT PERNYATAAN PENGUASAAN FISIK BIDANG TANAH & RIWAYAT TANAH',
                'recipient_lines' => [],
                'salutation' => null,
                'paragraphs_before' => [
                    'Yang bertanda tangan di bawah ini:',
                ],
                'fields' => [
                    ['Nama Lengkap', $namaPemohon],
                    ['Bertindak selaku', "Nazhir ({$namaNazhir}) / Wakif ({$namaWakif})"],
                    ['NIK', '........................................................'],
                    ['Alamat', '........................................................'],
                    ['No. HP / WhatsApp', $noHp],
                ],
                'middle_heading' => 'DATA BIDANG TANAH & RIWAYAT PEROLEHAN',
                'fields_2' => [
                    ['Letak Bidang Tanah', "{$alamat}, Ds./Kel. {$kelurahan}, Kec. {$kecamatan}, {$kabupaten}, {$provinsi}"],
                    ['Luas & Penggunaan Saat Ini', "{$luas} m² — {$penggunaan}"],
                    ['No. C Desa / Persil / NOP PBB', '........................................................'],
                    ['Asal Perolehan Tanah', 'Warisan / Jual Beli / Hibah / Wakaf sejak tahun: ....................'],
                    ['Nama Wakif / Pemilik Semula', $namaWakif],
                    ['Batas Utara / Selatan', 'Utara: ......................  |  Selatan: ......................'],
                    ['Batas Timur / Barat', 'Timur: ......................  |  Barat: ......................'],
                ],
                'paragraphs_after' => [
                    'Dengan ini menyatakan dengan sebenarnya bahwa bidang tanah tersebut di atas benar dikuasai secara fisik dengan itikad baik, terus-menerus, tidak pernah dipersengketakan, dan telah diserahkan sebagai harta benda wakaf untuk dikelola oleh Nazhir sesuai peruntukannya.',
                ],
                'list_heading' => null,
                'list_items' => [],
                'closing_paragraphs' => [
                    'Pernyataan ini disaksikan oleh dua orang saksi yang mengetahui riwayat penguasaan tanah tersebut dan diketahui oleh Kepala Desa / Lurah setempat.',
                ],
                'signatures' => [
                    ['role' => "Saksi-Saksi:\n1. ............................\n2. ............................", 'name' => 'TTD Saksi I & II', 'note' => '', 'show_date' => false],
                    ['role' => "Mengetahui,\nKepala Desa / Lurah {$kelurahan}", 'name' => '....................................', 'note' => 'Stempel Desa/Kelurahan', 'show_date' => false],
                    ['role' => 'Yang Menyatakan,', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000', 'show_date' => true],
                ],
            ],

            'izin_pelepasan_hpl_hm' => [
                'filename' => 'Template_Surat_Izin_Pelepasan_Pemegang_HPL_atau_Hak_Milik',
                'title' => 'SURAT IZIN TERTULIS / PELEPASAN HAK DARI PEMEGANG HPL ATAU HAK MILIK',
                'recipient_lines' => [],
                'salutation' => null,
                'paragraphs_before' => [
                    'Yang bertanda tangan di bawah ini selaku Pemegang Hak Pengelolaan (HPL) / Pemegang Hak Milik (HM):',
                ],
                'fields' => [
                    ['Nama Pemegang HPL / HM', '........................................................'],
                    ['Jabatan / Instansi / NIK', '........................................................'],
                    ['Alamat', '........................................................'],
                    ['Nomor Sertipikat HPL / HM Induk', '........................................................'],
                ],
                'middle_heading' => 'BIDANG TANAH HGB / HP YANG DIBERIKAN IZIN PELEPASAN UNTUK WAKAF',
                'fields_2' => [
                    ['Nomor Sertipikat HGB / HP', '........................................................'],
                    ['Nama Pemegang HGB / HP (Wakif)', $namaWakif],
                    ['Nama Nazhir Penerima Wakaf', $namaNazhir],
                    ['Luas Bidang Tanah', "{$luas} m²"],
                    ['Peruntukan Wakaf', $penggunaan],
                    ['Letak Tanah', "{$alamat}, Ds./Kel. {$kelurahan}, Kec. {$kecamatan}, {$kabupaten}, {$provinsi}"],
                ],
                'paragraphs_after' => [
                    'Dengan ini memberikan IZIN TERTULIS DAN PELEPASAN HAK atas bagian/bidang tanah tersebut di atas untuk diwakafkan untuk selama-lamanya dan didaftarkan menjadi Sertipikat Tanah Wakaf atas nama Nazhir sesuai ketentuan Peraturan Menteri ATR/Kepala BPN Nomor 2 Tahun 2017.',
                ],
                'list_heading' => null,
                'list_items' => [],
                'closing_paragraphs' => [
                    'Demikian surat izin pelepasan ini dibuat untuk digunakan sebagai syarat sah pembuatan Akta Ikrar Wakaf (AIW) dan pendaftaran Tanah Wakaf pada Kantor Pertanahan.',
                ],
                'signatures' => [
                    ['role' => 'Pemegang HPL / Hak Milik,', 'name' => '....................................', 'note' => 'Materai Rp10.000 & Stempel', 'show_date' => true],
                ],
            ],

            'permohonan_izin_pengalihan' => [
                'filename' => 'Template_Surat_Permohonan_Izin_Pengalihan_Pejabat_Berwenang',
                'title' => 'SURAT PERMOHONAN IZIN PENGALIHAN HAK UNTUK WAKAF',
                'recipient_lines' => [
                    'Kepada Yth.',
                    "Pejabat Berwenang / Kepala Kantor Pertanahan {$kabupaten}",
                    'di Tempat',
                ],
                'salutation' => 'Dengan hormat,',
                'paragraphs_before' => [
                    'Yang bertanda tangan di bawah ini:',
                ],
                'fields' => [
                    ['Nama Pemegang Hak (Wakif)', $namaWakif],
                    ['Nama Pemohon / Kuasa / Nazhir', $namaPemohon . ' (' . $namaNazhir . ')'],
                    ['No. HP / WhatsApp', $noHp],
                    ['Nomor Sertipikat HGU / HGB / HP', '........................................................'],
                    ['Catatan Izin pada Sertipikat', '........................................................'],
                ],
                'middle_heading' => 'DATA OBJEK TANAH YANG AKAN DIWAKAFKAN',
                'fields_2' => [
                    ['Luas Tanah', "{$luas} m²"],
                    ['Peruntukan Wakaf', $penggunaan],
                    ['Letak Tanah', "{$alamat}, Ds./Kel. {$kelurahan}, Kec. {$kecamatan}, {$kabupaten}, {$provinsi}"],
                ],
                'paragraphs_after' => [
                    'Sehubungan dengan rencana perwakafan bidang tanah tersebut untuk kepentingan ibadah dan/atau kesejahteraan umum sesuai syariah, bersama ini kami mohon izin pengalihan hak dari Pejabat Berwenang sesuai ketentuan Pasal 5 Permen ATR/Kepala BPN Nomor 2 Tahun 2017 sebelum penandatanganan Akta Ikrar Wakaf (AIW).',
                ],
                'list_heading' => null,
                'list_items' => [],
                'closing_paragraphs' => [
                    'Demikian permohonan ini kami sampaikan, atas perhatian dan persetujuannya kami ucapkan terima kasih.',
                ],
                'signatures' => [
                    ['role' => 'Pemohon / Wakif / Nazhir,', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000', 'show_date' => true],
                ],
            ],
        ];

        return $templates[$templateKey] ?? null;
    }

    /**
     * Download or stream-preview template in requested format ('docx' or 'pdf').
     */
    public function download(string $templateKey, Request $request)
    {
        $prefill = $request->only([
            'nama_pemohon',
            'no_hp',
            'nama_wakif',
            'nama_nazhir',
            'luas',
            'penggunaan',
            'alamat',
            'kelurahan',
            'kecamatan',
            'kabupaten',
            'provinsi',
            'jenis_tanah_label',
        ]);

        $template = $this->buildTemplate($templateKey, $prefill);
        if (!$template) {
            abort(404, 'Template dokumen tidak ditemukan.');
        }

        $format = strtolower((string) $request->query('format', 'docx'));
        if ($format === 'pdf') {
            $pdf = Pdf::loadView('public.pengajuan-bpn.template_pdf', ['tpl' => $template])
                ->setPaper('a4', 'portrait');

            if ($request->boolean('preview')) {
                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $template['filename'] . '.pdf"',
                    'X-Frame-Options' => 'SAMEORIGIN',
                    'Cache-Control' => 'no-cache, no-store, must-revalidate',
                ]);
            }

            return $pdf->download($template['filename'] . '.pdf');
        }

        $docxBytes = $this->generateDocxBytes($template);
        $filename = $template['filename'] . '.docx';

        return response($docxBytes, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    /**
     * Bangun file OOXML (.docx) valid menggunakan ZipArchive bawaan PHP.
     */
    protected function generateDocxBytes(array $tpl): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'wakaf_tpl_') . '.docx';

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat arsip template DOCX.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('word/_rels/document.xml.rels', $this->documentRelsXml());
        $zip->addFromString('word/styles.xml', $this->stylesXml());
        $zip->addFromString('word/document.xml', $this->documentXml($tpl));
        $zip->close();

        $bytes = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $bytes;
    }

    private function xmlEscape(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function xmlParagraph(string $text, array $opts = []): string
    {
        $align = $opts['align'] ?? 'left';
        $bold = !empty($opts['bold']);
        $italic = !empty($opts['italic']);
        $underline = !empty($opts['underline']);
        $size = (int) ($opts['size'] ?? 21); // 21 = 10.5pt
        $color = $opts['color'] ?? '0F172A';
        $spaceBefore = (int) ($opts['before'] ?? 0);
        $spaceAfter = (int) ($opts['after'] ?? 100);
        $indentLeft = (int) ($opts['indent_left'] ?? 0);
        $hanging = (int) ($opts['hanging'] ?? 0);

        $pPr = '<w:pPr>';
        $pPr .= '<w:jc w:val="' . $align . '"/>';
        $pPr .= '<w:spacing w:before="' . $spaceBefore . '" w:after="' . $spaceAfter . '" w:line="260" w:lineRule="auto"/>';
        if ($indentLeft > 0 || $hanging > 0) {
            $pPr .= '<w:ind w:left="' . $indentLeft . '" w:hanging="' . $hanging . '"/>';
        }
        $pPr .= '</w:pPr>';

        $rPr = '<w:rPr><w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/><w:sz w:val="' . $size . '"/><w:szCs w:val="' . $size . '"/><w:color w:val="' . $color . '"/>';
        if ($bold) {
            $rPr .= '<w:b/>';
        }
        if ($italic) {
            $rPr .= '<w:i/>';
        }
        if ($underline) {
            $rPr .= '<w:u w:val="single"/>';
        }
        $rPr .= '</w:rPr>';

        $lines = preg_split("/\r\n|\n|\r/", $text);
        $runs = '';
        foreach ($lines as $idx => $line) {
            if ($idx > 0) {
                $runs .= '<w:r>' . $rPr . '<w:br/></w:r>';
            }
            $runs .= '<w:r>' . $rPr . '<w:t xml:space="preserve">' . $this->xmlEscape($line) . '</w:t></w:r>';
        }

        return '<w:p>' . $pPr . $runs . '</w:p>';
    }

    private function xmlFieldsTable(array $fields): string
    {
        $rowsXml = '';
        foreach ($fields as [$label, $value]) {
            $rowsXml .= '<w:tr>'
                . '<w:tc><w:tcPr><w:tcW w:w="3200" w:type="dxa"/><w:tcMar><w:top w:w="35" w:type="dxa"/><w:bottom w:w="35" w:type="dxa"/></w:tcMar></w:tcPr>'
                . $this->xmlParagraph($label, ['bold' => true, 'size' => 20, 'after' => 20])
                . '</w:tc>'
                . '<w:tc><w:tcPr><w:tcW w:w="300" w:type="dxa"/><w:tcMar><w:top w:w="35" w:type="dxa"/><w:bottom w:w="35" w:type="dxa"/></w:tcMar></w:tcPr>'
                . $this->xmlParagraph(':', ['bold' => true, 'size' => 20, 'after' => 20, 'align' => 'center'])
                . '</w:tc>'
                . '<w:tc><w:tcPr><w:tcW w:w="5800" w:type="dxa"/><w:tcMar><w:top w:w="35" w:type="dxa"/><w:bottom w:w="35" w:type="dxa"/></w:tcMar></w:tcPr>'
                . $this->xmlParagraph($value, ['size' => 20, 'after' => 20])
                . '</w:tc>'
                . '</w:tr>';
        }

        return '<w:tbl><w:tblPr><w:tblW w:w="9300" w:type="dxa"/><w:tblBorders>'
            . '<w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/><w:insideH w:val="none"/><w:insideV w:val="none"/>'
            . '</w:tblBorders></w:tblPr>' . $rowsXml . '</w:tbl>';
    }

    private function xmlSignatureTable(array $signatures): string
    {
        $count = count($signatures);
        if ($count === 0) {
            return '';
        }

        $cells = '';
        if ($count === 1) {
            // Standard Indonesian official letter: right-aligned single signature
            $cells .= '<w:tc><w:tcPr><w:tcW w:w="4800" w:type="dxa"/></w:tcPr>' . $this->xmlParagraph('', ['after' => 0]) . '</w:tc>';
            $cells .= $this->xmlSignatureCell($signatures[0], 4500);
        } else {
            $colW = (int) floor(9300 / $count);
            foreach ($signatures as $sig) {
                $cells .= $this->xmlSignatureCell($sig, $colW);
            }
        }

        return '<w:tbl><w:tblPr><w:tblW w:w="9300" w:type="dxa"/><w:tblBorders>'
            . '<w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/><w:insideH w:val="none"/><w:insideV w:val="none"/>'
            . '</w:tblBorders></w:tblPr><w:tr><w:trPr><w:cantSplit/></w:trPr>' . $cells . '</w:tr></w:tbl>';
    }

    private function xmlSignatureCell(array $sig, int $width): string
    {
        $showDate = !empty($sig['show_date']);
        $content = $showDate
            ? $this->xmlParagraph('.........................., .................... 20....', ['align' => 'center', 'size' => 19, 'after' => 50])
            : $this->xmlParagraph('', ['align' => 'center', 'size' => 19, 'after' => 50]);

        $content .= $this->xmlParagraph($sig['role'], ['align' => 'center', 'bold' => true, 'size' => 20, 'after' => 120]);

        if (!empty($sig['note'])) {
            $content .= $this->xmlParagraph('[' . $sig['note'] . ']', ['align' => 'center', 'italic' => true, 'size' => 17, 'color' => '64748B', 'before' => 120, 'after' => 220]);
        } else {
            $content .= $this->xmlParagraph('', ['after' => 380]);
        }

        $content .= $this->xmlParagraph('( ' . $sig['name'] . ' )', ['align' => 'center', 'bold' => true, 'underline' => true, 'size' => 20, 'after' => 20]);

        return '<w:tc><w:tcPr><w:tcW w:w="' . $width . '" w:type="dxa"/></w:tcPr>' . $content . '</w:tc>';
    }

    private function documentXml(array $tpl): string
    {
        $body = '';

        // Clean centered document title (no Kop/header)
        $body .= $this->xmlParagraph($tpl['title'], [
            'align' => 'center',
            'bold' => true,
            'underline' => true,
            'size' => 24,
            'color' => '0F172A',
            'after' => 180,
        ]);

        // Recipient block (left-aligned, never justified)
        if (!empty($tpl['recipient_lines'])) {
            $lastIdx = count($tpl['recipient_lines']) - 1;
            foreach ($tpl['recipient_lines'] as $idx => $line) {
                $body .= $this->xmlParagraph($line, [
                    'align' => 'left',
                    'size' => 20,
                    'after' => $idx === $lastIdx ? 140 : 20,
                ]);
            }
        }

        // Salutation (left-aligned)
        if (!empty($tpl['salutation'])) {
            $body .= $this->xmlParagraph($tpl['salutation'], [
                'align' => 'left',
                'size' => 20,
                'after' => 80,
            ]);
        }

        // Intro prose
        foreach ($tpl['paragraphs_before'] as $p) {
            $body .= $this->xmlParagraph($p, ['align' => 'both', 'size' => 20, 'after' => 80]);
        }

        // Fields 1
        if (!empty($tpl['fields'])) {
            $body .= $this->xmlFieldsTable($tpl['fields']);
        }

        // Middle heading
        if (!empty($tpl['middle_heading'])) {
            $body .= $this->xmlParagraph($tpl['middle_heading'], [
                'align' => 'left',
                'bold' => true,
                'size' => 20,
                'color' => '0F172A',
                'before' => 140,
                'after' => 60,
            ]);
        }

        // Fields 2
        if (!empty($tpl['fields_2'])) {
            $body .= $this->xmlFieldsTable($tpl['fields_2']);
        }

        // Paragraphs after tables
        if (!empty($tpl['paragraphs_after'])) {
            foreach ($tpl['paragraphs_after'] as $idx => $p) {
                $body .= $this->xmlParagraph($p, [
                    'align' => 'both',
                    'size' => 20,
                    'before' => $idx === 0 ? 100 : 0,
                    'after' => 80,
                ]);
            }
        }

        // Numbered list block (clean hanging indent, never squashed with \n)
        if (!empty($tpl['list_heading'])) {
            $body .= $this->xmlParagraph($tpl['list_heading'], [
                'align' => 'both',
                'size' => 20,
                'before' => empty($tpl['paragraphs_after']) ? 100 : 20,
                'after' => 60,
            ]);
        }
        if (!empty($tpl['list_items'])) {
            $lastItem = count($tpl['list_items']) - 1;
            foreach ($tpl['list_items'] as $idx => $item) {
                $body .= $this->xmlParagraph(($idx + 1) . '.  ' . $item, [
                    'align' => 'both',
                    'size' => 20,
                    'indent_left' => 360,
                    'hanging' => 260,
                    'after' => $idx === $lastItem ? 100 : 40,
                ]);
            }
        }

        // Closing paragraphs
        if (!empty($tpl['closing_paragraphs'])) {
            foreach ($tpl['closing_paragraphs'] as $p) {
                $body .= $this->xmlParagraph($p, ['align' => 'both', 'size' => 20, 'after' => 80]);
            }
        }

        $body .= $this->xmlParagraph('', ['after' => 80]);

        if (!empty($tpl['signatures'])) {
            $body .= $this->xmlSignatureTable($tpl['signatures']);
        }

        $sectPr = '<w:sectPr>'
            . '<w:pgSz w:w="11906" w:h="16838"/>'
            . '<w:pgMar w:top="907" w:right="1020" w:bottom="907" w:left="1247" w:header="567" w:footer="567" w:gutter="0"/>'
            . '</w:sectPr>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:body>' . $body . $sectPr . '</w:body>'
            . '</w:document>';
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            . '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
            . '</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            . '</Relationships>';
    }

    private function documentRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:docDefaults><w:rPrDefault><w:rPr>'
            . '<w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/>'
            . '<w:sz w:val="20"/><w:szCs w:val="20"/>'
            . '</w:rPr></w:rPrDefault></w:docDefaults>'
            . '</w:styles>';
    }
}
