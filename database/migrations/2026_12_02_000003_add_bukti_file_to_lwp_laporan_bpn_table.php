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
        Schema::table('lwp_laporan_bpn', function (Blueprint $table) {
            $table->string('file_bukti_path', 255)->nullable()->after('penggunaan');
            $table->string('file_bukti_original_name', 255)->nullable()->after('file_bukti_path');
            $table->string('file_bukti_mime', 100)->nullable()->after('file_bukti_original_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lwp_laporan_bpn', function (Blueprint $table) {
            $table->dropColumn(['file_bukti_path', 'file_bukti_original_name', 'file_bukti_mime']);
        });
    }
};
