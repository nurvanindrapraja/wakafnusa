<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
                'subtitle' => 'Berdasarkan Peraturan Menteri ATR/Kepala BPN Nomor 2 Tahun 2017',
                'paragraphs_before' => [
                    "Kepada Yth.\nKepala Kantor Pertanahan {$kabupaten}\ndi Tempat",
                    'Dengan hormat,',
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
                    ['Nomor & Tanggal AIW / APAIW', 'Nomor: .......................... Tanggal: ..........................'],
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
                    "Sebagai bahan pertimbangan, bersama ini kami lampirkan berkas persyaratan sesuai Permen ATR/Kepala BPN Nomor 2 Tahun 2017:\n1. Akta Ikrar Wakaf (AIW) atau Akta Pengganti Akta Ikrar Wakaf (APAIW);\n2. Surat Pengesahan Nazhir dari KUA Kecamatan setempat;\n3. Surat Pernyataan tidak dalam sengketa, perkara, sita, dan tidak dijaminkan;\n4. Surat Ukur / Peta Bidang Tanah;\n5. Sertipikat hak yang diwakafkan atau Bukti kepemilikan/perolehan tanah yang sah;\n6. Surat izin pelepasan / izin pejabat berwenang (apabila dipersyaratkan sesuai jenis tanah).",
                    'Demikian surat permohonan ini kami sampaikan. Atas perhatian dan bantuannya, kami ucapkan terima kasih.',
                ],
                'signatures' => [
                    ['role' => 'Pemohon / Nazhir', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000'],
                ],
            ],

            'persiapan_aiw_apaiw' => [
                'filename' => 'Template_Formulir_Persiapan_AIW_APAIW',
                'title' => 'FORMULIR PERSIAPAN DATA AKTA IKRAR WAKAF (AIW / APAIW)',
                'subtitle' => 'Lembar Isian Data untuk Pembuatan AIW / APAIW di PPAIW (KUA Kecamatan)',
                'paragraphs_before' => [
                    'Formulir ini digunakan untuk menyiapkan seluruh data Wakif, Nazhir, Saksi, dan objek tanah wakaf sebelum pelaksanaan Ikrar Wakaf atau pembuatan APAIW di hadapan Pejabat Pembuat Akta Ikrar Wakaf (PPAIW / Kepala KUA).',
                    'A. DATA WAKIF (PIHAK YANG MEWAKAFKAN)',
                ],
                'fields' => [
                    ['Nama Lengkap Wakif', $namaWakif],
                    ['NIK / No. KTP', '........................................................'],
                    ['Tempat / Tanggal Lahir', '........................................................'],
                    ['Pekerjaan', '........................................................'],
                    ['Alamat Lengkap', '........................................................'],
                    ['Status Pengajuan Akta', '[  ] AIW (Wakif Hadir)   /   [  ] APAIW (Wakif Meninggal/Tidak Diketahui)'],
                ],
                'middle_heading' => 'B. DATA NAZHIR, SAKSI & OBJEK TANAH WAKAF',
                'fields_2' => [
                    ['Nama Nazhir', $namaNazhir],
                    ['Perwakilan / Pengurus Nazhir', $namaPemohon . ' (HP: ' . $noHp . ')'],
                    ['Jenis / Status Tanah', $jenisTanah],
                    ['Nomor Sertipikat / Alas Hak', '........................................................'],
                    ['Luas Tanah', "{$luas} m²"],
                    ['Batas Utara / Selatan', 'Utara: ......................  |  Selatan: ......................'],
                    ['Batas Timur / Barat', 'Timur: ......................  |  Barat: ......................'],
                    ['Letak Tanah', "{$alamat}, Ds./Kel. {$kelurahan}, Kec. {$kecamatan}, {$kabupaten}, {$provinsi}"],
                    ['Peruntukan Wakaf', $penggunaan],
                    ['Jangka Waktu Wakaf', 'Selama-lamanya / Jangka waktu tertentu: ....................'],
                    ['Saksi 1 (Nama & NIK)', '........................................................'],
                    ['Saksi 2 (Nama & NIK)', '........................................................'],
                    ['Petunjuk / Qarinah (khusus APAIW)', '........................................................'],
                ],
                'paragraphs_after' => [
                    'Catatan Penting (Permen ATR/BPN No. 2 Tahun 2017): Setelah AIW atau APAIW ditandatangani oleh PPAIW, berkas wajib disampaikan oleh PPAIW atas nama Nazhir ke Kantor Pertanahan paling lama 30 (tiga puluh) hari kalender sejak tanggal penandatanganan akta.',
                ],
                'signatures' => [
                    ['role' => 'Wakif / Ahli Waris', 'name' => $namaWakif, 'note' => ''],
                    ['role' => 'Nazhir / Pemohon', 'name' => $namaPemohon, 'note' => ''],
                ],
            ],

            'permohonan_pengesahan_nazhir' => [
                'filename' => 'Template_Permohonan_Pengesahan_Nazhir_KUA',
                'title' => 'SURAT PERMOHONAN PENGESAHAN NAZHIR WAKAF',
                'subtitle' => 'Ditujukan kepada Kepala Kantor Urusan Agama (KUA) Kecamatan Setempat',
                'paragraphs_before' => [
                    "Kepada Yth.\nKepala Kantor Urusan Agama (KUA) Kecamatan {$kecamatan}\ndi Tempat",
                    'Assalamu’alaikum Warahmatullahi Wabarakatuh,',
                    'Sehubungan dengan akan dilaksanakannya pendaftaran tanah wakaf pada Kantor Pertanahan, bersama ini kami mengajukan permohonan penerbitan Surat Pengesahan Nazhir dengan data sebagai berikut:',
                ],
                'fields' => [
                    ['Nama Nazhir (Badan Hukum/Organisasi)', $namaNazhir],
                    ['Nama Ketua / Penanggung Jawab', $namaPemohon],
                    ['No. HP / WhatsApp', $noHp],
                    ['SK / Legalitas Organisasi/Badan Hukum', 'Perkumpulan Nahdlatul Ulama / SK Kepengurusan No: ....................'],
                    ['Alamat Sekretariat Nazhir', '........................................................'],
                ],
                'middle_heading' => 'DATA OBJEK TANAH WAKAF YANG DIKELOLA',
                'fields_2' => [
                    ['Nama Wakif', $namaWakif],
                    ['Luas & Penggunaan', "{$luas} m² — {$penggunaan}"],
                    ['Letak Tanah', "{$alamat}, Ds./Kel. {$kelurahan}, Kec. {$kecamatan}, {$kabupaten}, {$provinsi}"],
                ],
                'paragraphs_after' => [
                    'Demikian permohonan ini kami ajukan untuk dapat diterbitkan Surat Pengesahan Nazhir sebagai salah satu syarat wajib pendaftaran tanah wakaf di Kantor Pertanahan sesuai Permen ATR/Kepala BPN Nomor 2 Tahun 2017.',
                    'Wassalamu’alaikum Warahmatullahi Wabarakatuh.',
                ],
                'signatures' => [
                    ['role' => 'Pemohon / Pengurus Nazhir', 'name' => $namaPemohon, 'note' => 'Stempel & Tanda Tangan'],
                ],
            ],

            'pernyataan_bebas_sengketa' => [
                'filename' => 'Template_Surat_Pernyataan_Bebas_Sengketa_Nazhir',
                'title' => 'SURAT PERNYATAAN TIDAK DALAM SENGKETA, PERKARA, SITA, DAN TIDAK DIJAMINKAN',
                'subtitle' => 'Lampiran Wajib Pendaftaran Tanah Wakaf (Pasal 6, Pasal 8 & Pasal 9 Permen ATR/BPN No. 2 Tahun 2017)',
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
                'paragraphs_after' => [
                    'Dengan ini menyatakan dengan sebenarnya dan sanggup diangkat sumpah bahwa bidang tanah wakaf tersebut di atas:',
                    "1. Tidak sedang dalam sengketa dengan pihak mana pun, baik mengenai batas maupun kepemilikan;\n2. Tidak sedang menjadi objek perkara di pengadilan atau instansi berwenang lainnya;\n3. Tidak sedang dalam sita jaminan atau sita eksekusi;\n4. Tidak sedang dijaminkan / dibebani hak tanggungan atau jaminan utang dalam bentuk apa pun.",
                    'Apabila di kemudian hari pernyataan ini terbukti tidak benar, maka segala akibat hukum yang timbul sepenuhnya menjadi tanggung jawab saya selaku penandatangan pernyataan ini.',
                    'Demikian surat pernyataan ini dibuat dengan sebenarnya untuk melengkapi persyaratan pendaftaran Tanah Wakaf di Kantor Pertanahan.',
                ],
                'signatures' => [
                    ['role' => 'Yang Menyatakan (Nazhir)', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000'],
                ],
            ],

            'pernyataan_bebas_sengketa_desa' => [
                'filename' => 'Template_Surat_Pernyataan_Keterangan_Bebas_Sengketa_Adat_TN',
                'title' => 'SURAT PERNYATAAN / KETERANGAN TIDAK DALAM SENGKETA, PERKARA, SITA, DAN TIDAK DIJAMINKAN',
                'subtitle' => 'Khusus Tanah Milik Adat Belum Terdaftar / Tanah Negara (Pasal 7 & Pasal 11 Permen ATR/BPN No. 2 Tahun 2017)',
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
                'paragraphs_after' => [
                    'Dengan ini menyatakan dengan sebenarnya bahwa bidang tanah wakaf tersebut di atas tidak sedang dalam sengketa dengan pihak mana pun, tidak sedang dalam perkara, tidak dalam sita, dan tidak sedang dijaminkan kepada pihak mana pun.',
                    'Surat pernyataan ini turut diketahui dan dibenarkan oleh Kepala Desa / Lurah / Tokoh Masyarakat setempat sebagaimana tanda tangan di bawah ini untuk keperluan permohonan Keputusan Penegasan dan penerbitan Sertipikat Tanah Wakaf di Kantor Pertanahan.',
                ],
                'signatures' => [
                    ['role' => "Mengetahui,\nKepala Desa / Lurah {$kelurahan}", 'name' => '....................................', 'note' => 'Stempel & Tanda Tangan'],
                    ['role' => 'Yang Menyatakan (Nazhir / Wakif)', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000'],
                ],
            ],

            'permohonan_pengukuran_kadasteral' => [
                'filename' => 'Template_Formulir_Permohonan_Pengukuran_Peta_Bidang_Tanah',
                'title' => 'FORMULIR PERMOHONAN PENGUKURAN KADASTERAL (PETA BIDANG TANAH)',
                'subtitle' => 'Rujukan: Lampiran II Bagian IV.1 & Lampiran III Perka BPN No. 1 Tahun 2010 serta Suplemen Buku Saku Wakaf',
                'paragraphs_before' => [
                    "Kepada Yth.\nKepala Kantor Pertanahan {$kabupaten}\ndi Tempat",
                    'Dengan hormat, yang bertanda tangan di bawah ini mengajukan permohonan Pengukuran Kadasteral untuk penerbitan Peta Bidang Tanah / Surat Ukur dalam rangka pendaftaran Tanah Wakaf:',
                ],
                'fields' => [
                    ['Nama Pemohon / Kuasa', $namaPemohon],
                    ['Bertindak atas nama Nazhir', $namaNazhir],
                    ['NIK / No. KTP', '........................................................'],
                    ['No. HP / WhatsApp', $noHp],
                    ['Alamat Pemohon', '........................................................'],
                ],
                'middle_heading' => 'DATA BIDANG TANAH & PERNYATAAN PEMASANGAN TANDA BATAS',
                'fields_2' => [
                    ['Letak Bidang Tanah', $alamat],
                    ['Desa / Kelurahan', $kelurahan],
                    ['Kecamatan', $kecamatan],
                    ['Kabupaten / Kota', $kabupaten],
                    ['Provinsi', $provinsi],
                    ['Perkiraan Luas Tanah', "{$luas} m²"],
                    ['Penggunaan Tanah', $penggunaan],
                    ['Batas Utara (Pemilik & TTD)', 'Nama: ....................................   (TTD: ...............)'],
                    ['Batas Selatan (Pemilik & TTD)', 'Nama: ....................................   (TTD: ...............)'],
                    ['Batas Timur (Pemilik & TTD)', 'Nama: ....................................   (TTD: ...............)'],
                    ['Batas Barat (Pemilik & TTD)', 'Nama: ....................................   (TTD: ...............)'],
                ],
                'paragraphs_after' => [
                    'PERNYATAAN PEMASANGAN TANDA BATAS: Dengan ini saya menyatakan bahwa tanda batas bidang tanah (patok) telah dipasang secara permanen dan disetujui oleh pemilik tanah yang berbatasan. Saya atau kuasa saya bersedia hadir di lokasi pada saat petugas ukur Kantor Pertanahan melaksanakan pengukuran lapangan.',
                    "Lampiran Berkas Pengukuran:\n1. Fotokopi KTP & KK Pemohon (dan Kuasa beserta Surat Kuasa bila dikuasakan);\n2. Fotokopi Akta Pendirian & Pengesahan Badan Hukum (bagi Nazhir Badan Hukum);\n3. Alas hak / bukti kepemilikan dan dokumen wakaf (AIW/APAIW);\n4. Fotokopi SPPT PBB tahun berjalan (apabila ada).",
                ],
                'signatures' => [
                    ['role' => 'Pemohon / Nazhir', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000'],
                ],
            ],

            'pernyataan_penguasaan_fisik' => [
                'filename' => 'Template_Surat_Pernyataan_Penguasaan_Fisik_dan_Riwayat_Tanah',
                'title' => 'SURAT PERNYATAAN PENGUASAAN FISIK BIDANG TANAH & KETERANGAN RIWAYAT TANAH',
                'subtitle' => 'Kelengkapan Bukti Kepemilikan / Perolehan Tanah untuk Tanah Adat Belum Terdaftar & Tanah Negara',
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
                    ['Luas Tanah', "{$luas} m²"],
                    ['Penggunaan Saat Ini', $penggunaan],
                    ['Nomor C Desa / Persil / Kohir / NOP PBB', '........................................................'],
                    ['Asal Perolehan Tanah', 'Warisan / Jual Beli / Hibah / Wakaf sejak tahun: ....................'],
                    ['Nama Wakif / Pemilik Sebelumnya', $namaWakif],
                    ['Batas Utara / Selatan', 'Utara: ......................  |  Selatan: ......................'],
                    ['Batas Timur / Barat', 'Timur: ......................  |  Barat: ......................'],
                ],
                'paragraphs_after' => [
                    'Dengan ini menyatakan dengan sebenarnya bahwa bidang tanah tersebut di atas benar dikuasai secara fisik dengan itikad baik, terus-menerus, tidak pernah dipersengketakan, dan telah diserahkan sebagai harta benda wakaf untuk dikelola oleh Nazhir sesuai peruntukannya.',
                    'Pernyataan ini disaksikan oleh dua orang saksi yang mengetahui riwayat penguasaan tanah tersebut dan diketahui oleh Kepala Desa / Lurah setempat.',
                ],
                'signatures' => [
                    ['role' => 'Saksi I / Saksi II', 'name' => "1. ..........................\n2. ..........................", 'note' => ''],
                    ['role' => "Mengetahui,\nKepala Desa / Lurah {$kelurahan}", 'name' => '....................................', 'note' => 'Stempel Desa/Kelurahan'],
                    ['role' => 'Yang Menyatakan', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000'],
                ],
            ],

            'izin_pelepasan_hpl_hm' => [
                'filename' => 'Template_Surat_Izin_Pelepasan_Pemegang_HPL_atau_Hak_Milik',
                'title' => 'SURAT IZIN TERTULIS / PELEPASAN HAK DARI PEMEGANG HPL ATAU HAK MILIK',
                'subtitle' => 'Lampiran Wajib Sebelum Penandatanganan AIW (Pasal 3 ayat (3) & Pasal 9 Permen ATR/BPN No. 2 Tahun 2017)',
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
                    'Demikian surat izin pelepasan ini dibuat untuk digunakan sebagai syarat sah pembuatan Akta Ikrar Wakaf (AIW) dan pendaftaran Tanah Wakaf pada Kantor Pertanahan.',
                ],
                'signatures' => [
                    ['role' => 'Pemegang HPL / Hak Milik', 'name' => '....................................', 'note' => 'Materai Rp10.000 & Stempel'],
                ],
            ],

            'permohonan_izin_pengalihan' => [
                'filename' => 'Template_Surat_Permohonan_Izin_Pengalihan_Pejabat_Berwenang',
                'title' => 'SURAT PERMOHONAN IZIN PENGALIHAN HAK UNTUK WAKAF',
                'subtitle' => 'Khusus Sertipikat HGU / HGB / HP di atas Tanah Negara dengan Catatan Izin Pengalihan (Pasal 5 Permen ATR/BPN No. 2/2017)',
                'paragraphs_before' => [
                    "Kepada Yth.\nPejabat Berwenang / Kepala Kantor Pertanahan {$kabupaten}\ndi Tempat",
                    'Dengan hormat,',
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
                    'Demikian permohonan ini kami sampaikan, atas perhatian dan persetujuannya kami ucapkan terima kasih.',
                ],
                'signatures' => [
                    ['role' => 'Pemohon / Wakif / Nazhir', 'name' => $namaPemohon, 'note' => 'Materai Rp10.000'],
                ],
            ],
        ];

        return $templates[$templateKey] ?? null;
    }

    /**
     * Download template in requested format ('docx' or 'pdf').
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
        $size = (int) ($opts['size'] ?? 22); // half-points: 22 = 11pt
        $color = $opts['color'] ?? '1E293B';
        $spaceBefore = (int) ($opts['before'] ?? 0);
        $spaceAfter = (int) ($opts['after'] ?? 120);
        $borderBottom = !empty($opts['border_bottom']);

        $pPr = '<w:pPr>';
        $pPr .= '<w:jc w:val="' . $align . '"/>';
        $pPr .= '<w:spacing w:before="' . $spaceBefore . '" w:after="' . $spaceAfter . '" w:line="276" w:lineRule="auto"/>';
        if ($borderBottom) {
            $pPr .= '<w:pBdr><w:bottom w:val="single" w:sz="12" w:space="6" w:color="006400"/></w:pBdr>';
        }
        $pPr .= '</w:pPr>';

        $rPr = '<w:rPr><w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/><w:sz w:val="' . $size . '"/><w:szCs w:val="' . $size . '"/><w:color w:val="' . $color . '"/>';
        if ($bold) {
            $rPr .= '<w:b/>';
        }
        if ($italic) {
            $rPr .= '<w:i/>';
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
                . '<w:tc><w:tcPr><w:tcW w:w="3400" w:type="dxa"/><w:tcMar><w:top w:w="60" w:type="dxa"/><w:bottom w:w="60" w:type="dxa"/></w:tcMar></w:tcPr>'
                . $this->xmlParagraph($label, ['bold' => true, 'size' => 21, 'after' => 40])
                . '</w:tc>'
                . '<w:tc><w:tcPr><w:tcW w:w="300" w:type="dxa"/><w:tcMar><w:top w:w="60" w:type="dxa"/><w:bottom w:w="60" w:type="dxa"/></w:tcMar></w:tcPr>'
                . $this->xmlParagraph(':', ['bold' => true, 'size' => 21, 'after' => 40, 'align' => 'center'])
                . '</w:tc>'
                . '<w:tc><w:tcPr><w:tcW w:w="5600" w:type="dxa"/><w:tcMar><w:top w:w="60" w:type="dxa"/><w:bottom w:w="60" w:type="dxa"/></w:tcMar></w:tcPr>'
                . $this->xmlParagraph($value, ['size' => 21, 'after' => 40])
                . '</w:tc>'
                . '</w:tr>';
        }

        return '<w:tbl><w:tblPr><w:tblW w:w="9300" w:type="dxa"/><w:tblBorders>'
            . '<w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/><w:insideH w:val="none"/><w:insideV w:val="none"/>'
            . '</w:tblBorders></w:tblPr>' . $rowsXml . '</w:tbl>';
    }

    private function xmlSignatureTable(array $signatures): string
    {
        $count = max(1, count($signatures));
        $colW = (int) floor(9300 / $count);
        $cells = '';
        foreach ($signatures as $sig) {
            $content = $this->xmlParagraph('.........................., .................... 20....', ['align' => 'center', 'size' => 20, 'after' => 60]);
            $content .= $this->xmlParagraph($sig['role'], ['align' => 'center', 'bold' => true, 'size' => 21, 'after' => 160]);
            if (!empty($sig['note'])) {
                $content .= $this->xmlParagraph('[' . $sig['note'] . ']', ['align' => 'center', 'italic' => true, 'size' => 18, 'color' => '64748B', 'before' => 140, 'after' => 260]);
            } else {
                $content .= $this->xmlParagraph('', ['after' => 420]);
            }
            $content .= $this->xmlParagraph('( ' . $sig['name'] . ' )', ['align' => 'center', 'bold' => true, 'size' => 21, 'after' => 40]);

            $cells .= '<w:tc><w:tcPr><w:tcW w:w="' . $colW . '" w:type="dxa"/></w:tcPr>' . $content . '</w:tc>';
        }

        return '<w:tbl><w:tblPr><w:tblW w:w="9300" w:type="dxa"/><w:tblBorders>'
            . '<w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/><w:insideH w:val="none"/><w:insideV w:val="none"/>'
            . '</w:tblBorders></w:tblPr><w:tr>' . $cells . '</w:tr></w:tbl>';
    }

    private function documentXml(array $tpl): string
    {
        $body = '';
        $body .= $this->xmlParagraph('LEMBAGA ASET DAN WAKAF NAHDLATUL ULAMA • SIWAKNU', [
            'align' => 'center',
            'bold' => true,
            'size' => 18,
            'color' => '006400',
            'after' => 40,
        ]);
        $body .= $this->xmlParagraph($tpl['title'], [
            'align' => 'center',
            'bold' => true,
            'size' => 26,
            'color' => '0F172A',
            'after' => 60,
        ]);
        $body .= $this->xmlParagraph($tpl['subtitle'], [
            'align' => 'center',
            'italic' => true,
            'size' => 19,
            'color' => '475569',
            'after' => 200,
            'border_bottom' => true,
        ]);

        foreach ($tpl['paragraphs_before'] as $p) {
            $body .= $this->xmlParagraph($p, ['size' => 22, 'after' => 120]);
        }

        if (!empty($tpl['fields'])) {
            $body .= $this->xmlFieldsTable($tpl['fields']);
        }

        if (!empty($tpl['middle_heading'])) {
            $body .= $this->xmlParagraph($tpl['middle_heading'], [
                'bold' => true,
                'size' => 22,
                'color' => '006400',
                'before' => 180,
                'after' => 100,
            ]);
        }

        if (!empty($tpl['fields_2'])) {
            $body .= $this->xmlFieldsTable($tpl['fields_2']);
        }

        $body .= $this->xmlParagraph('', ['after' => 60]);

        foreach ($tpl['paragraphs_after'] as $p) {
            $body .= $this->xmlParagraph($p, ['size' => 22, 'after' => 120, 'align' => 'both']);
        }

        $body .= $this->xmlParagraph('', ['after' => 140]);

        if (!empty($tpl['signatures'])) {
            $body .= $this->xmlSignatureTable($tpl['signatures']);
        }

        $sectPr = '<w:sectPr>'
            . '<w:pgSz w:w="11906" w:h="16838"/>'
            . '<w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1417" w:header="708" w:footer="708" w:gutter="0"/>'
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
            . '<w:sz w:val="22"/><w:szCs w:val="22"/>'
            . '</w:rPr></w:rPrDefault></w:docDefaults>'
            . '</w:styles>';
    }
}
