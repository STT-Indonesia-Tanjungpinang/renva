<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('realisasis') && Schema::hasColumn('realisasis', 'rencana_kerja_id')) {
            $this->dropForeignIfExists('realisasis', 'rencana_kerja_id');
            $this->dropIndexIfExists('realisasis', 'realisasis_rencana_kerja_id_periode_id_unique');
        }

        if (Schema::hasTable('rencana_kerjas') && ! Schema::hasTable('sub_kegiatans')) {
            Schema::rename('rencana_kerjas', 'sub_kegiatans');
        }

        if (Schema::hasColumn('sub_kegiatans', 'program_id')) {
            $this->dropForeignIfExists('sub_kegiatans', 'program_id');
            Schema::table('sub_kegiatans', function (Blueprint $table) {
                $table->dropColumn('program_id');
            });
        }

        if (! Schema::hasColumn('sub_kegiatans', 'kegiatan_id')) {
            Schema::table('sub_kegiatans', function (Blueprint $table) {
                $table->foreignId('kegiatan_id')->after('institution_id')->constrained('kegiatans')->cascadeOnDelete();
            });
        }

        if (Schema::hasColumn('sub_kegiatans', 'deskripsi_kegiatan') && ! Schema::hasColumn('sub_kegiatans', 'nama')) {
            Schema::table('sub_kegiatans', function (Blueprint $table) {
                $table->renameColumn('deskripsi_kegiatan', 'nama');
            });
        }

        if (Schema::hasColumn('realisasis', 'rencana_kerja_id') && ! Schema::hasColumn('realisasis', 'sub_kegiatan_id')) {
            Schema::table('realisasis', function (Blueprint $table) {
                $table->renameColumn('rencana_kerja_id', 'sub_kegiatan_id');
            });
        }

        if (Schema::hasColumn('realisasis', 'sub_kegiatan_id')) {
            $this->dropForeignIfExists('realisasis', 'sub_kegiatan_id');
            Schema::table('realisasis', function (Blueprint $table) {
                $table->foreign('sub_kegiatan_id')->references('id')->on('sub_kegiatans')->cascadeOnDelete();
            });
            $this->dropIndexIfExists('realisasis', 'realisasis_sub_kegiatan_id_periode_id_unique');
            Schema::table('realisasis', function (Blueprint $table) {
                $table->unique(['sub_kegiatan_id', 'periode_id']);
            });
        }

        if (! Schema::hasTable('rincians')) {
            Schema::create('rincians', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sub_kegiatan_id')->constrained('sub_kegiatans')->cascadeOnDelete();
                $table->string('kode');
                $table->string('nama');
                $table->decimal('nominal', 18, 2)->default(0);
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('sub_rincians')) {
            Schema::create('sub_rincians', function (Blueprint $table) {
                $table->id();
                $table->foreignId('rincian_id')->constrained('rincians')->cascadeOnDelete();
                $table->string('kode');
                $table->string('nama');
                $table->decimal('nominal', 18, 2)->default(0);
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_rincians');
        Schema::dropIfExists('rincians');

        if (Schema::hasColumn('realisasis', 'sub_kegiatan_id')) {
            $this->dropForeignIfExists('realisasis', 'sub_kegiatan_id');
            $this->dropIndexIfExists('realisasis', 'realisasis_sub_kegiatan_id_periode_id_unique');
            Schema::table('realisasis', function (Blueprint $table) {
                $table->renameColumn('sub_kegiatan_id', 'rencana_kerja_id');
            });
        }

        if (Schema::hasTable('sub_kegiatans')) {
            if (Schema::hasColumn('sub_kegiatans', 'kegiatan_id')) {
                Schema::table('sub_kegiatans', function (Blueprint $table) {
                    $table->dropConstrainedForeignId('kegiatan_id');
                });
            }

            if (! Schema::hasColumn('sub_kegiatans', 'program_id')) {
                Schema::table('sub_kegiatans', function (Blueprint $table) {
                    $table->foreignId('program_id')->constrained('programs')->restrictOnDelete();
                });
            }

            if (Schema::hasColumn('sub_kegiatans', 'nama') && ! Schema::hasColumn('sub_kegiatans', 'deskripsi_kegiatan')) {
                Schema::table('sub_kegiatans', function (Blueprint $table) {
                    $table->renameColumn('nama', 'deskripsi_kegiatan');
                });
            }

            Schema::rename('sub_kegiatans', 'rencana_kerjas');
        }

        if (Schema::hasColumn('realisasis', 'rencana_kerja_id')) {
            Schema::table('realisasis', function (Blueprint $table) {
                $table->foreign('rencana_kerja_id')->references('id')->on('rencana_kerjas')->cascadeOnDelete();
                $table->unique(['rencana_kerja_id', 'periode_id']);
            });
        }
    }

    private function dropForeignIfExists(string $table, string $column): void
    {
        $database = Schema::getConnection()->getDatabaseName();
        $foreign = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', $database)
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', $column)
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->value('CONSTRAINT_NAME');

        if ($foreign) {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$foreign}`");
        }
    }

    private function dropIndexIfExists(string $table, string $index): void
    {
        $database = Schema::getConnection()->getDatabaseName();
        $exists = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', $database)
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $index)
            ->exists();

        if ($exists) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$index}`");
        }
    }
};
