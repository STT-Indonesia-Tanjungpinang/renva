<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->foreignId('rip_aktif_id')->nullable()->after('tahun_anggaran_aktif')->constrained('rips')->nullOnDelete();
            $table->foreignId('renstra_aktif_id')->nullable()->after('rip_aktif_id')->constrained('renstras')->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('unit_id')->references('id')->on('units')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
        });

        Schema::table('institutions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rip_aktif_id');
            $table->dropConstrainedForeignId('renstra_aktif_id');
        });
    }
};
