<?php

namespace Tests\Feature;

use App\Models\LaporanBpn;
use App\Models\LwpUser;
use App\Models\PengajuanBpn;
use App\Models\User;
use App\Models\WkPengajuan;
use App\Support\PengajuanBpnSpec;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PendataanWakafDanPengajuanBpnTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $defaultConnection = DB::connection();
        app('db')->extend('mysql_no_prefix', function () use ($defaultConnection) {
            return $defaultConnection;
        });

        if (!Schema::hasTable('wk_user')) {
            Schema::create('wk_user', function ($table) {
                $table->increments('ID_USER');
                $table->string('NAMA_USER');
                $table->string('USERNAME_USER');
                $table->string('PASSWORD_USER');
                $table->string('EMAIL_USER');
                $table->integer('LEVEL');
                $table->string('KODE_LOKASI')->nullable();
                $table->boolean('ISDEL')->default(false);
            });
        }

        if (!Schema::hasTable('wk_lokasi')) {
            Schema::create('wk_lokasi', function ($table) {
                $table->string('kode_lokasi', 13)->primary();
                $table->string('nama_lokasi', 100);
            });
        }

        DB::table('wk_lokasi')->insert([
            ['kode_lokasi' => '35', 'nama_lokasi' => 'JAWA TIMUR'],
            ['kode_lokasi' => '35.15', 'nama_lokasi' => 'KAB. SIDOARJO'],
            ['kode_lokasi' => '35.15.04', 'nama_lokasi' => 'GEDANGAN'],
            ['kode_lokasi' => '35.15.04.2001', 'nama_lokasi' => 'KEBOANSIKEP'],
        ]);

        if (!Schema::hasTable('wk_penggunaan')) {
            Schema::create('wk_penggunaan', function ($table) {
                $table->string('KODE_PENG', 20)->primary();
                $table->string('PENGGUNAAN', 100);
                $table->integer('ISDEL')->default(0);
            });
        }

        DB::table('wk_penggunaan')->insert([
            ['KODE_PENG' => '01', 'PENGGUNAAN' => 'MASJID', 'ISDEL' => 0],
            ['KODE_PENG' => '02', 'PENGGUNAAN' => 'MUSHOLA', 'ISDEL' => 0],
        ]);

        if (!Schema::hasTable('mc_pcnu')) {
            Schema::create('mc_pcnu', function ($table) {
                $table->increments('ID_PCNU');
                $table->string('KODE_PCNU', 20);
                $table->string('NAMA_PCNU', 150);
            });
        }

        DB::table('mc_pcnu')->insert([
            ['KODE_PCNU' => '35.15', 'NAMA_PCNU' => 'PCNU SIDOARJO'],
        ]);

        if (!Schema::hasTable('vw_wakaf_detail')) {
            Schema::create('vw_wakaf_detail', function ($table) {
                $table->integer('ID_WAKAF')->primary();
                $table->string('KODE_LOKASI', 20)->nullable();
                $table->string('NAMA_WAKIF')->nullable();
                $table->string('NAMA_NAZHIR')->nullable();
                $table->string('PENGGUNAAN')->nullable();
                $table->string('KODE_PENG', 20)->nullable();
                $table->decimal('LUAS', 15, 2)->default(0);
                $table->string('NO_SERT')->nullable();
                $table->string('NO_AIW')->nullable();
                $table->string('ALAMAT')->nullable();
                $table->integer('ISDEL')->default(0);
                $table->integer('ISOK')->default(1);
            });
        }
    }

    private function createLwpUser(int $level, string $username): LwpUser
    {
        return LwpUser::create([
            'NAMA_USER' => 'Admin ' . $level,
            'USERNAME_USER' => $username,
            'EMAIL_USER' => $username . '@example.com',
            'PASSWORD_USER' => sha1('secret'),
            'LEVEL' => $level,
            'KODE_LOKASI' => '35',
            'ISDEL' => 0,
        ]);
    }

    public function test_public_menu_page_renders_all_five_menus()
    {
        $response = $this->get(route('pendataan-wakaf.menu'));

        $response->assertStatus(200);
        $response->assertSee('Pendataan Pengurus LAW');
        $response->assertSee('Tanah Wakaf Sudah Bersertipikat Wakaf NU');
        $response->assertSee('Tanah Wakaf Sedang Diajukan ke BPN');
        $response->assertSee('Pendataan Tanah Wakaf yang Akan Diajukan ke BPN');
        $response->assertSee('Cek Status Pendaftaran Tanah Wakaf');

        $response->assertSee(route('lwp-pengurus.form'), false);
        $response->assertSee(route('land-waqf.register.form'), false);
        $response->assertSee(route('laporan-bpn.form'), false);
        $response->assertSee(route('pengajuan-bpn.form'), false);
        $response->assertSee(route('land-waqf.check-status.form'), false);
    }

    public function test_login_page_replaces_laporan_bpn_link_with_pendataan_menu_link()
    {
        $response = $this->get(route('lwp.login'));

        $response->assertStatus(200);
        $response->assertDontSee('Form Pelaporan Berkas Masuk BPN');
        $response->assertSee(route('pendataan-wakaf.menu'), false);
        $response->assertSee('Menu Pendataan Tanah Wakaf');
    }

    public function test_wakaf_tanah_catalog_only_shows_menu_pendataan_and_login_links()
    {
        $response = $this->get(route('land-waqf.catalog'));

        $response->assertStatus(200);
        $response->assertDontSee('Daftarkan Aset Anda');
        $response->assertDontSee('Cek Status Pendaftaran');
        $response->assertDontSee('Pendataan Pengurus LWP');
        $response->assertDontSee('Laporan Berkas BPN');
        $response->assertSee('Menu Pendataan Tanah Wakaf');
        $response->assertSee('Login Pengurus LWP');
        $response->assertSee(route('pendataan-wakaf.menu'), false);
        $response->assertSee(route('lwp.login'), false);
    }

    public function test_public_pengajuan_bpn_form_loads_all_six_land_types()
    {
        $response = $this->get(route('pengajuan-bpn.form'));

        $response->assertStatus(200);
        foreach (PengajuanBpnSpec::jenisTanah() as $spec) {
            $response->assertSee($spec['label'], false);
        }
    }

    public function test_all_four_public_pages_link_back_to_pendataan_wakaf_menu()
    {
        $menuUrl = route('pendataan-wakaf.menu');

        foreach ([
            route('lwp-pengurus.form'),
            route('land-waqf.register.form'),
            route('laporan-bpn.form'),
            route('land-waqf.check-status.form'),
        ] as $url) {
            $res = $this->get($url);
            $res->assertStatus(200);
            $res->assertSee($menuUrl, false);
            $res->assertSee('Kembali ke Menu Pendataan Wakaf');
            $res->assertDontSee('Kembali ke Katalog');
        }
    }

    public function test_aiw_has_no_template_and_templates_have_no_header_and_support_pdf_preview()
    {
        $catalog = PengajuanBpnSpec::documentsCatalog();
        $this->assertFalse($catalog['aiw_apaiw']['has_template']);
        $this->assertNull($catalog['aiw_apaiw']['template_key']);

        $this->get(route('pengajuan-bpn.template', ['templateKey' => 'persiapan_aiw_apaiw']))
            ->assertStatus(404);

        $keys = [
            'surat_permohonan',
            'permohonan_pengesahan_nazhir',
            'pernyataan_bebas_sengketa',
            'pernyataan_bebas_sengketa_desa',
            'permohonan_pengukuran_kadasteral',
            'pernyataan_penguasaan_fisik',
            'izin_pelepasan_hpl_hm',
            'permohonan_izin_pengalihan',
        ];

        foreach ($keys as $key) {
            $docxRes = $this->get(route('pengajuan-bpn.template', [
                'templateKey' => $key,
                'format' => 'docx',
                'nama_pemohon' => 'H. Ahmad Fauzi',
                'kabupaten' => 'KAB. SIDOARJO',
            ]));
            $docxRes->assertStatus(200);
            $this->assertStringStartsWith('PK', $docxRes->getContent(), "DOCX invalid for {$key}");
        }

        // Verify DOCX XML contains no kop header
        $tmpZip = tempnam(sys_get_temp_dir(), 'chk_docx_');
        $docxBytes = $this->get(route('pengajuan-bpn.template', [
            'templateKey' => 'surat_permohonan',
            'format' => 'docx',
        ]))->getContent();
        file_put_contents($tmpZip, $docxBytes);
        $zip = new \ZipArchive();
        $zip->open($tmpZip);
        $xml = (string) $zip->getFromName('word/document.xml');
        $zip->close();
        @unlink($tmpZip);
        $this->assertStringNotContainsString('LEMBAGA ASET DAN WAKAF', $xml);
        $this->assertStringNotContainsString('SIWAKNU', $xml);

        // Verify PDF download & inline preview mode
        $pdfPreview = $this->get(route('pengajuan-bpn.template', [
            'templateKey' => 'surat_permohonan',
            'format' => 'pdf',
            'preview' => 1,
            'nama_pemohon' => 'H. Ahmad Fauzi',
        ]));
        $pdfPreview->assertStatus(200);
        $pdfPreview->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline;', (string) $pdfPreview->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $pdfPreview->getContent());

        $pdfDownload = $this->get(route('pengajuan-bpn.template', [
            'templateKey' => 'surat_permohonan',
            'format' => 'pdf',
        ]));
        $pdfDownload->assertStatus(200);
        $this->assertStringStartsWith('%PDF', $pdfDownload->getContent());
    }

    public function test_public_can_submit_pengajuan_bpn_with_documents_via_ajax()
    {
        Storage::fake('public');

        $response = $this->postJson(route('pengajuan-bpn.store'), [
            'jenis_tanah' => 'sarusun',
            'nama_pemohon' => 'Ustadz Muhammad Amin',
            'no_hp' => '081234567890',
            'nama_wakif' => 'H. Abdurrahman',
            'nama_nazhir' => 'Perkumpulan Nahdlatul Ulama',
            'luas' => 250.5,
            'penggunaan' => 'MASJID',
            'provinsi_id' => '35',
            'kabupaten_id' => '35.15',
            'kecamatan_id' => '35.15.04',
            'kelurahan_id' => '35.15.04.2001',
            'alamat' => 'Jl. Raya Gedangan No. 10 RT 02 RW 03',
            'dokumen' => [
                'surat_permohonan' => UploadedFile::fake()->create('permohonan.pdf', 120, 'application/pdf'),
                'sertipikat_hak' => UploadedFile::fake()->image('sertipikat.jpg'),
                'aiw_apaiw' => UploadedFile::fake()->create('aiw.pdf', 150, 'application/pdf'),
                'pengesahan_nazhir' => UploadedFile::fake()->create('nazhir.pdf', 100, 'application/pdf'),
            ],
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('data.uploaded_required', 4);
        $response->assertJsonPath('data.total_required', 4);

        $entry = PengajuanBpn::first();
        $this->assertNotNull($entry);
        $this->assertEquals(PengajuanBpnSpec::STATUS_BERKAS_LENGKAP, $entry->status);
        $this->assertCount(4, $entry->dokumen_files);

        foreach ($entry->dokumen_files as $meta) {
            Storage::disk('public')->assertExists($meta['path']);
        }
    }

    public function test_lwp_admin_and_main_admin_can_view_update_export_and_rekap()
    {
        Storage::fake('public');

        // Seed all 3 categories
        DB::table('vw_wakaf_detail')->insert([
            'ID_WAKAF' => 101,
            'KODE_LOKASI' => '35.15.04.2001',
            'NAMA_WAKIF' => 'Wakif SIWAKNU',
            'NAMA_NAZHIR' => 'NU',
            'PENGGUNAAN' => 'MASJID',
            'KODE_PENG' => '01',
            'LUAS' => 1000,
            'NO_SERT' => '12.34.56.78.1.00001',
            'ISDEL' => 0,
            'ISOK' => 1,
        ]);

        WkPengajuan::create([
            'nomor_pengajuan' => 'REG-001',
            'provinsi_id' => '35',
            'provinsi' => 'JAWA TIMUR',
            'kabupaten_id' => '35.15',
            'kabupaten' => 'KAB. SIDOARJO',
            'kecamatan_id' => '35.15.04',
            'kecamatan' => 'GEDANGAN',
            'kelurahan_id' => '35.15.04.2001',
            'kelurahan' => 'KEBOANSIKEP',
            'alamat' => 'Jl. Masjid',
            'luas' => 400,
            'nama_wakif' => 'H. Budi',
            'penggunaan' => 'MASJID',
            'sudah_ikrar' => true,
            'sudah_sertifikat' => true,
            'tindakan_aset' => 'WAKAF_NU',
            'hp_wa' => '08111111111',
            'status' => 'SELESAI',
        ]);

        LaporanBpn::create([
            'no_berkas' => 'BPN-999/2026',
            'nama_pemohon' => 'Pemohon Sedang Proses',
            'provinsi_id' => '35',
            'provinsi' => 'JAWA TIMUR',
            'kabupaten_id' => '35.15',
            'kabupaten' => 'KAB. SIDOARJO',
            'kecamatan_id' => '35.15.04',
            'kecamatan' => 'GEDANGAN',
            'kelurahan_id' => '35.15.04.2001',
            'kelurahan' => 'KEBOANSIKEP',
            'luas' => 600,
            'penggunaan' => 'MUSHOLA',
        ]);

        $path = UploadedFile::fake()->create('surat.pdf', 80, 'application/pdf')->store('pengajuan-bpn/BPN-TEST-001', 'public');
        $pengajuan = PengajuanBpn::create([
            'kode_pengajuan' => 'BPN-TEST-001',
            'jenis_tanah' => 'tanah_adat',
            'nama_pemohon' => 'Pemohon Akan Ajukan',
            'no_hp' => '081299998888',
            'nama_wakif' => 'H. Hasan',
            'nama_nazhir' => 'Perkumpulan Nahdlatul Ulama',
            'luas' => 300,
            'penggunaan' => 'MASJID',
            'provinsi_id' => '35',
            'provinsi' => 'JAWA TIMUR',
            'kabupaten_id' => '35.15',
            'kabupaten' => 'KAB. SIDOARJO',
            'kecamatan_id' => '35.15.04',
            'kecamatan' => 'GEDANGAN',
            'kelurahan_id' => '35.15.04.2001',
            'kelurahan' => 'KEBOANSIKEP',
            'alamat' => 'Dusun Krajan RT 01',
            'dokumen_files' => [
                'surat_permohonan' => [
                    'path' => $path,
                    'original_name' => 'surat.pdf',
                    'mime' => 'application/pdf',
                    'size' => 1024,
                ],
            ],
            'status' => PengajuanBpnSpec::STATUS_MENUNGGU,
        ]);

        // 1. LWP Admin (LEVEL 9)
        $lwpAdmin = $this->createLwpUser(9, 'adminlwp');
        $this->actingAs($lwpAdmin, 'lwp');

        $this->get(route('lwp.pengajuan-bpn.index'))
            ->assertStatus(200)
            ->assertSee('BPN-TEST-001')
            ->assertSee('Pemohon Akan Ajukan');

        $this->getJson(route('lwp.pengajuan-bpn.show', $pengajuan->id))
            ->assertStatus(200)
            ->assertJsonPath('data.kode_pengajuan', 'BPN-TEST-001');

        $this->postJson(route('lwp.pengajuan-bpn.update-status', $pengajuan->id), [
            'status' => PengajuanBpnSpec::STATUS_SIAP_AJUKAN,
            'catatan_admin' => 'Berkas siap didaftarkan ke Kantah Sidoarjo',
        ])->assertStatus(200)->assertJsonPath('data.status', PengajuanBpnSpec::STATUS_SIAP_AJUKAN);

        $this->get(route('lwp.pengajuan-bpn.download-dokumen', [$pengajuan->id, 'surat_permohonan']))
            ->assertStatus(200);

        $this->get(route('lwp.pengajuan-bpn.export', ['format' => 'excel']))->assertStatus(200);
        $this->get(route('lwp.pengajuan-bpn.export', ['format' => 'pdf']))->assertStatus(200);

        // Rekap 3 Kategori (LWP)
        $rekapRes = $this->get(route('lwp.rekap-pendataan-wakaf.index'));
        $rekapRes->assertStatus(200);
        $rekapRes->assertSee('Sudah Bersertipikat Wakaf NU');
        $rekapRes->assertSee('Sedang Diajukan ke BPN');
        $rekapRes->assertSee('Akan Diajukan ke BPN');
        $rekapRes->assertSee('JAWA TIMUR');

        $this->get(route('lwp.rekap-pendataan-wakaf.export', ['format' => 'excel']))->assertStatus(200);
        $this->get(route('lwp.rekap-pendataan-wakaf.export', ['format' => 'pdf']))->assertStatus(200);

        // 2. Main Admin Dashboard (role:ADMIN)
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin, 'web');

        $this->get(route('admin.pengajuan-bpn.index'))
            ->assertStatus(200)
            ->assertSee('BPN-TEST-001');

        $this->get(route('admin.rekap-pendataan-wakaf.index', ['provinsi_id' => '35']))
            ->assertStatus(200)
            ->assertSee('KAB. SIDOARJO');

        $this->get(route('admin.rekap-pendataan-wakaf.export', ['format' => 'excel']))->assertStatus(200);
        $this->get(route('admin.rekap-pendataan-wakaf.export', ['format' => 'pdf']))->assertStatus(200);
    }
}
