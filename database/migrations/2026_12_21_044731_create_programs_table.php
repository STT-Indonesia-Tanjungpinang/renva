<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('renstra_id')->constrained('renstras')->cascadeOnDelete();
            $table->foreignId('tujuan_id')->nullable()->constrained('tujuans')->nullOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->string('urusan')->nullable();
            $table->string('bidang')->nullable();
            $table->boolean('is_penunjang')->default(false);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['renstra_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
