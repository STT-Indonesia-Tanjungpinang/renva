<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ikus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tujuan_id')->constrained('tujuans')->cascadeOnDelete();
            $table->string('kode');
            $table->string('nama');
            $table->decimal('baseline', 15, 2)->nullable();
            $table->decimal('target', 15, 2)->nullable();
            $table->string('satuan')->nullable();
            $table->string('arah')->default('maximize');
            $table->timestamps();

            $table->unique(['tujuan_id', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ikus');
    }
};
