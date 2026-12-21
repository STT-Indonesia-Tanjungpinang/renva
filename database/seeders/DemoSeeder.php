<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Data contoh institusi, diturunkan dari dokumen RIP STT Indonesia Tanjung
     * Pinang 2026-2045 (rip_2026-2045.pdf). Baru mengisi katalog Indikator
     * Kinerja dari Tabel 4.4 — Misi/Tujuan/Sasaran/Program/target per periode
     * dari dokumen yang sama belum diisi di sini, menyusul setelah struktur
     * Rip/Renstra untuk institusi ini dibuat.
     */
    public function run(): void
    {
        $this->call(IkuRipSeeder::class);
    }
}
