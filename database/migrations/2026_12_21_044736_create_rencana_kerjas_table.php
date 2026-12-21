<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rencana_kerjas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('program_id')->constrained('programs')->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();
            $table->foreignId('sumber_dana_id')->nullable()->constrained('sumber_danas')->nullOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->text('deskripsi_kegiatan');
            $table->string('indikator');
            $table->decimal('target', 15, 2);
            $table->decimal('volume', 15, 2)->nullable();
            $table->string('satuan')->nullable();
            $table->string('arah_indikator')->default('maximize');
            $table->decimal('anggaran_diajukan', 18, 2)->default(0);
            $table->decimal('anggaran_disetujui', 18, 2)->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rencana_kerjas');
    }
};
