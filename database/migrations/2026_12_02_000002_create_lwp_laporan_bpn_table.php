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
        Schema::create('lwp_laporan_bpn', function (Blueprint $table) {
            $table->id();
            $table->string('no_berkas', 150)->nullable()->index();
            $table->date('tgl_terima_kantah')->nullable();
            $table->string('nama_pemohon', 150);
            $table->string('provinsi_id', 20)->index();
            $table->string('provinsi', 120);
            $table->string('kabupaten_id', 20)->index();
            $table->string('kabupaten', 120);
            $table->string('kecamatan_id', 20)->index();
            $table->string('kecamatan', 120);
            $table->string('kelurahan_id', 20)->index();
            $table->string('kelurahan', 120);
            $table->decimal('luas', 15, 2);
            $table->string('penggunaan', 150);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lwp_laporan_bpn');
    }
};
