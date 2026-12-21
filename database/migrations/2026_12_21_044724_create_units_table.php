<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->string('bidang')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('units')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['institution_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
