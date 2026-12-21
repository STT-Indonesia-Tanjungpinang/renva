<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\Iku;
use Illuminate\Database\Seeder;

class IkuSeeder extends Seeder
{
    /**
     * 8 Indikator Kinerja Utama Perguruan Tinggi (Kepmendikbudristek No. 754/P/2020),
     * dipakai sebagai katalog indikator bawaan yang bisa dipasang ke Sasaran RIP/Renstra
     * mana pun. Idempoten: aman dijalankan berkali-kali (updateOrCreate per kode).
     */
    public function run(): void
    {
        $institution = Institution::query()->first();

        if (! $institution) {
            $this->command?->warn('IkuSeeder dilewati: belum ada Institution. Jalankan ProductionSeeder dulu.');

            return;
        }

        $referensi = 'Kepmendikbudristek No. 754/P/2020 tentang Indikator Kinerja Utama Perguruan Tinggi Negeri dan Lembaga Layanan Pendidikan Tinggi di Lingkungan Kementerian Pendidikan dan Kebudayaan';

        $indikators = [
            [
                'kode' => 'IKU-1',
                'nama' => 'Lulusan Mendapat Pekerjaan yang Layak',
                'satuan' => '%',
            ],
            [
                'kode' => 'IKU-2',
                'nama' => 'Mahasiswa Mendapat Pengalaman di Luar Kampus',
                'satuan' => '%',
            ],
            [
                'kode' => 'IKU-3',
                'nama' => 'Dosen Berkegiatan di Luar Kampus',
                'satuan' => '%',
            ],
            [
                'kode' => 'IKU-4',
                'nama' => 'Praktisi Mengajar di Dalam Kampus',
                'satuan' => '%',
            ],
            [
                'kode' => 'IKU-5',
                'nama' => 'Hasil Kerja Dosen Digunakan oleh Masyarakat atau Mendapat Rekognisi Internasional',
                'satuan' => '%',
            ],
            [
                'kode' => 'IKU-6',
                'nama' => 'Program Studi Bekerja Sama dengan Mitra Kelas Dunia',
                'satuan' => '%',
            ],
            [
                'kode' => 'IKU-7',
                'nama' => 'Kelas yang Kolaboratif dan Partisipatif',
                'satuan' => '%',
            ],
            [
                'kode' => 'IKU-8',
                'nama' => 'Program Studi Berstandar Internasional',
                'satuan' => '%',
            ],
        ];

        foreach ($indikators as $indikator) {
            Iku::query()->updateOrCreate(
                [
                    'institution_id' => $institution->id,
                    'kode' => $indikator['kode'],
                ],
                [
                    'nama' => $indikator['nama'],
                    'satuan' => $indikator['satuan'],
                    'arah' => 'maximize',
                    'sumber' => 'iku_dikti',
                    'referensi' => $referensi,
                ],
            );
        }

        $this->command?->info('IkuSeeder: 8 IKU Dikti tersimpan untuk institusi '.($institution->singkatan ?? $institution->id).'.');
    }
}
