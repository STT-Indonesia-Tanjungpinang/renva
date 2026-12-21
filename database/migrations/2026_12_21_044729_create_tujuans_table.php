<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tujuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('misi_id')->constrained('misis')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->timestamps();

            $table->unique(['misi_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tujuans');
    }
};
