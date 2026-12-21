# Redesain Struktur Data & Alur Program — Modul RIP/Renstra

Sumber: `rip_2026-2045.pdf` — Rencana Induk Pengembangan (RIP) STT Indonesia
Tanjung Pinang, Periode 2026–2045 (112 halaman PDF, 104 halaman tercetak).

Dokumen ini ditulis untuk **Cursor** (atau siapa pun yang mengeksekusi kode).
Isinya: (1) apa yang salah pada desain tabel yang sudah ada, (2) rancangan
tabel baru/ubahan, (3) rancangan alur/halaman aplikasi, (4) urutan eksekusi.

---

## 1. Ringkasan masalah pada desain saat ini

Skema yang sudah ada (`rips`, `rip_tahapans`, `renstras`, `misis`, `tujuans`,
`ikus`, `programs`, dst.) mengikuti pola RENSTRA/RENJA pemerintahan yang umum,
tapi **terlalu dangkal** untuk menampung isi dokumen RIP 20 tahun ini. Temuan
konkret (tabel lama ↔ tabel/bab di dokumen):

1. **Misi menempel ke `Renstra`, bukan ke `Rip`.**
   `misis.renstra_id` → setiap kali membuat Renstra 5 tahun baru (4x selama
   2026–2045), ke-6 Misi institusi harus diinput ulang dari nol — padahal di
   dokumen, Visi & Misi (Bab II.2 / Bab IV.1–4.2) **tetap sama selama 20
   tahun**, hanya Tujuan/Sasaran/IKU-nya yang punya target berbeda per
   periode. Ini sumber duplikasi data & salah-ketik paling besar.

2. **Tidak ada layer "Sasaran".**
   Dokumen (Tabel 4.4 "Tujuan, Sasaran Strategis, dan IKU") punya hierarki
   `Misi → Tujuan → Sasaran → Indikator (IKU)`. Skema saat ini langsung
   `Tujuan → Iku` (lompat satu level), jadi struktur "1.1, 1.2, 1.3 ..."
   (Sasaran di bawah Tujuan 1) tidak punya tempat.

