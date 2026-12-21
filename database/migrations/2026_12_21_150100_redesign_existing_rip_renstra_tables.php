<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('rip_tahapans', 'tema')) {
            Schema::table('rip_tahapans', function (Blueprint $table) {
                $table->unsignedSmallInteger('tahun_mulai')->nullable()->after('rip_id');
                $table->unsignedSmallInteger('tahun_selesai')->nullable()->after('tahun_mulai');
                $table->string('tema')->nullable()->after('periode');
                $table->string('target_kelembagaan')->nullable()->after('tema');
            });
        }

        if (Schema::hasColumn('rip_tahapans', 'label')) {
            DB::table('rip_tahapans')->whereNull('tema')->update([
                'tema' => DB::raw('label'),
            ]);

            Schema::table('rip_tahapans', function (Blueprint $table) {
                $table->dropColumn('label');
            });
        }

        if (! Schema::hasColumn('renstras', 'rip_tahapan_id')) {
            Schema::table('renstras', function (Blueprint $table) {
                $table->foreignId('rip_tahapan_id')->nullable()->after('rip_id')->constrained('rip_tahapans')->nullOnDelete();
            });
        }

        if (Schema::hasColumn('misis', 'renstra_id')) {
            Schema::table('misis', function (Blueprint $table) {
                $table->dropForeign(['renstra_id']);
            });

            Schema::table('misis', function (Blueprint $table) {
                $table->dropUnique(['renstra_id', 'kode']);
                $table->dropColumn('renstra_id');
            });
        }

        if (! Schema::hasColumn('misis', 'rip_id')) {
            Schema::table('misis', function (Blueprint $table) {
                $table->foreignId('rip_id')->after('id')->constrained('rips')->cascadeOnDelete();
                $table->unique(['rip_id', 'kode']);
            });
        }

        if (Schema::hasColumn('ikus', 'tujuan_id')) {
            Schema::table('ikus', function (Blueprint $table) {
                $table->dropForeign(['tujuan_id']);
            });

            Schema::table('ikus', function (Blueprint $table) {
                $table->dropUnique(['tujuan_id', 'kode']);
                $table->dropColumn(['tujuan_id', 'baseline', 'target']);
            });
        }

        if (! Schema::hasColumn('ikus', 'institution_id')) {
            Schema::table('ikus', function (Blueprint $table) {
                $table->foreignId('institution_id')->after('id')->constrained('institutions')->cascadeOnDelete();
                $table->string('sumber')->default('internal')->after('nama');
                $table->string('referensi')->nullable()->after('sumber');
                $table->unique(['institution_id', 'kode']);
            });
        }

        if (Schema::hasColumn('units', 'bidang')) {
            Schema::table('units', function (Blueprint $table) {
                $table->dropColumn('bidang');
            });
        }

        if (Schema::hasColumn('programs', 'tujuan_id')) {
            Schema::table('programs', function (Blueprint $table) {
                $table->dropForeign(['tujuan_id']);
                $table->dropColumn(['tujuan_id', 'urusan', 'bidang', 'is_penunjang']);
            });
        }

        if (! Schema::hasColumn('programs', 'sasaran_id')) {
            Schema::table('programs', function (Blueprint $table) {
                $table->foreignId('sasaran_id')->after('renstra_id')->constrained('sasarans')->cascadeOnDelete();
                $table->foreignId('bidang_urusan_id')->after('sasaran_id')->constrained('bidang_urusans')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bidang_urusan_id');
            $table->dropConstrainedForeignId('sasaran_id');
            $table->foreignId('tujuan_id')->nullable()->constrained('tujuans')->nullOnDelete();
            $table->string('urusan')->nullable();
            $table->string('bidang')->nullable();
            $table->boolean('is_penunjang')->default(false);
        });

        Schema::table('units', function (Blueprint $table) {
            $table->string('bidang')->nullable();
        });

        Schema::table('ikus', function (Blueprint $table) {
            $table->dropUnique(['institution_id', 'kode']);
            $table->dropConstrainedForeignId('institution_id');
            $table->dropColumn(['sumber', 'referensi']);
            $table->foreignId('tujuan_id')->constrained('tujuans')->cascadeOnDelete();
            $table->decimal('baseline', 15, 2)->nullable();
            $table->decimal('target', 15, 2)->nullable();
            $table->unique(['tujuan_id', 'kode']);
        });

        Schema::table('misis', function (Blueprint $table) {
            $table->dropUnique(['rip_id', 'kode']);
            $table->dropConstrainedForeignId('rip_id');
            $table->foreignId('renstra_id')->constrained('renstras')->cascadeOnDelete();
            $table->unique(['renstra_id', 'kode']);
        });

        Schema::table('renstras', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rip_tahapan_id');
        });

        Schema::table('rip_tahapans', function (Blueprint $table) {
            $table->string('label')->nullable();
        });

        DB::table('rip_tahapans')->update([
            'label' => DB::raw('tema'),
        ]);

        Schema::table('rip_tahapans', function (Blueprint $table) {
            $table->dropColumn(['tahun_mulai', 'tahun_selesai', 'tema', 'target_kelembagaan']);
        });
    }
};
