<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sasaran_indikator', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sasaran_id')->constrained('sasarans')->cascadeOnDelete();
            $table->foreignId('iku_id')->constrained('ikus')->cascadeOnDelete();
            $table->text('definisi_operasional')->nullable();
            $table->timestamps();

            $table->unique(['sasaran_id', 'iku_id']);
        });

        Schema::create('iku_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sasaran_indikator_id')->constrained('sasaran_indikator')->cascadeOnDelete();
            $table->foreignId('rip_tahapan_id')->constrained('rip_tahapans')->cascadeOnDelete();
            $table->decimal('nilai_numerik', 15, 2)->nullable();
            $table->string('nilai_teks')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['sasaran_indikator_id', 'rip_tahapan_id']);
        });

        Schema::create('rip_tahapan_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rip_tahapan_id')->constrained('rip_tahapans')->cascadeOnDelete();
            $table->foreignId('tujuan_id')->constrained('tujuans')->cascadeOnDelete();
            $table->text('milestone');
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->timestamps();
        });

        Schema::create('strategis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('misi_id')->constrained('misis')->cascadeOnDelete();
            $table->string('kode');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['misi_id', 'kode']);
        });

        Schema::create('arah_kebijakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rip_id')->constrained('rips')->cascadeOnDelete();
            $table->foreignId('misi_id')->nullable()->constrained('misis')->nullOnDelete();
            $table->string('kode');
            $table->string('judul');
            $table->text('isi')->nullable();
            $table->timestamps();

            $table->unique(['rip_id', 'kode']);
        });

        Schema::create('arah_kebijakan_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arah_kebijakan_id')->constrained('arah_kebijakans')->cascadeOnDelete();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['arah_kebijakan_id', 'program_id']);
        });

        Schema::create('rip_proyeksi_pendapatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rip_id')->constrained('rips')->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun_checkpoint');
            $table->unsignedInteger('mahasiswa_aktif')->default(0);
            $table->decimal('ukt_per_semester', 15, 2)->default(0);
            $table->decimal('ukt_tahunan_per_mhs', 15, 2)->default(0);
            $table->decimal('pendapatan_ukt', 18, 2)->default(0);
            $table->decimal('persen_non_ukt', 5, 2)->default(0);
            $table->decimal('pendapatan_non_ukt', 18, 2)->default(0);
            $table->decimal('total_pendapatan', 18, 2)->default(0);
            $table->timestamps();

            $table->unique(['rip_id', 'tahun_checkpoint']);
        });

        Schema::create('rip_sumber_dana_proyeksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rip_id')->constrained('rips')->cascadeOnDelete();
            $table->foreignId('sumber_dana_id')->constrained('sumber_danas')->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun_checkpoint');
            $table->decimal('persen', 5, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['rip_id', 'sumber_dana_id', 'tahun_checkpoint'], 'rip_sumber_dana_checkpoint_unique');
        });

        Schema::create('rip_alokasi_anggarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rip_id')->constrained('rips')->cascadeOnDelete();
            $table->string('komponen');
            $table->unsignedSmallInteger('tahun_checkpoint');
            $table->decimal('persen', 5, 2)->default(0);
            $table->decimal('nominal', 18, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['rip_id', 'komponen', 'tahun_checkpoint']);
        });

        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['program_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
        Schema::dropIfExists('rip_alokasi_anggarans');
        Schema::dropIfExists('rip_sumber_dana_proyeksis');
        Schema::dropIfExists('rip_proyeksi_pendapatans');
        Schema::dropIfExists('arah_kebijakan_program');
        Schema::dropIfExists('arah_kebijakans');
        Schema::dropIfExists('strategis');
        Schema::dropIfExists('rip_tahapan_milestones');
        Schema::dropIfExists('iku_targets');
        Schema::dropIfExists('sasaran_indikator');
    }
};