3. **IKU dirancang sebagai anak tunggal satu Tujuan, bukan katalog mandiri.**
   *(Masukan tambahan dari pengguna.)* `ikus.tujuan_id` memaksa satu
   indikator hanya boleh "dimiliki" satu Tujuan. Padahal indikator kinerja
   nyatanya **berasal dari berbagai sumber** — ada yang murni internal, ada
   yang mengikuti 8 IKU Dikti/Kemdikbud, standar SPMI, atau syarat BAN-PT —
   dan satu indikator yang sama (mis. "Skor SINTA", "Jumlah publikasi
   internasional") bisa dipakai untuk mengukur lebih dari satu Sasaran, atau
   dipakai ulang lintas periode/lintas Renstra. Kalau tetap jadi anak
   tunggal, definisinya harus diduplikasi setiap kali dipakai di konteks
   lain. **Perbaikan:** Iku dijadikan tabel master mandiri (tidak FK ke
   Sasaran/Tujuan sama sekali), dihubungkan ke Sasaran lewat tabel pivot
   `sasaran_indikator` — lihat §3.2.

4. **`ikus.baseline` / `ikus.target` cuma satu angka.**
   Tabel 4.4 punya **kondisi awal (2025) + target untuk 4 periode**
   (2026-2030, 2031-2035, 2036-2040, 2041-2045) — total 5 titik waktu per
   IKU, dan nilainya spesifik untuk pasangan (indikator, Sasaran) tertentu,
   bukan nilai global milik indikatornya sendiri. Skema saat ini cuma bisa
   nyimpen 1 baseline + 1 target per baris `ikus`, tidak bisa
   merepresentasikan progres 20 tahun. Banyak target juga **bukan angka**
   (mis. "ISO 9001 tercapai", "Terakreditasi Unggul") — kolom `decimal`
   tidak cukup.

5. **Tidak ada entitas "Strategi" dan "Arah Kebijakan".**
   Tabel 4.5 ("Keterkaitan Visi, Misi, Tujuan, Sasaran, Strategi, Arah
   Kebijakan") dan Tabel 5.1 ("Pemetaan Arah Kebijakan dan Program
   Pengembangan") adalah jantung Bab IV–V: Strategi (mis. "Strategi 6.1:
   Transformasi Kelembagaan yang Terencana") dan Arah Kebijakan (mis.
   "Kebijakan Bidang Tata Kelola dan Penjaminan Mutu") adalah entitas
   bernama dengan deskripsi sendiri, dan **satu Arah Kebijakan bisa dipetakan
   ke banyak Program** (relasi many-to-many eksplisit). Skema saat ini tidak
   punya tabel untuk keduanya — `programs.tujuan_id` cuma link longgar,
   tidak merepresentasikan rantai Strategi→Kebijakan→Program dari dokumen.

6. **`rip_tahapans` terlalu tipis untuk jadi "Roadmap" (Tabel 4.3).**
   Tabel 4.3 sebenarnya adalah matriks: kolom = periode (Baseline 2025,
   2026-2030 "Penguatan Fondasi", 2031-2035 "Pengakuan Nasional", 2036-2040
   "Daya Saing Regional", 2041-2045 "Keunggulan Global"), baris = bidang
   (Tata Kelola, Pendidikan, Riset, Pengabdian, Kerjasama, ...), isi sel =
   daftar milestone. Skema saat ini cuma `periode` (string bebas) + `label`
   + `status` + `urutan` — tidak ada tahun_mulai/tahun_selesai numerik, tidak
   ada target transformasi kelembagaan (STT→Institut 2030→Universitas 2040),
   dan tidak ada tempat untuk daftar milestone per bidang.

7. **Tidak ada tabel untuk proyeksi keuangan 20 tahun (Bab VI).**
   Tabel 6.1–6.5 (proyeksi pendapatan UKT & non-UKT, komposisi sumber
   pendanaan, alokasi anggaran per komponen) adalah perencanaan **makro**
   per checkpoint 5 tahunan (2025/2030/2035/2040/2045) — beda level dengan
   `rencana_kerjas`/`realisasis` yang **mikro** (per program, per unit, per
   tahun, operasional). Keduanya perlu ada, tidak saling menggantikan.

8. **SWOT (Bab III) dan siklus Monev (Bab VII) hanya narasi, tidak
   terstruktur** — ini prioritas rendah (lihat §3.7), opsional untuk fase
   berikutnya.

9. **`programs` tidak punya klasifikasi baku, dan tidak ada level Kegiatan/
   Sub Kegiatan/Rincian di bawahnya.**
   *(Masukan tambahan dari pengguna, mengikuti pola RPJMD/SIPD:
   `Urusan → Bidang Urusan → Program → Kegiatan → Sub Kegiatan → Rincian →
   Sub Rincian`.)* Saat ini `programs.urusan` dan `programs.bidang` cuma
   kolom string bebas (rawan typo, tidak bisa dipakai untuk pelaporan
   terklasifikasi), dan `programs.is_penunjang` cuma boolean lepas padahal
   semestinya jadi bagian dari klasifikasi Urusan yang sama. Di bawah
   Program, aplikasi langsung lompat ke `rencana_kerjas` (operasional
   tahunan) tanpa level "Kegiatan" (pengelompokan resmi di bawah Program)
   maupun "Rincian/Sub Rincian" (breakdown anggaran per akun belanja/item).
   Unit Kerja juga belum terhubung secara eksplisit (M:M) ke klasifikasi
   Urusan/Bidang Urusan — lihat §3.5.

---

## 2. Prinsip redesain

```
Rip (dokumen induk 20 tahun)
 ├─ Visi, Misi (6 misi) ........... TETAP, dipakai bersama semua periode
 ├─ RipTahapan (5 titik: baseline 2025 + 4 periode 5 tahunan)
 │   └─ RipTahapanMilestone (isi sel matriks Tabel 4.3, per bidang/Tujuan)
 ├─ Misi → Tujuan → Sasaran
 ├─ Iku (katalog indikator MANDIRI, tidak terikat Sasaran/Tujuan manapun;
 │        punya kolom `sumber`: internal/IKU Dikti/SPMI/BAN-PT/eksternal)
 │   └─ (pivot) SasaranIndikator — Sasaran ⇄ Iku
 │        └─ IkuTarget (nilai per RipTahapan/periode, milik pasangan
 │                       Sasaran+Iku ini, bukan milik Iku sendirian)
 ├─ Misi → Strategi (Tabel 4.5 kolom "Strategi", naratif — bukan parent Program)
 ├─ ArahKebijakan (Tabel 4.5 kolom "Arah Kebijakan", naratif — bukan parent Program)
 │   └─ (pivot, hanya untuk jejak/Tabel 5.1) ArahKebijakan ⇄ Program
 ├─ RipProyeksiPendapatan (Tabel 6.1 & 6.2, per checkpoint tahun)
 ├─ RipSumberDanaProyeksi (Tabel 6.3, per checkpoint tahun)
 └─ RipAlokasiAnggaran (Tabel 6.4 & 6.5, per checkpoint tahun)

Institution (konsep RPJMD/SIPD, lintas Rip/Renstra — lihat §3.5)
 ├─ Urusan (2 baris: Tridharma / Penunjang)
 │   └─ BidangUrusan (8 baris, mengikuti 8 bidang Bab V)
 │        └─ (pivot M:M) Unit ⇄ BidangUrusan
 │        └─ Program  ◄─────────────────┐  (bidang_urusan_id, klasifikasi)
 │                                        │
Renstra (irisan operasional 5 tahun dari satu RipTahapan)      │
 ├─ TIDAK lagi mendefinisikan Misi sendiri — hanya referensi ke Rip induk
 ├─ Program  ◄── Sasaran (1 Sasaran bisa punya banyak Program) ┘
 │   └─ Kegiatan (pengelompokan resmi, tanpa indikator/anggaran sendiri)
 │        └─ SubKegiatan (dulu "RencanaKerja": tahunan, per unit, indikator+anggaran)
 │             ├─ Rincian → SubRincian (breakdown anggaran per akun/item — pagu saja)
 │             └─ Realisasi → Rtl (TIDAK BERUBAH, tetap di level SubKegiatan)
```

Aturan inti: **Rip = sumber kebenaran untuk Visi/Misi/Roadmap/Target jangka
panjang/Proyeksi keuangan makro.** Renstra 5 tahun hanya mewarisi dan
mengoperasionalkan sebagian dari itu lewat Program/Kegiatan/SubKegiatan
tahunan — tidak mendefinisikan ulang apa pun di level strategis. **Program
punya satu parent struktural: Sasaran** (konvensi RPJMD Tujuan→Sasaran→
Program) — Strategi & Arah Kebijakan tetap ada sebagai entitas (Tabel 4.5)
tapi sifatnya naratif/dokumentatif, dipetakan ke Program lewat pivot
terpisah untuk jejak (Tabel 5.1), bukan jadi parent struktural.

---

## 3. Spesifikasi tabel

### 3.1 Tabel yang DIUBAH

**`rips`** — tambah kolom:
- `misi_pengantar` tidak perlu; cukup field yang sudah ada (`nama`, `visi`,
  `tahun_mulai`, `tahun_selesai`). Tidak ada perubahan struktural, hanya jadi
  pemilik baru untuk `misis`, `rip_tahapans` yang lebih kaya, dan 3 tabel
  proyeksi keuangan baru.

**`misis`** — pindahkan kepemilikan:
- **Hapus** `renstra_id`, **tambah** `rip_id` (FK ke `rips`, cascade delete).
- `unique(['rip_id', 'kode'])` menggantikan `unique(['renstra_id','kode'])`.
- Efek: Misi dibuat **sekali per Rip**, dipakai oleh semua Renstra 5 tahun di
  bawahnya.

**`tujuans`** — tidak berubah struktur (`misi_id`, `kode`, `nama`), tapi
sekarang implisit berlaku untuk seluruh 20 tahun (bukan per-Renstra), karena
`misi_id` kini menunjuk ke Misi yang sudah di-root ke Rip.

**`ikus`** — jadikan katalog indikator mandiri (master data per institusi),
bukan anak dari Tujuan:
- **Hapus** `tujuan_id` sepenuhnya — IKU **tidak** menunjuk ke Tujuan/Sasaran
  manapun secara langsung. Keterkaitan ke Sasaran dipindah ke pivot
  `sasaran_indikator` (§3.2) supaya satu IKU bisa dipakai di banyak Sasaran,
  banyak Program, bahkan lintas Renstra/periode tanpa duplikasi definisi.
- **Tambah** `institution_id` (FK `institutions`, cascade) — pakai trait
  `BelongsToInstitution` yang sudah dipakai `Unit`/`SumberDana`, supaya tiap
  institusi punya katalog indikatornya sendiri dan bisa dipakai ulang di
  seluruh Rip/Renstra milik institusi itu, tidak terikat satu Rip saja.
- **Tambah** `sumber` (string: `internal`, `iku_dikti`, `spmi`, `ban_pt`,
  `eksternal_lain`) — asal/rujukan indikator, sesuai masukan bahwa indikator
  "bisa dari berbagai sumber".
- **Tambah** `referensi` (string, nullable) — nomor/nama dokumen rujukan
  kalau indikatornya mengikuti standar eksternal (mis. "Permendikbud No...
  tentang 8 IKU Perguruan Tinggi").
- **Hapus** `baseline` dan `target` (decimal) — nilainya tidak lagi melekat
  ke indikator itu sendiri, tapi ke pasangan (Sasaran, Iku) lewat
  `iku_targets` (§3.2), karena target yang sama bisa berbeda nilai kalau
  indikator dipakai di Sasaran yang berbeda.
- Kolom `satuan`, `arah`, `kode`, `nama` tetap — ini properti intrinsik
  indikator (mis. satuan "sub sistem", arah "maximize") yang memang sama di
  manapun indikator ini dipakai.
- `definisi_operasional` **tidak** ditaruh di sini (lihat §3.2) karena
  definisi operasionalnya bisa sedikit berbeda tergantung konteks Sasaran
  yang diukur.

**`programs`** — ganti parent & klasifikasi (ikut konvensi RPJMD, lihat §3.5):
- **Hapus** `tujuan_id` → **tambah** `sasaran_id` (FK `sasarans`, cascade,
  wajib diisi). Ini satu-satunya parent struktural Program (Tujuan/Strategi/
  Arah Kebijakan dicapai lewat `sasaran → tujuan → misi`, bukan FK langsung
  di Program).
- **Hapus** `urusan` (string) dan `bidang` (string) dan `is_penunjang`
  (boolean) → **tambah** `bidang_urusan_id` (FK `bidang_urusans`, cascade,
  wajib diisi). "Tridharma/Penunjang" didapat transitif lewat
  `bidang_urusan → urusan`, tidak perlu kolom terpisah lagi di `programs`.
- Kolom `institution_id`, `renstra_id`, `kode`, `nama`, `keterangan` tetap.
- Keterkaitan Program ke Arah Kebijakan (Tabel 5.1) tetap lewat pivot
  `arah_kebijakan_program` (§3.4) — ini pemetaan jejak/dokumentasi, bukan FK
  struktural, jadi boleh many-to-many tanpa mengubah `sasaran_id` di atas.

**`rip_tahapans`** (ini yang jadi representasi Tabel 4.3 "Roadmap") — tambah:
- `tahun_mulai` (`unsignedSmallInteger`), `tahun_selesai` (`unsignedSmallInteger`,
  nullable untuk baris baseline yang cuma 1 tahun: 2025).
- `tema` (string) — judul periode, mis. "Penguatan Fondasi" (pisah dari
  `label` yang sudah ada, atau rename `label` jadi `tema` — pilih salah satu,
  jangan dua kolom yang isinya sama).
- `target_kelembagaan` (string, nullable) — mis. `"STT"`, `"Institut"`,
  `"Universitas"` — representasi transformasi STT→Institut(2030)→Universitas(2040).
- `status` — tambahkan opsi `'selesai'` pada validasi `Rule::in` (saat ini
  cuma `aktif`/`rencana`), karena periode 2026-2030 dkk akan benar-benar
  selesai seiring waktu.

### 3.2 Tabel BARU — hierarki Sasaran, katalog IKU mandiri & target per periode

**`sasarans`**
```
id, tujuan_id (FK tujuans, cascade), kode, nama, timestamps
unique(tujuan_id, kode)
```
Representasi baris "1.1, 1.2, 1.3 ..." di Tabel 4.4.

**`sasaran_indikator`** (pivot Sasaran ⇄ Iku — "indikator ini dipakai untuk
mengukur sasaran itu")
```
id, sasaran_id (FK sasarans, cascade), iku_id (FK ikus, cascade),
definisi_operasional (text, nullable)  -- override definisi untuk konteks Sasaran ini;
                                        -- kalau null, pakai definisi umum dari Iku (kalau ada)
timestamps
unique(sasaran_id, iku_id)
```
Kolom "Indikator Tujuan/Sasaran" + "Definisi Operasional" di Tabel 4.4
dipetakan ke baris pivot ini, bukan ke `ikus` langsung — supaya katalog
`ikus` tetap generik dan bisa dipakai ulang, sementara detail yang spesifik
untuk konteks Sasaran tertentu (definisi operasional) tetap bisa dicatat.
Pivot ini juga yang jadi target `program_iku`-style mapping kalau nanti IKU
yang sama dipakai langsung di Program tanpa lewat Sasaran — pakai pivot
`program_iku` yang sudah ada (tetap, lihat §3.8), tidak perlu diubah.

**`iku_targets`** (nilai per titik waktu, milik pasangan Sasaran+Iku)
```
id, sasaran_indikator_id (FK sasaran_indikator, cascade),
rip_tahapan_id (FK rip_tahapans, cascade),
nilai_numerik (decimal 15,2 nullable),
nilai_teks (string nullable)     -- untuk target kualitatif ("ISO 9001 tercapai")
keterangan (text nullable),
timestamps
unique(sasaran_indikator_id, rip_tahapan_id)
```
Satu baris = satu sel di Tabel 4.4 (kombinasi Sasaran × IKU × periode,
termasuk baris baseline 2025 — baca sebagai baris dengan `rip_tahapan_id`
yang menunjuk ke RipTahapan baseline). FK ke `sasaran_indikator_id` (bukan
langsung ke `iku_id`) karena nilai targetnya spesifik untuk kombinasi
Sasaran+Indikator itu, persis seperti sel di Tabel 4.4 — indikator yang
sama dipakai di Sasaran lain akan punya baris `sasaran_indikator` dan
`iku_targets` sendiri, tanpa menyentuh definisi `ikus` induknya.

### 3.3 Tabel BARU — Roadmap matriks (Tabel 4.3)

**`rip_tahapan_milestones`**
```
id, rip_tahapan_id (FK rip_tahapans, cascade),
tujuan_id (FK tujuans, cascade)   -- menentukan "baris" bidang di matriks
milestone (text), urutan (unsignedSmallInteger default 1),
timestamps
```
Satu baris = satu bullet point dalam satu sel matriks Tabel 4.3 (periode ×
bidang/Tujuan).

### 3.4 Tabel BARU — Strategi & Arah Kebijakan (Tabel 4.5 & 5.1)

**`strategis`**
```
id, misi_id (FK misis, cascade), kode (mis. "6.1"), judul, deskripsi (text),
timestamps
unique(misi_id, kode)
```

**`arah_kebijakans`**
```
id, rip_id (FK rips, cascade),
misi_id (FK misis, nullable, set null on delete)  -- jejak, 1 kebijakan bisa lintas-misi
kode, judul (mis. "Kebijakan Bidang Tata Kelola dan Penjaminan Mutu"),
isi (text, bullet list sebagai markdown/newline-separated),
timestamps
```
*(Di dokumen, 10 "Kebijakan Bidang ..." tidak selalu 1:1 dengan 1 Misi — ada
yang menaungi gabungan beberapa Misi, mis. "Transformasi Kelembagaan". Maka
`misi_id` nullable, bukan wajib.)*

**`arah_kebijakan_program`** (pivot, Tabel 5.1)
```
id, arah_kebijakan_id (FK arah_kebijakans, cascade),
program_id (FK programs, cascade), timestamps
unique(arah_kebijakan_id, program_id)
```

### 3.5 Tabel BARU — Urusan, Bidang Urusan & hierarki Program→Kegiatan→Sub Kegiatan→Rincian

*(Masukan tambahan dari pengguna, mengikuti pola RPJMD/SIPD:
`Urusan → Bidang Urusan → Program → Kegiatan → Sub Kegiatan → Rincian →
Sub Rincian`, dengan Unit Kerja M:M ke Urusan/Bidang Urusan, dan Program
ditarik 1:M dari Sasaran — lihat keputusan di §2.)*

**`urusans`**
```
id, institution_id (FK institutions, cascade), kode, nama,
keterangan (text, nullable), timestamps
unique(institution_id, kode)
```
Klasifikasi tertinggi: 2 baris per institusi — "Tridharma" dan "Penunjang"
— menggantikan kolom `programs.is_penunjang` (boolean) yang lama.

**`bidang_urusans`**
```
id, urusan_id (FK urusans, cascade), kode, nama,
keterangan (text, nullable), timestamps
unique(urusan_id, kode)
```
8 baris mengikuti pengelompokan Bab V dokumen: Pendidikan, Sumber Daya
Manusia, Penelitian & Inovasi, Pengabdian kepada Masyarakat, Kerja Sama &
Internasionalisasi, Sarana-Prasarana & Tata Kelola, Kemahasiswaan & Alumni,
Reputasi & Daya Saing — masing-masing diletakkan institusi di bawah Urusan
"Tridharma" atau "Penunjang" sesuai kebijakan internal saat seed data (bukan
aturan baku dari kode ini). Menggantikan kolom `programs.bidang` (string
bebas) yang lama.

**`unit_bidang_urusan`** (pivot M:M — "Unit Kerja ⇄ Urusan, Bidang Urusan"
di diagram)
```
id, unit_id (FK units, cascade), bidang_urusan_id (FK bidang_urusans, cascade),
timestamps
unique(unit_id, bidang_urusan_id)
```
Satu unit bisa terlibat di banyak Bidang Urusan (mis. LPPM di Penelitian +
Pengabdian), satu Bidang Urusan bisa dipegang banyak unit. Menggantikan
kolom `units.bidang` (string bebas) yang lama — lihat §3.8.

**`kegiatans`** (baru — level pengelompokan resmi di bawah Program)
```
id, program_id (FK programs, cascade), kode, nama,
keterangan (text, nullable), timestamps
unique(program_id, kode)
```
Murni folder/pengelompokan sesuai kodefikasi RPJMD. **Tidak** membawa
indikator/anggaran sendiri — itu tetap tercatat di level Sub Kegiatan di
bawah, supaya tidak ada dua tempat pencatatan target/anggaran yang sama.

**`rencana_kerjas` → upgrade jadi `sub_kegiatans`** (bukan tabel baru — ini
level "Sub Kegiatan" di diagram, rename + restrukturisasi):
- Rename tabel `rencana_kerjas` → `sub_kegiatans`, model `RencanaKerja` →
  `SubKegiatan`, beserta controller/route/referensi Vue-nya (**refactor
  penamaan menyeluruh** — lihat catatan risiko di §6).
- **Tambah** `kegiatan_id` (FK `kegiatans`, cascade) — Sub Kegiatan sekarang
  anak dari Kegiatan, bukan langsung anak Program.
- **Hapus** `program_id` — sudah redundan, Program dicapai lewat
  `kegiatan_id → program_id`.
- **Rename** `deskripsi_kegiatan` → `nama` (supaya tidak rancu dengan
  entitas "Kegiatan" yang sekarang jadi tabel tersendiri).
- Kolom lain (`unit_id`, `sumber_dana_id`, `tahun`, `indikator`, `target`,
  `volume`, `satuan`, `arah_indikator`, `anggaran_diajukan`,
  `anggaran_disetujui`, `status`) **tetap**, makna tidak berubah.

**`rincians`** (baru — breakdown anggaran per akun belanja di bawah Sub
Kegiatan)
```
id, sub_kegiatan_id (FK sub_kegiatans, cascade),
kode, nama (mis. "Belanja Pegawai", "Belanja Barang dan Jasa", "Belanja Modal"),
nominal (decimal 18,2), keterangan (text, nullable), timestamps
```

**`sub_rincians`** (baru — breakdown item di bawah Rincian)
```
id, rincian_id (FK rincians, cascade),
kode, nama (mis. "Honorarium Narasumber", "ATK"),
nominal (decimal 18,2), keterangan (text, nullable), timestamps
```

Catatan: realisasi tetap dicatat di level Sub Kegiatan seperti sekarang
(tabel `realisasis`, cuma FK-nya diganti nama dari `rencana_kerja_id` jadi
`sub_kegiatan_id` — tidak ada perubahan struktur/kolom lain). Rincian/Sub
Rincian untuk versi ini murni rencana/pagu per item (kolom `nominal`), belum
ada realisasi per item — itu perluasan terpisah kalau dibutuhkan nanti,
bukan bagian dari redesain ini.

### 3.6 Tabel BARU — Proyeksi keuangan makro (Bab VI)

Beda level dengan `sub_kegiatans`/`realisasis` (operasional tahunan per
program/unit) — ini proyeksi strategis per checkpoint 5 tahunan di level Rip.

**`rip_proyeksi_pendapatans`** (Tabel 6.1 + 6.2)
```
id, rip_id (FK rips, cascade),
tahun_checkpoint (unsignedSmallInteger: 2025/2030/2035/2040/2045),
mahasiswa_aktif (unsignedInteger),
ukt_per_semester (decimal 15,2), ukt_tahunan_per_mhs (decimal 15,2),
pendapatan_ukt (decimal 18,2),        -- dalam Rupiah penuh, bukan "miliar" supaya presisi
persen_non_ukt (decimal 5,2),
pendapatan_non_ukt (decimal 18,2),
total_pendapatan (decimal 18,2),
timestamps
unique(rip_id, tahun_checkpoint)
```

**`rip_sumber_dana_proyeksis`** (Tabel 6.3)
```
id, rip_id (FK rips, cascade),
sumber_dana_id (FK sumber_danas, cascade)   -- pakai master sumber_danas yang sudah ada
tahun_checkpoint (unsignedSmallInteger),
persen (decimal 5,2), keterangan (text nullable),
timestamps
unique(rip_id, sumber_dana_id, tahun_checkpoint)
```

**`rip_alokasi_anggarans`** (Tabel 6.4 + 6.5)
```
id, rip_id (FK rips, cascade),
komponen (string, mis. "SDM", "Penelitian & Inovasi", "Sarana & Prasarana"),
tahun_checkpoint (unsignedSmallInteger),
persen (decimal 5,2), nominal (decimal 18,2 nullable),
keterangan (text nullable),
timestamps
unique(rip_id, komponen, tahun_checkpoint)
```

### 3.7 Opsional / fase berikutnya (tidak mendesak)

- **`swot_items`**: `id, rip_id, kategori enum(strength,weakness,opportunity,threat), deskripsi (text), urutan`.
  Untuk Bab III supaya SWOT bisa diedit via UI, bukan cuma narasi statis.
- Siklus Monev (Tabel 7.1–7.3) sifatnya SOP/jadwal tetap, bukan data
  transaksional per institusi — cukup didokumentasikan di halaman statis,
  tidak perlu tabel baru kecuali nanti mau melacak **pelaksanaan nyata**
  tiap siklus (mis. "AMI semester Juni 2027 sudah dilakukan?"). Kalau itu
  dibutuhkan nanti, baru tambah `monev_pelaksanaans` terpisah.

### 3.8 Tabel yang TIDAK berubah (atau cuma berubah nama kolom FK)

`institutions`, `sumber_danas`, `periodes`, `rtls`, `program_unit`,
`program_iku` — tidak berubah sama sekali.

`units` — struktur lain tidak berubah, **kecuali** kolom `bidang` (string
bebas) dihapus dan diganti pivot `unit_bidang_urusan` (§3.5).

`realisasis` — tidak berubah selain FK `rencana_kerja_id` di-rename jadi
`sub_kegiatan_id` mengikuti rename tabel induknya (§3.5). `rtls` tetap
menunjuk ke `realisasi_id` seperti sekarang, tidak terdampak.

`program_iku` tetap valid sebagai pivot Program↔Iku tanpa perubahan
struktur — justru sekarang lebih masuk akal, karena `ikus` sudah jadi
katalog mandiri sehingga satu indikator bisa langsung dipakai di Program
tanpa harus lewat Sasaran dulu.

---

## 4. Model Eloquent — perubahan relasi (ringkas, untuk Cursor)

- `Rip`: tambah `misis()`, `tahapans()` (sudah ada, perkaya dengan
  `milestones` nested), `proyeksiPendapatans()`, `sumberDanaProyeksis()`,
  `alokasiAnggarans()`. Hapus `renstras()->misis` chain lama kalau ada.
- `Renstra`: **hapus** `misis(): HasMany` (misi bukan lagi anak Renstra).
  Tambah accessor `misis()` yang delegasi ke `rip->misis()` kalau perlu
  ditampilkan di konteks Renstra.
- `Misi`: ganti `belongsTo(Renstra::class)` → `belongsTo(Rip::class)`.
  Tambah `strategis(): HasMany`.
- `Tujuan`: tambah `sasarans(): HasMany`.
- `Sasaran` (baru): `belongsTo(Tujuan::class)`,
  `belongsToMany(Iku::class, 'sasaran_indikator')->withPivot('definisi_operasional')`.
- `Iku`: **hapus** `belongsTo(Tujuan::class)` sepenuhnya (bukan diganti ke
  Sasaran — IKU tidak lagi punya parent tunggal). Pakai trait
  `BelongsToInstitution`. Tambah `sasarans(): BelongsToMany` (lewat
  `sasaran_indikator`), hapus cast `baseline`/`target`.
- `SasaranIndikator` (pivot model baru, pakai `using()` di relasi supaya
  bisa akses `targets()`): `belongsTo(Sasaran::class)`, `belongsTo(Iku::class)`,
  `hasMany(IkuTarget::class)`.
- `IkuTarget` (baru): `belongsTo(SasaranIndikator::class)`,
  `belongsTo(RipTahapan::class)`.
- `Strategi` (baru): `belongsTo(Misi::class)`.
- `ArahKebijakan` (baru): `belongsTo(Misi::class, nullable)`,
  `belongsToMany(Program::class, 'arah_kebijakan_program')`.
- `RipTahapan`: tambah `milestones(): HasMany`, `ikuTargets(): HasMany`.
- `RipTahapanMilestone` (baru): `belongsTo(RipTahapan::class)`,
  `belongsTo(Tujuan::class)`.
- `Urusan` (baru): pakai `BelongsToInstitution`, `hasMany(BidangUrusan::class)`.
- `BidangUrusan` (baru): `belongsTo(Urusan::class)`,
  `belongsToMany(Unit::class, 'unit_bidang_urusan')`,
  `hasMany(Program::class)`.
- `Unit`: **hapus** kolom/cast `bidang`. Tambah
  `bidangUrusans(): BelongsToMany` (lewat `unit_bidang_urusan`).
- `Sasaran`: tambah `programs(): HasMany`.
- `Program`: ganti `belongsTo(Tujuan::class)` → `belongsTo(Sasaran::class)`.
  Ganti `belongsTo` `urusan`/`bidang` string → `belongsTo(BidangUrusan::class)`.
  Hapus cast/fillable `is_penunjang`. Ganti `rencanaKerjas(): HasMany` →
  `kegiatans(): HasMany`. Tambah `arahKebijakans(): BelongsToMany` (tetap,
  untuk jejak Tabel 5.1 — bukan parent struktural).
- `Kegiatan` (baru): `belongsTo(Program::class)`,
  `hasMany(SubKegiatan::class)`.
- `RencanaKerja` → **rename jadi `SubKegiatan`**: ganti
  `belongsTo(Program::class)` → `belongsTo(Kegiatan::class)`. Relasi
  `unit()`, `sumberDana()`, `realisasis()` tetap, tanpa perubahan logika.
- `Realisasi`: ganti nama relasi `rencanaKerja()` → `subKegiatan()`
  (`belongsTo(SubKegiatan::class)`), FK kolom ikut rename (§3.5/§3.8).
- `Rincian` (baru): `belongsTo(SubKegiatan::class)`,
  `hasMany(SubRincian::class)`.
- `SubRincian` (baru): `belongsTo(Rincian::class)`.

---

## 5. Rancangan alur/halaman aplikasi ("program")

Ikuti struktur bab dokumen supaya data entry 1:1 dengan cara dokumen disusun
(memudahkan audit & regenerasi laporan RIP dari database nanti).

**Menu "Master Indikator Kinerja"** (baru, sejajar dengan menu master
`Unit`/`Sumber Dana` yang sudah ada — bukan di bawah RIP) — katalog `ikus`
per institusi: kode, nama, satuan, arah, sumber (internal/IKU Dikti/
SPMI/BAN-PT/lainnya), referensi. Dikelola terpisah supaya satu indikator
bisa dibuat sekali lalu dipasang ulang ke banyak Sasaran/Program/periode
tanpa duplikasi. Di sinilah institusi bisa mengimpor 8 IKU Dikti sebagai
baris awal kalau mau.

**Menu "Master Urusan & Bidang Urusan"** (baru, sejajar `Unit`/`Sumber
Dana`/`Master Indikator Kinerja`) — 1 halaman dengan 2 tingkat: kelola 2
baris Urusan (Tridharma/Penunjang), lalu di bawah tiap Urusan kelola Bidang
Urusan-nya (8 bidang Bab V). Halaman **Unit Kerja** yang sudah ada juga
diperbarui: form edit unit dapat multi-select Bidang Urusan (menggantikan
input teks `bidang` lama) untuk mengisi pivot `unit_bidang_urusan`.

**Menu "Rencana Induk Pengembangan (RIP)"** — level institusi, per periode 20
tahun. Tab di dalam satu RIP:
1. **Profil & Visi-Misi** — form Visi (text), daftar 6 Misi (CRUD sederhana).
2. **Roadmap 5 Tahunan** — tampilan matriks: baris = RipTahapan (baseline +
   4 periode), kolom = Tujuan/bidang; tiap sel bisa expand untuk kelola
   daftar milestone (`rip_tahapan_milestones`). Di sinilah
   `target_kelembagaan` per periode ditampilkan sebagai badge (STT→Institut
   →Universitas).
3. **Tujuan & Sasaran** — pohon Misi → Tujuan → Sasaran. Di tiap Sasaran, ada
   aksi "Pasang Indikator" yang membuka picker ke katalog Master Indikator
   (bisa pilih yang sudah ada atau buat baru dari sana), lalu untuk tiap
   indikator yang terpasang, isi target per 5 titik waktu (`iku_targets`)
   dalam bentuk tabel horizontal persis seperti Tabel 4.4 dokumen.
4. **Strategi & Arah Kebijakan** — daftar Strategi per Misi, daftar Arah
   Kebijakan, dan form mapping Arah Kebijakan ↔ Program (Tabel 5.1).
5. **Program Pengembangan** — daftar Program, tiap Program kini wajib pilih
   **Sasaran** (parent struktural) dan **Bidang Urusan** (klasifikasi), dan
   bisa ditandai terkait Arah Kebijakan mana saja (pivot, opsional/jejak).
   Di dalam tiap Program, kelola **Kegiatan** (folder), dan di dalam tiap
   Kegiatan kelola **Sub Kegiatan** (dulu halaman "Rencana Kerja" — field
   sama: unit, sumber dana, tahun, indikator, target, anggaran), lalu di
   dalam tiap Sub Kegiatan kelola **Rincian → Sub Rincian** (breakdown pagu
   per akun belanja/item).
6. **Proyeksi Keuangan** — 3 sub-tab: Proyeksi Pendapatan, Komposisi Sumber
   Dana, Alokasi Anggaran per Komponen — tiap sub-tab adalah tabel per
   checkpoint tahun (2025/2030/2035/2040/2045) yang bisa diedit inline.
7. *(opsional)* **SWOT** — 4 kolom (Strengths/Weaknesses/Opportunities/
   Threats) kalau §3.7 dikerjakan.

**Menu "Renstra" (5 tahun)** — tetap seperti sekarang secara UX, tapi:
- Form create Renstra **tidak lagi minta input Misi** — cukup pilih Rip
  induk + RipTahapan (periode) yang relevan, Misi otomatis ikut dari Rip.
- Halaman detail Renstra menampilkan Tujuan/Sasaran/IKU milik Rip induk,
  di-filter ke target periode yang sedang berjalan (ambil dari `iku_targets`
  yang `rip_tahapan_id`-nya cocok).
- Program → Kegiatan → Sub Kegiatan (dulu "RencanaKerja") → Realisasi → RTL
  — **logika operasionalnya tidak berubah sama sekali**, cuma Program
  sekarang lewat Sasaran (bukan Tujuan) dan ada 2 level baru (Kegiatan,
  Rincian/Sub Rincian) yang murni pengelompokan/breakdown tambahan.

---

## 6. Urutan eksekusi untuk Cursor

Proyek ini masih tahap awal (hanya ada 1 commit "Initial commit", semua
migrasi RIP/Renstra bertanggal sama — berarti baru scaffold, **belum ada
data produksi** untuk dijaga). Karena itu, cara paling bersih:

1. **Edit migrasi yang sudah ada secara langsung** (bukan menambah migrasi
   susulan di atasnya) untuk: `rips`-nya tidak berubah strukturnya, tapi
   `misis` (ganti FK), `ikus` (hapus `tujuan_id`/`baseline`/`target`, tambah
   `institution_id`/`sumber`/`referensi`), `programs` (hapus `tujuan_id`/
   `urusan`/`bidang`/`is_penunjang`, tambah `sasaran_id`/`bidang_urusan_id`),
   `units` (hapus `bidang`), dan `rip_tahapans` (tambah kolom) — **cek dulu
   dengan `php artisan migrate:status`**; kalau migrasi ini belum pernah
   dijalankan di database manapun yang berisi data penting, edit langsung
   filenya. Kalau sudah pernah jalan dan ada data yang mau dipertahankan,
   baru buat migrasi baru (`add_*`/`rename_*`) dan tulis migrasi data
   secukupnya.
2. **Rename migrasi `create_rencana_kerjas_table` → representasikan sebagai
   `sub_kegiatans`** (lihat §3.5): kalau belum pernah di-migrate di database
   manapun yang berisi data, paling bersih adalah edit nama tabel di file
   migrasi itu langsung (`Schema::create('sub_kegiatans', ...)`) + tambah
   `kegiatan_id`, hapus `program_id`, rename `deskripsi_kegiatan`→`nama`.
   Ini **bagian paling berisiko** dari seluruh redesain karena menyentuh
   banyak file: model `RencanaKerja`→`SubKegiatan`,
   `RencanaKerjaController`→`SubKegiatanController`, route
   (`resources/js/routes/rencana-kerja/*` dkk), generated Wayfinder actions
   (`resources/js/actions/App/Http/Controllers/...`), dan semua referensi
   di halaman Vue. Kerjakan ini **terakhir**, setelah bagian lain stabil,
   dan jalankan `php artisan wayfinder:generate` (atau build step
   setara proyek ini) ulang supaya action/route hasil generate ikut sinkron.
3. Tambah migrasi baru untuk: `sasarans`, `sasaran_indikator`,
   `iku_targets`, `strategis`, `arah_kebijakans`, `arah_kebijakan_program`,
   `rip_tahapan_milestones`, `rip_proyeksi_pendapatans`,
   `rip_sumber_dana_proyeksis`, `rip_alokasi_anggarans`, `urusans`,
   `bidang_urusans`, `unit_bidang_urusan`, `kegiatans`, `rincians`,
   `sub_rincians`. Urutan penting: `urusans` → `bidang_urusans` →
   `unit_bidang_urusan`/`programs` (butuh `bidang_urusan_id`) →
   `kegiatans` (butuh `programs`) → `sub_kegiatans` (butuh `kegiatans`) →
   `rincians` → `sub_rincians`.
4. Update model & relasi sesuai §4.
5. Update `RipController` + tambah controller baru: `IkuController` (CRUD
   katalog master, independen dari Rip), `SasaranController` (termasuk aksi
   pasang/lepas indikator ke Sasaran via `sasaran_indikator`),
   `StrategiController`, `ArahKebijakanController`, `RipProyeksiController`,
   `UrusanController`/`BidangUrusanController`, `KegiatanController`,
   `RincianController`. Perbaiki `RenstraController`/form create Renstra
   supaya tidak lagi minta input Misi. Perbaiki `UnitController` supaya form
   edit unit menyimpan ke pivot `unit_bidang_urusan`, bukan kolom `bidang`.
6. Update halaman Vue: `master/Rip.vue` dipecah jadi tab sesuai §5 (atau
   tetap satu halaman dengan PrimeVue `TabView`), tambah halaman baru untuk
   Strategi/ArahKebijakan/Proyeksi Keuangan/Urusan & Bidang Urusan, dan
   restrukturisasi halaman Program jadi nested Program→Kegiatan→Sub
   Kegiatan→Rincian (lihat §5 poin 5).
7. Jalankan `php artisan migrate:fresh` di environment dev (bukan `--force`
   di production) lalu verifikasi lewat seeder/manual test sebelum
   dianggap selesai.

---

## 7. Catatan untuk siapa pun yang mengisi data dari dokumen RIP

Semua isi tekstual detail (daftar milestone Tabel 4.3, target per-periode
Tabel 4.4, narasi Strategi & Arah Kebijakan Tabel 4.5, 12 Program Bab V,
angka proyeksi Bab VI) ada lengkap di PDF sumber, halaman tercetak 39–95
(Bab IV.3 s.d. Bab VI). Dokumen ini hanya merancang **struktur tabel**-nya;
pengisian data aktual adalah langkah terpisah setelah skema baru jalan.
