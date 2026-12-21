<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable();
            $table->string('singkatan')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('website')->nullable();
            $table->string('warna_primary', 7)->default('#1E3A5F');
            $table->string('warna_secondary', 7)->default('#0F766E');
            $table->string('warna_accent', 7)->default('#C9A227');
            $table->unsignedSmallInteger('tahun_anggaran_aktif')->nullable();
            $table->unsignedTinyInteger('fisik_tercapai')->default(85);
            $table->unsignedTinyInteger('fisik_on_track')->default(70);
            $table->unsignedTinyInteger('fisik_perhatian')->default(55);
            $table->unsignedTinyInteger('serapan_baik')->default(90);
            $table->unsignedTinyInteger('serapan_cukup')->default(75);
            $table->string('label_program_penunjang')->default('Penunjang Urusan Institusi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
