# RENVA

Sistem Informasi Rencana dan Evaluasi. Produk white-label untuk perencanaan, penganggaran, dan evaluasi rencana kerja institusi.

Tidak ada tahun, nama institusi, warna, atau isi perencanaan yang di-hardcode. Semua itu diisi tiap institusi melalui Pengaturan dan Master Data.

Alur perencanaan: RIP menyimpan visi, misi, roadmap, sasaran, indikator, strategi, dan proyeksi keuangan. Renstra 5 tahunan mewarisi struktur itu, lalu Program → Kegiatan → Sub Kegiatan dipakai untuk RKAT tahunan. Katalog indikator dan klasifikasi urusan dikelola terpisah agar bisa dipakai ulang.

## Stack

- Laravel 13, PHP 8.3+
- Inertia.js 3 + Vue 3 + TypeScript
- PrimeVue 4 (tema Aura)
- Tailwind CSS + `tailwindcss-primeui`
- Laravel Fortify
- Spatie Laravel Permission

## Setup

1. Salin environment dan sesuaikan database:

```bash
cp .env.example .env
```

Default lokal memakai MariaDB/MySQL di `127.0.0.1:3307`, database `renva`, user `root`, password kosong. Ubah jika server Anda berbeda.

Pastikan perintah `php` menunjuk ke PHP 8.3+. Di mesin yang masih memakai PHP 8.2 sebagai default, gunakan `php83` atau letakkan PHP 8.3 di depan `PATH`.

2. Install dependensi, migrasi, dan seeder produksi:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run dev
```

Atau jalankan server aplikasi:

```bash
php artisan serve
```

3. Masuk dengan akun produksi:

- Email: `admin@renva.test`
- Kata sandi: `password`

Ganti kata sandi setelah instalasi. ProductionSeeder hanya membuat role, satu super-admin, dan satu baris institusi placeholder. Tidak ada data perencanaan.

## Demo

`DemoSeeder` disiapkan sebagai pintu data contoh, tetapi belum diisi sampai file matriks perencanaan dilampirkan:

```bash
php artisan db:seed --class=DemoSeeder
```

## Peran

- `super-admin`: pengaturan institusi, master data, pengguna
- `pimpinan`, `spmi`, `spi`: monitoring lintas unit
- `unit`: data unit sendiri
- `yayasan`: baca laporan institusi

## Pengujian

```bash
php artisan test
```

Pengujian memakai database `renva_testing` di host/port yang sama. Buat database itu sebelum menjalankan tes.
