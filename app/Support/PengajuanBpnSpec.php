<?php

namespace App\Support;

/**
 * Spesifikasi Jenis Tanah dan Kelengkapan Dokumen Pendaftaran Tanah Wakaf ke BPN
 * mengacu pada Buku Saku Tata Cara Pendaftaran Tanah Wakaf (Permen ATR/Kepala BPN No. 2 Tahun 2017).
 */
class PengajuanBpnSpec
{
    public const STATUS_MENUNGGU = 'MENUNGGU_VERIFIKASI';
    public const STATUS_PERLU_PERBAIKAN = 'PERLU_PERBAIKAN';
    public const STATUS_BERKAS_LENGKAP = 'BERKAS_LENGKAP';
    public const STATUS_SIAP_AJUKAN = 'SIAP_AJUKAN_BPN';

    /**
     * Status verifikasi pengajuan.
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_MENUNGGU => [
                'label' => 'Menunggu Verifikasi',
                'badge_class' => 'bg-amber-50 text-amber-700 border-amber-200',
            ],
            self::STATUS_PERLU_PERBAIKAN => [
                'label' => 'Perlu Lengkapi Berkas',
                'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
            ],
            self::STATUS_BERKAS_LENGKAP => [
                'label' => 'Berkas Lengkap',
                'badge_class' => 'bg-blue-50 text-blue-700 border-blue-200',
            ],
            self::STATUS_SIAP_AJUKAN => [
                'label' => 'Siap Diajukan ke BPN',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ],
        ];
    }

    /**
     * Daftar 6 jenis tanah yang dapat diwakafkan (Tabel 2.1, Permen ATR/BPN No. 2 Tahun 2017).
     */
    public static function jenisTanah(): array
    {
        return [
            'hak_milik' => [
                'key' => 'hak_milik',
                'label' => 'Hak Milik (HM) yang Telah Bersertipikat',
                'short_label' => 'Hak Milik (Bersertipikat)',
                'selama_lamanya' => 'Ya (untuk selama-lamanya)',
                'dasar_pasal' => 'Pasal 4 & Pasal 6 Permen ATR/BPN No. 2 Tahun 2017',
                'ketentuan_khusus' => 'Apabila hanya sebagian bidang yang diwakafkan, wajib dilakukan pengukuran dan pemisahan sertipikat terlebih dahulu sebelum pembuatan AIW/APAIW.',
                'prosedur_ringkas' => 'Setelah berkas lengkap disampaikan PPAIW atas nama Nazhir (maks. 30 hari sejak AIW/APAIW), Kepala Kantor Pertanahan langsung menerbitkan Sertipikat Tanah Wakaf atas nama Nazhir dan mencatat hapusnya hak lama.',
                'documents' => [
                    ['key' => 'surat_permohonan', 'required' => true],
                    ['key' => 'surat_ukur_pbt', 'required' => true],
                    ['key' => 'sertipikat_hak', 'required' => true, 'custom_label' => 'Sertipikat Hak Milik (SHM)'],
                    ['key' => 'aiw_apaiw', 'required' => true],
                    ['key' => 'pengesahan_nazhir', 'required' => true],
                    ['key' => 'pernyataan_bebas_sengketa', 'required' => true, 'variant' => 'nazhir', 'custom_note' => 'Surat pernyataan dari Nazhir bahwa tanah tidak dalam sengketa, perkara, sita, dan tidak dijaminkan.'],
                ],
            ],
            'tanah_adat' => [
                'key' => 'tanah_adat',
                'label' => 'Tanah Milik Adat yang Belum Terdaftar',
                'short_label' => 'Tanah Milik Adat (Belum Terdaftar)',
                'selama_lamanya' => 'Ya (untuk selama-lamanya)',
                'dasar_pasal' => 'Pasal 7 Permen ATR/BPN No. 2 Tahun 2017',
                'ketentuan_khusus' => 'Memerlukan bukti kepemilikan tanah yang sah (Letter C/Girik/Petok D/alas hak lain) dan diproses melalui Keputusan Penegasan sebagai Tanah Wakaf terlebih dahulu.',
                'prosedur_ringkas' => 'Kepala Kantor Pertanahan menerbitkan Keputusan Penegasan sebagai Tanah Wakaf atas nama Nazhir (Lampiran I), kemudian diterbitkan Sertipikat Tanah Wakaf atas nama Nazhir.',
                'documents' => [
                    ['key' => 'surat_permohonan', 'required' => true],
                    ['key' => 'surat_ukur_pbt', 'required' => true, 'custom_label' => 'Peta Bidang Tanah / Surat Ukur'],
                    ['key' => 'bukti_kepemilikan', 'required' => true, 'custom_label' => 'Bukti Kepemilikan Tanah yang Sah (Letter C/Girik/Riwayat Tanah)'],
                    ['key' => 'aiw_apaiw', 'required' => true],
                    ['key' => 'pengesahan_nazhir', 'required' => true],
                    ['key' => 'pernyataan_bebas_sengketa', 'required' => true, 'variant' => 'desa', 'custom_note' => 'Surat pernyataan Nazhir/Wakif atau surat keterangan Kepala Desa/Lurah/tokoh masyarakat bahwa tanah tidak dalam sengketa, perkara, sita, dan tidak dijaminkan.'],
                ],
            ],
            'hgu_hgb_hp_tn' => [
                'key' => 'hgu_hgb_hp_tn',
                'label' => 'HGU, HGB, atau HP di atas Tanah Negara',
                'short_label' => 'HGU/HGB/HP atas Tanah Negara',
                'selama_lamanya' => 'Ya (untuk selama-lamanya)',
                'dasar_pasal' => 'Pasal 5 & Pasal 8 Permen ATR/BPN No. 2 Tahun 2017',
                'ketentuan_khusus' => 'Apabila sertipikat memuat catatan kewajiban izin pengalihan, wajib memperoleh izin dari pejabat berwenang SEBELUM AIW ditandatangani.',
                'prosedur_ringkas' => 'Setelah berkas lengkap, Kepala Kantor Pertanahan langsung menerbitkan Sertipikat Tanah Wakaf atas nama Nazhir dan mencatat hapusnya hak pada Buku Tanah serta sertipikat lama.',
                'documents' => [
                    ['key' => 'surat_permohonan', 'required' => true],
                    ['key' => 'surat_ukur_pbt', 'required' => true],
                    ['key' => 'sertipikat_hak', 'required' => true, 'custom_label' => 'Sertipikat HGU / HGB / HP'],
                    ['key' => 'aiw_apaiw', 'required' => true],
                    ['key' => 'pengesahan_nazhir', 'required' => true],
                    ['key' => 'pernyataan_bebas_sengketa', 'required' => true, 'variant' => 'nazhir', 'custom_note' => 'Surat pernyataan dari Nazhir bahwa tanah tidak dalam sengketa, perkara, sita, dan tidak dijaminkan.'],
                    ['key' => 'izin_pejabat_pengalihan', 'required' => false, 'conditional' => true, 'custom_note' => 'Wajib dilampirkan apabila pada sertipikat terdapat catatan izin pengalihan (diperoleh sebelum AIW ditandatangani).'],
                ],
            ],
            'hgb_hp_hpl_hm' => [
                'key' => 'hgb_hp_hpl_hm',
                'label' => 'HGB atau HP di atas Tanah HPL atau Hak Milik',
                'short_label' => 'HGB/HP di atas HPL/HM',
                'selama_lamanya' => 'Tidak, kecuali ada izin tertulis/pelepasan dari pemegang HPL/HM',
                'dasar_pasal' => 'Pasal 3 ayat (3) & Pasal 9 Permen ATR/BPN No. 2 Tahun 2017',
                'ketentuan_khusus' => 'Surat izin tertulis/pelepasan dari pemegang HPL atau Hak Milik menjadi lampiran wajib dan harus diperoleh SEBELUM AIW ditandatangani agar jangka waktu 30 hari tidak terlampaui.',
                'prosedur_ringkas' => 'Setelah berkas lengkap beserta surat izin pelepasan HPL/HM, Kepala Kantor Pertanahan menerbitkan Sertipikat Tanah Wakaf atas nama Nazhir dan mencatat hapusnya hak lama.',
                'documents' => [
                    ['key' => 'surat_permohonan', 'required' => true],
                    ['key' => 'surat_ukur_pbt', 'required' => true],
                    ['key' => 'sertipikat_hak', 'required' => true, 'custom_label' => 'Sertipikat HGB / HP'],
                    ['key' => 'aiw_apaiw', 'required' => true],
                    ['key' => 'izin_pelepasan_hpl_hm', 'required' => true],
                    ['key' => 'pengesahan_nazhir', 'required' => true],
                    ['key' => 'pernyataan_bebas_sengketa', 'required' => true, 'variant' => 'nazhir', 'custom_note' => 'Surat pernyataan dari Nazhir bahwa tanah tidak dalam sengketa, perkara, sita, dan tidak dijaminkan.'],
                ],
            ],
            'sarusun' => [
                'key' => 'sarusun',
                'label' => 'Hak Milik atas Satuan Rumah Susun (Sarusun)',
                'short_label' => 'HM Satuan Rumah Susun',
                'selama_lamanya' => 'Tidak (jangka waktu tertentu)',
                'dasar_pasal' => 'Pasal 10 Permen ATR/BPN No. 2 Tahun 2017',
                'ketentuan_khusus' => 'Tanah bersama berstatus HM, HGB, atau HP. Surat pernyataan bebas sengketa dan Surat Ukur tidak dipersyaratkan.',
                'prosedur_ringkas' => 'Kepala Kantor Pertanahan mencatat atas nama Nazhir pada Buku Tanah dan Sertipikat Hak Milik atas Satuan Rumah Susun pada kolom perubahan yang disediakan.',
                'documents' => [
                    ['key' => 'surat_permohonan', 'required' => true],
                    ['key' => 'sertipikat_hak', 'required' => true, 'custom_label' => 'Sertipikat Hak Milik atas Satuan Rumah Susun (HM Sarusun)'],
                    ['key' => 'aiw_apaiw', 'required' => true],
                    ['key' => 'pengesahan_nazhir', 'required' => true],
                ],
            ],
            'tanah_negara' => [
                'key' => 'tanah_negara',
                'label' => 'Tanah Negara yang Belum Dilekati Hak',
                'short_label' => 'Tanah Negara (Belum Dilekati Hak)',
                'selama_lamanya' => 'Ya (untuk selama-lamanya)',
                'dasar_pasal' => 'Pasal 11 Permen ATR/BPN No. 2 Tahun 2017',
                'ketentuan_khusus' => 'Nazhir wajib mengajukan permohonan penegasan Tanah Negara sebagai Tanah Wakaf kepada Kepala Kantor Pertanahan dengan melampirkan bukti perolehan tanah yang sah.',
                'prosedur_ringkas' => 'Setelah permohonan memenuhi persyaratan, Kepala Kantor Pertanahan menerbitkan Keputusan Penegasan (Lampiran II), kemudian diterbitkan Sertipikat Tanah Wakaf atas nama Nazhir.',
                'documents' => [
                    ['key' => 'surat_permohonan', 'required' => true, 'custom_label' => 'Surat Permohonan Penegasan Tanah Negara sebagai Tanah Wakaf'],
                    ['key' => 'aiw_apaiw', 'required' => true],
                    ['key' => 'pengesahan_nazhir', 'required' => true],
                    ['key' => 'bukti_kepemilikan', 'required' => true, 'custom_label' => 'Bukti Perolehan / Penguasaan Tanah yang Sah'],
                    ['key' => 'surat_ukur_pbt', 'required' => true, 'custom_label' => 'Peta Bidang Tanah / Surat Ukur'],
                    ['key' => 'pernyataan_bebas_sengketa', 'required' => true, 'variant' => 'desa', 'custom_note' => 'Surat pernyataan Nazhir/Wakif atau surat keterangan Kepala Desa/Lurah/tokoh masyarakat bahwa tanah tidak dalam sengketa, perkara, sita, dan tidak dijaminkan.'],
                ],
            ],
        ];
    }

