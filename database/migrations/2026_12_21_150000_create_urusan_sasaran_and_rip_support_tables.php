<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('urusans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['institution_id', 'kode']);
        });

        Schema::create('bidang_urusans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urusan_id')->constrained('urusans')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['urusan_id', 'kode']);
        });

        Schema::create('unit_bidang_urusan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('bidang_urusan_id')->constrained('bidang_urusans')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['unit_id', 'bidang_urusan_id']);
        });

        Schema::create('sasarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tujuan_id')->constrained('tujuans')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->timestamps();

            $table->unique(['tujuan_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sasarans');
        Schema::dropIfExists('unit_bidang_urusan');
        Schema::dropIfExists('bidang_urusans');
        Schema::dropIfExists('urusans');
    }
};
