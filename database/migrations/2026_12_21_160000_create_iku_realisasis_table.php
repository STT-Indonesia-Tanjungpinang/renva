<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iku_realisasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sasaran_indikator_id')->constrained('sasaran_indikator')->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->decimal('nilai_numerik', 15, 2)->nullable();
            $table->string('nilai_teks')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['sasaran_indikator_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iku_realisasis');
    }
};
