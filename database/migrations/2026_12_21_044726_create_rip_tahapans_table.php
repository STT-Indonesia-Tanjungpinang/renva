<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rip_tahapans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rip_id')->constrained('rips')->cascadeOnDelete();
            $table->string('periode');
            $table->string('label');
            $table->string('status')->default('rencana');
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rip_tahapans');
    }
};
