<?php

namespace Tests\Feature;

use App\Models\LaporanBpn;
use App\Models\LwpUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LaporanBpnTest extends TestCase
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
            ['KODE_PENG' => '03', 'PENGGUNAAN' => 'MADRASAH', 'ISDEL' => 0],
        ]);
    }

    private function createLwpUser(int $level, string $username): LwpUser
    {
        return LwpUser::create([
            'NAMA_USER' => 'User ' . $level,
            'USERNAME_USER' => $username,
            'EMAIL_USER' => $username . '@example.com',
            'PASSWORD_USER' => sha1('secret'),
            'LEVEL' => $level,
            'KODE_LOKASI' => '35',
            'ISDEL' => 0,
        ]);
    }

    public function test_public_can_access_bpn_report_form()
    {
        $response = $this->get(route('laporan-bpn.form'));

        $response->assertStatus(200);
        $response->assertSee('Pelaporan Berkas Masuk BPN');
        $response->assertSee('JAWA TIMUR');
        $response->assertSee('KAB. SIDOARJO');
        $response->assertSee('MASJID');
    }

    public function test_empty_ajax_submission_fails_validation()
    {
        $response = $this->postJson(route('laporan-bpn.store'), []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'no_berkas',
            'tgl_terima_kantah',
            'nama_pemohon',
            'provinsi_id',
            'kabupaten_id',
            'kecamatan_id',
            'kelurahan_id',
            'luas',
            'penggunaan',
        ]);
    }

    public function test_public_can_submit_with_no_berkas_via_ajax()
    {
        $response = $this->postJson(route('laporan-bpn.store'), [
            'no_berkas' => '12345/2025',
            'nama_pemohon' => 'H. Ahmad Shodiq',
            'provinsi_id' => '35',
            'kabupaten_id' => '35.15',
            'kecamatan_id' => '35.15.04',
            'kelurahan_id' => '35.15.04.2001',
            'luas' => '350.5',
            'penggunaan' => 'MASJID',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'no_berkas_label' => '12345/2025',
                    'nama_pemohon' => 'H. Ahmad Shodiq',
                    'penggunaan' => 'MASJID',
                ],
            ]);

        $this->assertDatabaseHas('lwp_laporan_bpn', [
            'no_berkas' => '12345/2025',
            'nama_pemohon' => 'H. Ahmad Shodiq',
            'provinsi' => 'JAWA TIMUR',
            'kabupaten' => 'KAB. SIDOARJO',
            'kecamatan' => 'GEDANGAN',
            'kelurahan' => 'KEBOANSIKEP',
            'penggunaan' => 'MASJID',
        ]);
    }

    public function test_public_can_submit_without_no_berkas_using_tgl_terima_kantah_and_custom_usage()
    {
        $response = $this->postJson(route('laporan-bpn.store'), [
            'no_berkas' => '',
            'tgl_terima_kantah' => '2025-08-17',
            'nama_pemohon' => 'Ustadz Muhammad Hasan',
            'provinsi_id' => '35',
            'kabupaten_id' => '35.15',
            'kecamatan_id' => '35.15.04',
            'kelurahan_id' => '35.15.04.2001',
            'luas' => '500',
            'penggunaan' => 'LAINNYA',
            'penggunaan_lainnya' => 'TPQ & Balai Pengajian',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'no_berkas_label' => 'Belum ada (Tgl Terima Kantah: 17/08/2025)',
                    'nama_pemohon' => 'Ustadz Muhammad Hasan',
                    'penggunaan' => 'TPQ & Balai Pengajian',
                ],
            ]);

        $this->assertDatabaseHas('lwp_laporan_bpn', [
            'no_berkas' => null,
            'nama_pemohon' => 'Ustadz Muhammad Hasan',
            'penggunaan' => 'TPQ & Balai Pengajian',
        ]);
    }

    public function test_guest_and_non_admin_cannot_access_lwp_laporan_bpn()
    {
        $this->get(route('lwp.laporan-bpn.index'))
            ->assertRedirect(route('lwp.login'));

        $moderator = $this->createLwpUser(31, 'mod_bpn');
        $this->actingAs($moderator, 'lwp')
            ->get(route('lwp.laporan-bpn.index'))
            ->assertStatus(403);

        $this->actingAs($moderator, 'lwp')
            ->get(route('lwp.laporan-bpn.export', ['format' => 'excel']))
            ->assertStatus(403);
    }

    public function test_lwp_admin_can_view_filter_export_and_delete_laporan_bpn()
    {
        $entry = LaporanBpn::create([
            'no_berkas' => '888/2025',
            'tgl_terima_kantah' => '2025-05-10',
            'nama_pemohon' => 'KH. Mahmud',
            'provinsi_id' => '35',
            'provinsi' => 'JAWA TIMUR',
            'kabupaten_id' => '35.15',
            'kabupaten' => 'KAB. SIDOARJO',
            'kecamatan_id' => '35.15.04',
            'kecamatan' => 'GEDANGAN',
            'kelurahan_id' => '35.15.04.2001',
            'kelurahan' => 'KEBOANSIKEP',
            'luas' => 420.50,
            'penggunaan' => 'MADRASAH',
        ]);

        $admin = $this->createLwpUser(9, 'admin_bpn');

        $this->actingAs($admin, 'lwp')
            ->get(route('lwp.laporan-bpn.index'))
            ->assertStatus(200)
            ->assertSee('888/2025')
            ->assertSee('KH. Mahmud')
            ->assertSee('KEBOANSIKEP');

        // AJAX filter
        $this->actingAs($admin, 'lwp')
            ->get(route('lwp.laporan-bpn.index', ['search' => 'Mahmud']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        // Export Excel
        $this->actingAs($admin, 'lwp')
            ->get(route('lwp.laporan-bpn.export', ['format' => 'excel']))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        // Export PDF
        $this->actingAs($admin, 'lwp')
            ->get(route('lwp.laporan-bpn.export', ['format' => 'pdf', 'kabupaten_id' => '35.15']))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');

        // Delete via AJAX
        $this->actingAs($admin, 'lwp')
            ->deleteJson(route('lwp.laporan-bpn.destroy', $entry->id))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('lwp_laporan_bpn', ['id' => $entry->id]);
    }

    public function test_main_admin_can_view_export_and_delete_laporan_bpn()
    {
        $entry = LaporanBpn::create([
            'no_berkas' => '999/2025',
            'nama_pemohon' => 'H. Solihin',
            'provinsi_id' => '35',
            'provinsi' => 'JAWA TIMUR',
            'kabupaten_id' => '35.15',
            'kabupaten' => 'KAB. SIDOARJO',
            'kecamatan_id' => '35.15.04',
            'kecamatan' => 'GEDANGAN',
            'kelurahan_id' => '35.15.04.2001',
            'kelurahan' => 'KEBOANSIKEP',
            'luas' => 600,
            'penggunaan' => 'MASJID',
        ]);

        $mainAdmin = User::factory()->create(['role' => 'ADMIN']);

        $this->actingAs($mainAdmin)
            ->get(route('admin.laporan-bpn.index'))
            ->assertStatus(200)
            ->assertSee('999/2025')
            ->assertSee('H. Solihin');

        $this->actingAs($mainAdmin)
            ->get(route('admin.laporan-bpn.export', ['format' => 'excel']))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($mainAdmin)
            ->get(route('admin.laporan-bpn.export', ['format' => 'pdf']))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($mainAdmin)
            ->delete(route('admin.laporan-bpn.destroy', $entry))
            ->assertRedirect(route('admin.laporan-bpn.index'));

        $this->assertDatabaseMissing('lwp_laporan_bpn', ['id' => $entry->id]);
    }
}
