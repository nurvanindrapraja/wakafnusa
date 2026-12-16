<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lwp_pengajuan_bpn', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan', 40)->unique();
            $table->string('jenis_tanah', 50)->index();
            $table->boolean('wakaf_sebagian')->default(false);
            $table->boolean('memuat_catatan_izin')->default(false);

            // Identitas pemohon & aset wakaf
            $table->string('nama_pemohon', 150);
            $table->string('no_hp', 40);
            $table->string('nama_wakif', 150);
            $table->string('nama_nazhir', 150)->nullable();
            $table->decimal('luas', 15, 2);
            $table->string('penggunaan', 150);

            // Lokasi bidang tanah
            $table->string('provinsi_id', 20)->index();
            $table->string('provinsi', 120);
            $table->string('kabupaten_id', 20)->index();
            $table->string('kabupaten', 120);
            $table->string('kecamatan_id', 20)->index();
            $table->string('kecamatan', 120);
            $table->string('kelurahan_id', 20)->index();
            $table->string('kelurahan', 120);
            $table->text('alamat');

            // Dokumen persyaratan yang diunggah (key => metadata file)
            $table->json('dokumen_files')->nullable();
            $table->text('catatan')->nullable();

            // Status verifikasi admin
            $table->string('status', 30)->default('MENUNGGU_VERIFIKASI')->index();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lwp_pengajuan_bpn');
    }
};
