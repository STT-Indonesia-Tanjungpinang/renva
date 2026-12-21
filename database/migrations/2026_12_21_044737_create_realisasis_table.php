<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rencana_kerja_id')->constrained('rencana_kerjas')->cascadeOnDelete();
            $table->foreignId('periode_id')->constrained('periodes')->restrictOnDelete();
            $table->decimal('realisasi_fisik', 15, 2)->default(0);
            $table->decimal('persen_capaian', 8, 2)->default(0);
            $table->decimal('realisasi_anggaran', 18, 2)->default(0);
            $table->decimal('persen_serapan', 8, 2)->default(0);
            $table->string('status_fisik')->nullable();
            $table->string('status_serapan')->nullable();
            $table->string('status')->default('draft');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['rencana_kerja_id', 'periode_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisasis');
    }
};