    /**
     * Katalog lengkap 9 jenis dokumen persyaratan beserta ketersediaan template unduhan.
     */
    public static function documentsCatalog(): array
    {
        return [
            'surat_permohonan' => [
                'key' => 'surat_permohonan',
                'label' => 'Surat Permohonan Pendaftaran Tanah Wakaf',
                'description' => 'Ditujukan kepada Kepala Kantor Pertanahan (BPN) Kabupaten/Kota setempat oleh Nazhir / PPAIW.',
                'has_template' => true,
                'template_key' => 'surat_permohonan',
                'template_label' => 'Template Surat Permohonan ke BPN',
            ],
            'aiw_apaiw' => [
                'key' => 'aiw_apaiw',
                'label' => 'Akta Ikrar Wakaf (AIW) atau APAIW',
                'description' => 'Akta resmi dari PPAIW (KUA). Jika belum memiliki, unduh formulir persiapan data ikrar wakaf untuk diserahkan ke PPAIW/KUA.',
                'has_template' => true,
                'template_key' => 'persiapan_aiw_apaiw',
                'template_label' => 'Template Formulir Persiapan AIW / APAIW',
            ],
            'pengesahan_nazhir' => [
                'key' => 'pengesahan_nazhir',
                'label' => 'Surat Pengesahan Nazhir dari KUA',
                'description' => 'Surat Pengesahan Nazhir dari instansi urusan agama tingkat kecamatan (KUA). Jika belum ada, unduh template permohonan pengesahan Nazhir.',
                'has_template' => true,
                'template_key' => 'permohonan_pengesahan_nazhir',
                'template_label' => 'Template Permohonan Pengesahan Nazhir ke KUA',
            ],
            'pernyataan_bebas_sengketa' => [
                'key' => 'pernyataan_bebas_sengketa',
                'label' => 'Surat Pernyataan Tidak dalam Sengketa, Perkara, Sita & Jaminan',
                'description' => 'Menyatakan bidang tanah wakaf tidak sedang dalam sengketa, perkara, sita, dan tidak dijaminkan (bermaterai Rp10.000).',
                'has_template' => true,
                'template_key' => 'pernyataan_bebas_sengketa',
                'template_label' => 'Template Surat Pernyataan Bebas Sengketa',
            ],
            'surat_ukur_pbt' => [
                'key' => 'surat_ukur_pbt',
                'label' => 'Surat Ukur / Peta Bidang Tanah',
                'description' => 'Data fisik bidang tanah dari BPN. Jika belum ada, unduh template Formulir Permohonan Pengukuran Kadasteral (Peta Bidang Tanah).',
                'has_template' => true,
                'template_key' => 'permohonan_pengukuran_kadasteral',
                'template_label' => 'Template Permohonan Pengukuran (Peta Bidang Tanah)',
            ],
            'sertipikat_hak' => [
                'key' => 'sertipikat_hak',
                'label' => 'Sertipikat Hak atas Tanah yang Diwakafkan',
                'description' => 'Scan/foto Sertipikat Hak Milik (SHM), HGU, HGB, HP, atau HM Sarusun yang akan diwakafkan.',
                'has_template' => false,
                'template_key' => null,
                'template_label' => null,
            ],
            'bukti_kepemilikan' => [
                'key' => 'bukti_kepemilikan',
                'label' => 'Bukti Kepemilikan / Perolehan Tanah yang Sah',
                'description' => 'Letter C, Girik, Petok D, Akta Jual Beli/Hibah, atau Surat Keterangan Riwayat Tanah & Pernyataan Penguasaan Fisik dengan Itikad Baik.',
                'has_template' => true,
                'template_key' => 'pernyataan_penguasaan_fisik',
                'template_label' => 'Template Surat Pernyataan Penguasaan Fisik & Riwayat Tanah',
            ],
            'izin_pelepasan_hpl_hm' => [
                'key' => 'izin_pelepasan_hpl_hm',
                'label' => 'Surat Izin Tertulis / Pelepasan dari Pemegang HPL atau Hak Milik',
                'description' => 'Wajib diperoleh dari pemegang HPL atau Hak Milik sebelum AIW ditandatangani (untuk HGB/HP di atas HPL/HM).',
                'has_template' => true,
                'template_key' => 'izin_pelepasan_hpl_hm',
                'template_label' => 'Template Surat Izin / Pelepasan HPL atau Hak Milik',
            ],
            'izin_pejabat_pengalihan' => [
                'key' => 'izin_pejabat_pengalihan',
                'label' => 'Surat Izin Pejabat Berwenang (Catatan Izin Pengalihan)',
                'description' => 'Khusus sertipikat HGU/HGB/HP di atas Tanah Negara yang memuat catatan kewajiban izin apabila dialihkan.',
                'has_template' => true,
                'template_key' => 'permohonan_izin_pengalihan',
                'template_label' => 'Template Surat Permohonan Izin Pengalihan',
            ],
        ];
    }

