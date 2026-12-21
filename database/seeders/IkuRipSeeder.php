<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\Iku;
use Illuminate\Database\Seeder;

class IkuRipSeeder extends Seeder
{
    /**
     * Katalog Indikator Kinerja yang dipakai di Tabel 4.4 "Tujuan, Sasaran
     * Strategis, dan Indikator Kinerja Utama (IKU) 2026-2045" pada dokumen
     * RIP STT Indonesia Tanjung Pinang. Ini hanya mengisi katalog `ikus`
     * (sumber = internal, referensi menunjuk ke Sasaran asalnya di Tabel 4.4)
     * -- BUKAN mengisi Misi/Tujuan/Sasaran/target per periode, itu langkah
     * terpisah setelah struktur Rip/Renstra untuk institusi ini disiapkan.
     * Idempoten: aman dijalankan berkali-kali (updateOrCreate per kode).
     */
    public function run(): void
    {
        $institution = Institution::query()->first();

        if (! $institution) {
            $this->command?->warn('IkuRipSeeder dilewati: belum ada Institution. Jalankan ProductionSeeder dulu.');

            return;
        }

        // [kode, nama, satuan, arah, kode sasaran di Tabel 4.4]
        $indikators = [
            // Tujuan 1 (Misi 1) — Tata Kelola
            ['RIP-1.1', 'Jumlah Subsistem Informasi yang Terintegrasi', 'sub sistem', 'maximize', '1.1'],
            ['RIP-1.2', 'Persentase Standar SPMI yang Terimplementasi Penuh', '%', 'maximize', '1.2'],
            ['RIP-1.3', 'Peringkat Akreditasi Institusi', 'Peringkat', 'maximize', '1.3'],
            ['RIP-1.4', 'Status Sertifikasi Sistem Manajemen Mutu', 'Status', 'maximize', '1.4'],
            ['RIP-1.5', 'Skor Indeks Transparansi dan Akuntabilitas', 'Skor (1-100)', 'maximize', '1.5'],
            ['RIP-1.6', 'Skor Implementasi Good University Governance (GUG)', 'Skor (1-5)', 'maximize', '1.6'],
            ['RIP-1.7', 'Status Sistem Pengawasan Internal', 'Status', 'maximize', '1.7'],

            // Tujuan 2 (Misi 2) — Pendidikan Berkualitas
            ['RIP-2.1A', 'Jumlah Program Studi dan Fakultas Aktif Jenjang S-1', 'prodi', 'maximize', '2.1'],
            ['RIP-2.1B', 'Jumlah Program Studi Aktif Jenjang S-2', 'prodi', 'maximize', '2.1'],
            ['RIP-2.1C', 'Jumlah Program Studi Aktif Jenjang S-3', 'prodi', 'maximize', '2.1'],
            ['RIP-2.2A', 'Persentase Prodi Terakreditasi Unggul/Baik Sekali', '%', 'maximize', '2.2'],
            ['RIP-2.2B', 'Persentase Prodi Tersertifikasi Asia/Internasional', '%', 'maximize', '2.2'],
            ['RIP-2.3', 'Persentase RPS Berbasis OBE dan Student-Centered', '%', 'maximize', '2.3'],
            ['RIP-2.4', 'Persentase Mata Kuliah dengan Pembelajaran Berbasis Teknologi', '%', 'maximize', '2.4'],
            ['RIP-2.5', 'Skor Kecukupan Sumber Daya Pembelajaran', 'Skor (1-5)', 'maximize', '2.5'],
            ['RIP-2.6', 'Jumlah Bidang Keunggulan/Konsentrasi yang Teridentifikasi Jelas', 'Bidang', 'maximize', '2.6'],
            ['RIP-2.7', 'Jumlah Mata Kuliah dengan Keterlibatan Praktisi Industri', 'Matkul', 'maximize', '2.7'],
            ['RIP-2.8', 'Jumlah Mata Kuliah dengan International Classroom', 'Matkul', 'maximize', '2.8'],

            // Tujuan 3 (Misi 2) — Lulusan Kompeten & Berdaya Saing Global
            ['RIP-3.1', 'Masa Tunggu Lulusan Mendapat Pekerjaan Pertama', 'Bulan', 'minimize', '3.1'],
            ['RIP-3.2', 'Persentase Kesesuaian Bidang Kerja', '%', 'maximize', '3.2'],
            ['RIP-3.3', 'Persentase Lulusan dengan Sertifikasi Kompetensi/Profesi', '%', 'maximize', '3.3'],
            ['RIP-3.4', 'Jumlah Prestasi Mahasiswa Tingkat Nasional/Internasional', 'Prestasi', 'maximize', '3.4'],
            ['RIP-3.5', 'IPK Rata-rata Lulusan', 'Nilai', 'maximize', '3.5'],
            ['RIP-3.6', 'Jumlah Mahasiswa Aktif (Student Body)', 'Mahasiswa', 'maximize', '3.6'],

            // Tujuan 4 (Misi 2) — Pengakuan Internasional Kualitas Pendidikan
            ['RIP-4.1', 'Jumlah Program Studi Terakreditasi Internasional', 'Prodi', 'maximize', '4.1'],
            ['RIP-4.2', 'Ranking Webometrics', 'Ranking', 'minimize', '4.2'],
            ['RIP-4.3', 'Status Partisipasi QS/THE Rankings', 'Status', 'maximize', '4.3'],
            ['RIP-4.4', 'Jumlah Program Dual Degree/Joint Degree Aktif', 'Program', 'maximize', '4.4'],
            ['RIP-4.5', 'Persentase Lulusan yang Bekerja/Studi di Luar Negeri', '%', 'maximize', '4.5'],
            ['RIP-4.6', 'Jumlah Mata Kuliah dengan International Standard', 'Matkul', 'maximize', '4.6'],
            ['RIP-4.7', 'Jumlah Dosen dengan Gelar dari Universitas Luar Negeri', 'Orang', 'maximize', '4.7'],
            ['RIP-4.8', 'Jumlah Program International Classroom per Tahun', 'Program', 'maximize', '4.8'],
            ['RIP-4.9', 'Jumlah Keanggotaan Asosiasi Internasional', 'Keanggotaan', 'maximize', '4.9'],

            // Tujuan 5 (Misi 3) — Kapasitas & Produktivitas Penelitian
            ['RIP-5.1', 'Jumlah Penelitian Dosen per Tahun', 'Judul', 'maximize', '5.1'],
            ['RIP-5.2', 'Jumlah Hibah Penelitian Eksternal per Tahun', 'Hibah', 'maximize', '5.2'],
            ['RIP-5.3', 'Jumlah Publikasi Nasional Terakreditasi per Tahun', 'Artikel', 'maximize', '5.3'],
            ['RIP-5.4', 'Jumlah Publikasi Terindeks Scopus/WoS per Tahun', 'Artikel', 'maximize', '5.4'],
            ['RIP-5.5', 'Status Cluster Penelitian', 'Cluster', 'maximize', '5.5'],
            ['RIP-5.6', 'Jumlah Kelompok Riset Aktif', 'Kelompok', 'maximize', '5.6'],

            // Tujuan 6 (Misi 3) — Inovasi & Produk Unggulan
            ['RIP-6.1', 'Jumlah HKI Terdaftar per Tahun', 'HKI', 'maximize', '6.1'],
            ['RIP-6.2', 'Jumlah Riset Center/Pusat Studi', 'Pusat', 'maximize', '6.2'],
            ['RIP-6.3', 'Jumlah Produk Unggulan Teridentifikasi', 'Produk', 'maximize', '6.3'],
            ['RIP-6.4', 'Jumlah Produk dengan TKT ≥7', 'Produk', 'maximize', '6.4'],
            ['RIP-6.5', 'Jumlah Spin-off Company', 'Perusahaan', 'maximize', '6.5'],
            ['RIP-6.6', 'Pendapatan dari Inovasi dan Lisensi', 'Juta Rp', 'maximize', '6.6'],
            ['RIP-6.7', 'Jumlah Penelitian Kolaboratif Nasional/Internasional', 'Penelitian', 'maximize', '6.7'],

            // Tujuan 7 (Misi 4) — Pengabdian kepada Masyarakat
            ['RIP-7.1', 'Jumlah Kegiatan PKM per Tahun', 'Kegiatan', 'maximize', '7.1'],
            ['RIP-7.2', 'Jumlah Mitra Binaan Berkelanjutan', 'Mitra', 'maximize', '7.2'],
            ['RIP-7.3', 'Persentase PKM Berbasis Teknologi Terapan', '%', 'maximize', '7.3'],

            // Tujuan 8 (Misi 4) — Kontribusi pada SDGs
            ['RIP-8.1', 'Jumlah Program Literasi/Pendidikan untuk Masyarakat', 'Program', 'maximize', '8.1'],
            ['RIP-8.2', 'Jumlah Teknologi/Inovasi Diterapkan untuk Industri/Masyarakat', 'Teknologi', 'maximize', '8.2'],
            ['RIP-8.3', 'Jumlah Program Konservasi/Pemanfaatan Laut Berkelanjutan', 'Program', 'maximize', '8.3'],
            ['RIP-8.4', 'Ranking/Skor UI GreenMetric', 'Ranking', 'minimize', '8.4'],
            ['RIP-8.5', 'Jumlah Program yang Terkait SDGs', 'Program', 'maximize', '8.5'],

            // Tujuan 9 (Misi 5) — Jejaring Kemitraan
            ['RIP-9.1', 'Jumlah MoU/PKS Aktif', 'MoU/PKS', 'maximize', '9.1'],
            ['RIP-9.2', 'Jumlah Kerjasama Internasional Aktif', 'Kerjasama', 'maximize', '9.2'],
            ['RIP-9.3', 'Jumlah Mahasiswa/Dosen dalam Program Pertukaran', 'Orang', 'maximize', '9.3'],
            ['RIP-9.4', 'Jumlah Penelitian Kolaboratif', 'Penelitian', 'maximize', '9.4'],
            ['RIP-9.5', 'Persentase Mahasiswa yang Mengikuti MBKM', '%', 'maximize', '9.5'],

            // Tujuan 10 (Misi 5) — Partnership Strategis
            ['RIP-10.1', 'Jumlah Kerjasama dengan Industri Produktif', 'Industri', 'maximize', '10.1'],
            ['RIP-10.2', 'Jumlah Program Joint/Dual Degree', 'Program', 'maximize', '10.2'],
            ['RIP-10.3', 'Jumlah Visiting Professor/Scholar per Tahun', 'Orang', 'maximize', '10.3'],
            ['RIP-10.4', 'Jumlah International Conference yang Diselenggarakan', 'Konferensi', 'maximize', '10.4'],

            // Tujuan 11 (Misi 6) — Transformasi Kelembagaan
            ['RIP-11.1', 'Status Kelembagaan', 'Status', 'maximize', '11.1'],
            ['RIP-11.2', 'Jumlah Fakultas yang Terbentuk', 'Fakultas', 'maximize', '11.2'],
            ['RIP-11.3', 'Jumlah Program Studi Aktif', 'Prodi', 'maximize', '11.3'],

            // Tujuan 12 (Misi 6) — Pengelolaan SDM
            ['RIP-12.1', 'Jumlah Dosen Tetap', 'Orang', 'maximize', '12.1'],
            ['RIP-12.2', 'Persentase Dosen Berkualifikasi S3', '%', 'maximize', '12.2'],
            ['RIP-12.3', 'Jumlah Dosen Guru Besar', 'Orang', 'maximize', '12.3'],
            ['RIP-12.4', 'Jumlah Dosen Lektor Kepala', 'Orang', 'maximize', '12.4'],
            ['RIP-12.5', 'Persentase Dosen dengan Sertifikasi Profesi/Kompetensi', '%', 'maximize', '12.5'],
            ['RIP-12.6', 'Jumlah Tenaga Kependidikan', 'Orang', 'maximize', '12.6'],
            ['RIP-12.7', 'Persentase Tendik Bersertifikat Kompetensi', '%', 'maximize', '12.7'],

            // Tujuan 13 (Misi 6) — Sarana dan Prasarana
            ['RIP-13.1', 'Luas Lahan Kampus', 'm²', 'maximize', '13.1'],
            ['RIP-13.2', 'Luas Bangunan Kampus', 'm²', 'maximize', '13.2'],
            ['RIP-13.3', 'Jumlah Ruang Kelas', 'Ruang', 'maximize', '13.3'],
            ['RIP-13.4', 'Jumlah Laboratorium Modern', 'Lab', 'maximize', '13.4'],
            ['RIP-13.5', 'Jumlah Koleksi Perpustakaan (Fisik + Digital)', 'Koleksi', 'maximize', '13.5'],
            ['RIP-13.6', 'Kecepatan Bandwidth Internet', 'Mbps/Gbps', 'maximize', '13.6'],

            // Tujuan 14 (Misi 6) — Kemandirian Keuangan
            ['RIP-14.1', 'Persentase Pendapatan Non-SPP', '%', 'maximize', '14.1'],
            ['RIP-14.2', 'Nilai Endowment Fund', 'Miliar Rp', 'maximize', '14.2'],
            ['RIP-14.3', 'Persentase Alokasi Anggaran untuk Riset', '%', 'maximize', '14.3'],
            ['RIP-14.4', 'Pendapatan dari Business Development', 'Juta Rp', 'maximize', '14.4'],
        ];

        foreach ($indikators as [$kode, $nama, $satuan, $arah, $sasaranKode]) {
            Iku::query()->updateOrCreate(
                [
                    'institution_id' => $institution->id,
                    'kode' => $kode,
                ],
                [
                    'nama' => $nama,
                    'satuan' => $satuan,
                    'arah' => $arah,
                    'sumber' => 'internal',
                    'referensi' => "RIP 2026-2045, Tabel 4.4 \u{2014} Sasaran {$sasaranKode}",
                ],
            );
        }

        $this->command?->info('IkuRipSeeder: '.count($indikators)." indikator Tabel 4.4 RIP tersimpan untuk institusi {$institution->id}.");
    }
}
