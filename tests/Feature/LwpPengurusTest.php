<?php

namespace Tests\Feature;

use App\Models\LwpPengurus;
use App\Models\LwpUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LwpPengurusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Share the SQLite in-memory connection with mysql_no_prefix
        $defaultConnection = DB::connection();
        app('db')->extend('mysql_no_prefix', function () use ($defaultConnection) {
            return $defaultConnection;
        });

        // Create wk_user table in-memory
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

        // Create mc_pcnu table in-memory
        if (!Schema::hasTable('mc_pcnu')) {
            Schema::create('mc_pcnu', function ($table) {
                $table->increments('ID_PCNU');
                $table->string('KODE_PCNU', 20);
                $table->string('NAMA_PCNU', 150);
                $table->string('WEBSITE')->nullable();
                $table->string('IG')->nullable();
                $table->string('TW')->nullable();
                $table->string('FB')->nullable();
            });
        }

        DB::table('mc_pcnu')->insert([
            ['ID_PCNU' => 25, 'KODE_PCNU' => '35.22', 'NAMA_PCNU' => 'PCNU BOJONEGORO'],
            ['ID_PCNU' => 42, 'KODE_PCNU' => '35.78', 'NAMA_PCNU' => 'PCNU SURABAYA'],
            ['ID_PCNU' => 47, 'KODE_PCNU' => '35.24', 'NAMA_PCNU' => 'PCNU BABAT'],
        ]);
    }

    private function createLwpUser(int $level, string $username = 'admin_lwp'): LwpUser
    {
        return LwpUser::create([
            'NAMA_USER' => 'Pengurus Test ' . $level,
            'USERNAME_USER' => $username,
            'EMAIL_USER' => $username . '@example.com',
            'PASSWORD_USER' => sha1('secret'),
            'LEVEL' => $level,
            'KODE_LOKASI' => '35',
            'ISDEL' => 0,
        ]);
    }

    public function test_public_can_access_lwp_pengurus_form()
    {
        $response = $this->get(route('lwp-pengurus.form'));

        $response->assertStatus(200);
        $response->assertSee('Pendataan Pengurus LWP');
        $response->assertSee('LWP PCNU SURABAYA');
        $response->assertSee('LWP PCNU BOJONEGORO');
        $response->assertSee('LWP PCNU BABAT');
    }

    public function test_ajax_submission_fails_validation_when_empty()
    {
        $response = $this->postJson(route('lwp-pengurus.store'), []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'pcnu_id',
            'nama_ketua',
            'nama_sekretaris',
            'hp_ketua',
            'hp_sekretaris',
            'file_sk',
        ]);
    }

    public function test_ajax_submission_rejects_non_pdf_file()
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->create('sk.jpg', 100, 'image/jpeg');

        $response = $this->postJson(route('lwp-pengurus.store'), [
            'pcnu_id' => 42,
            'nama_ketua' => 'KH. Ahmad Fauzi',
            'nama_sekretaris' => 'M. Ridwan',
            'hp_ketua' => '081234567890',
            'hp_sekretaris' => '082345678901',
            'file_sk' => $image,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['file_sk']);
    }

    public function test_public_can_submit_valid_lwp_pengurus_via_ajax()
    {
        Storage::fake('public');

        $pdf = UploadedFile::fake()->create('SK_LWP_Surabaya_2026.pdf', 512, 'application/pdf');

        $response = $this->postJson(route('lwp-pengurus.store'), [
            'pcnu_id' => 42,
            'nama_ketua' => 'KH. Ahmad Fauzi',
            'nama_sekretaris' => 'M. Ridwan',
            'hp_ketua' => '081234567890',
            'hp_sekretaris' => '082345678901',
            'file_sk' => $pdf,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'nama_lwp_pcnu' => 'LWP PCNU SURABAYA',
                    'nama_ketua' => 'KH. Ahmad Fauzi',
                    'nama_sekretaris' => 'M. Ridwan',
                    'hp_ketua' => '081234567890',
                    'hp_sekretaris' => '082345678901',
                    'file_sk_original_name' => 'SK_LWP_Surabaya_2026.pdf',
                ],
            ]);

        $this->assertDatabaseHas('lwp_pengurus', [
            'pcnu_id' => 42,
            'kode_pcnu' => '35.78',
            'nama_pcnu' => 'PCNU SURABAYA',
            'nama_ketua' => 'KH. Ahmad Fauzi',
            'nama_sekretaris' => 'M. Ridwan',
            'hp_ketua' => '081234567890',
            'hp_sekretaris' => '082345678901',
        ]);

        $record = LwpPengurus::first();
        Storage::disk('public')->assertExists($record->file_sk_path);
    }

    public function test_guest_and_non_admin_cannot_access_lwp_admin_pengurus_list()
    {
        $this->get(route('lwp.pengurus-lwp.index'))
            ->assertRedirect(route('lwp.login'));

        $moderator = $this->createLwpUser(31, 'mod_pwnu');
        $this->actingAs($moderator, 'lwp')
            ->get(route('lwp.pengurus-lwp.index'))
            ->assertStatus(403);
    }

    public function test_lwp_admin_can_view_filter_download_and_delete_entries()
    {
        Storage::fake('public');

        $pdfPath = UploadedFile::fake()->create('sk_bojonegoro.pdf', 256, 'application/pdf')
            ->storeAs('sk-pengurus-lwp', 'sk_bojonegoro.pdf', 'public');

        $entry = LwpPengurus::create([
            'pcnu_id' => 25,
            'kode_pcnu' => '35.22',
            'nama_pcnu' => 'PCNU BOJONEGORO',
            'nama_ketua' => 'H. Abdul Karim',
            'nama_sekretaris' => 'Syaiful Huda',
            'hp_ketua' => '081111222333',
            'hp_sekretaris' => '085555666777',
            'file_sk_path' => $pdfPath,
            'file_sk_original_name' => 'sk_bojonegoro.pdf',
        ]);

        $admin = $this->createLwpUser(9, 'admin_app');

        // View index
        $this->actingAs($admin, 'lwp')
            ->get(route('lwp.pengurus-lwp.index'))
            ->assertStatus(200)
            ->assertSee('LWP PCNU BOJONEGORO')
            ->assertSee('H. Abdul Karim')
            ->assertSee('Syaiful Huda')
            ->assertSee('pdfPreviewDialog')
            ->assertSee('data-preview-pdf');

        // AJAX search filter
        $this->actingAs($admin, 'lwp')
            ->get(route('lwp.pengurus-lwp.index', ['search' => 'Karim']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        // View SK inline
        $this->actingAs($admin, 'lwp')
            ->get(route('lwp.pengurus-lwp.view-sk', $entry->id))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        // Download SK
        $this->actingAs($admin, 'lwp')
            ->get(route('lwp.pengurus-lwp.download-sk', $entry->id))
            ->assertStatus(200);

        // Delete via AJAX
        $this->actingAs($admin, 'lwp')
            ->deleteJson(route('lwp.pengurus-lwp.destroy', $entry->id))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('lwp_pengurus', ['id' => $entry->id]);
        Storage::disk('public')->assertMissing($pdfPath);
    }

    public function test_main_admin_dashboard_can_view_and_manage_lwp_pengurus()
    {
        Storage::fake('public');

        $pdfPath = UploadedFile::fake()->create('sk_babat.pdf', 200, 'application/pdf')
            ->storeAs('sk-pengurus-lwp', 'sk_babat.pdf', 'public');

        $entry = LwpPengurus::create([
            'pcnu_id' => 47,
            'kode_pcnu' => '35.24',
            'nama_pcnu' => 'PCNU BABAT',
            'nama_ketua' => 'KH. Zainuddin',
            'nama_sekretaris' => 'Ahmad Rifai',
            'hp_ketua' => '081333444555',
            'hp_sekretaris' => '081666777888',
            'file_sk_path' => $pdfPath,
            'file_sk_original_name' => 'sk_babat.pdf',
        ]);

        $admin = User::factory()->create(['role' => 'ADMIN']);

        $this->actingAs($admin)
            ->get(route('admin.pengurus-lwp.index'))
            ->assertStatus(200)
            ->assertSee('LWP PCNU BABAT')
            ->assertSee('KH. Zainuddin')
            ->assertSee('Ahmad Rifai');

        $this->actingAs($admin)
            ->get(route('admin.pengurus-lwp.download-sk', $entry))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->delete(route('admin.pengurus-lwp.destroy', $entry))
            ->assertRedirect(route('admin.pengurus-lwp.index'));

        $this->assertDatabaseMissing('lwp_pengurus', ['id' => $entry->id]);
        Storage::disk('public')->assertMissing($pdfPath);
    }

    public function test_non_admin_lwp_cannot_export()
    {
        $moderator = $this->createLwpUser(31, 'mod_export');
        $this->actingAs($moderator, 'lwp')
            ->get(route('lwp.pengurus-lwp.export', ['format' => 'excel']))
            ->assertStatus(403);
    }

    public function test_lwp_admin_can_export_excel_and_pdf()
    {
        LwpPengurus::create([
            'pcnu_id' => 42,
            'kode_pcnu' => '35.78',
            'nama_pcnu' => 'PCNU SURABAYA',
            'nama_ketua' => 'KH. Ahmad Fauzi',
            'nama_sekretaris' => 'M. Ridwan',
            'hp_ketua' => '081234567890',
            'hp_sekretaris' => '082345678901',
            'file_sk_path' => 'sk-pengurus-lwp/sk_sby.pdf',
            'file_sk_original_name' => 'SK_Surabaya.pdf',
        ]);

        $lwpAdmin = $this->createLwpUser(9, 'admin_export');
        $this->actingAs($lwpAdmin, 'lwp')
            ->get(route('lwp.pengurus-lwp.export', ['format' => 'excel']))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($lwpAdmin, 'lwp')
            ->get(route('lwp.pengurus-lwp.export', ['format' => 'pdf', 'pcnu_id' => 42]))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_main_admin_can_export_excel_and_pdf()
    {
        LwpPengurus::create([
            'pcnu_id' => 42,
            'kode_pcnu' => '35.78',
            'nama_pcnu' => 'PCNU SURABAYA',
            'nama_ketua' => 'KH. Ahmad Fauzi',
            'nama_sekretaris' => 'M. Ridwan',
            'hp_ketua' => '081234567890',
            'hp_sekretaris' => '082345678901',
            'file_sk_path' => 'sk-pengurus-lwp/sk_sby.pdf',
            'file_sk_original_name' => 'SK_Surabaya.pdf',
        ]);

        $mainAdmin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($mainAdmin)
            ->get(route('admin.pengurus-lwp.export', ['format' => 'excel']))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($mainAdmin)
            ->get(route('admin.pengurus-lwp.export', ['format' => 'pdf']))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