    /**
     * Ambil daftar dokumen terstruktur untuk jenis tanah tertentu.
     */
    public static function documentsForJenis(string $jenisTanah, bool $memuatCatatanIzin = false): array
    {
        $allJenis = self::jenisTanah();
        $catalog = self::documentsCatalog();

        if (!isset($allJenis[$jenisTanah])) {
            return [];
        }

        $result = [];
        foreach ($allJenis[$jenisTanah]['documents'] as $docSpec) {
            $key = $docSpec['key'];
            if (!isset($catalog[$key])) {
                continue;
            }
            $base = $catalog[$key];
            $isConditional = (bool) ($docSpec['conditional'] ?? false);
            $isRequired = (bool) ($docSpec['required'] ?? true);
            if ($isConditional && $memuatCatatanIzin) {
                $isRequired = true;
            }

            $templateKey = $base['template_key'];
            if ($key === 'pernyataan_bebas_sengketa' && ($docSpec['variant'] ?? '') === 'desa') {
                $templateKey = 'pernyataan_bebas_sengketa_desa';
            }

            $result[] = [
                'key' => $key,
                'label' => $docSpec['custom_label'] ?? $base['label'],
                'description' => $docSpec['custom_note'] ?? $base['description'],
                'required' => $isRequired,
                'conditional' => $isConditional,
                'has_template' => $base['has_template'],
                'template_key' => $templateKey,
                'template_label' => $base['template_label'],
            ];
        }

        return $result;
    }

    /**
     * Export spec payload for frontend JS dynamic switching.
     */
    public static function frontendPayload(): array
    {
        $payload = [];
        foreach (self::jenisTanah() as $key => $info) {
            $payload[$key] = [
                'key' => $info['key'],
                'label' => $info['label'],
                'short_label' => $info['short_label'],
                'selama_lamanya' => $info['selama_lamanya'],
                'dasar_pasal' => $info['dasar_pasal'],
                'ketentuan_khusus' => $info['ketentuan_khusus'],
                'prosedur_ringkas' => $info['prosedur_ringkas'],
                'documents' => self::documentsForJenis($key),
            ];
        }

        return $payload;
    }
}
