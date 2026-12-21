<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_unit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('peran')->default('utama');
            $table->timestamps();

            $table->unique(['program_id', 'unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_unit');
    }
};
