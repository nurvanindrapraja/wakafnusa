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
        Schema::create('lwp_pengurus', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('pcnu_id')->nullable()->index();
            $table->string('kode_pcnu', 20)->nullable()->index();
            $table->string('nama_pcnu', 150);
            $table->string('nama_ketua', 150);
            $table->string('nama_sekretaris', 150);
            $table->string('hp_ketua', 30);
            $table->string('hp_sekretaris', 30);
            $table->string('file_sk_path', 255);
            $table->string('file_sk_original_name', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lwp_pengurus');
    }
};
