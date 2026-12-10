# Penjadwal Belajar Menjelang Ujian

Aplikasi web satu halaman untuk membantu mahasiswa membagi waktu belajar ketika beberapa ujian datang berdekatan. Cukup isi daftar mata kuliah, tanggal ujian, tingkat kesulitan, dan jam belajar per hari — aplikasi menyusun jadwal harian secara otomatis.

Dibangun dengan Laravel 12 (PHP 8.2+), Tailwind CSS + Vite, dan Alpine.js. **Tanpa login dan tanpa database**: tidak ada data yang disimpan, semua perhitungan dilakukan saat halaman dikirim.

## Masalah

Mahasiswa yang menempuh 3–8 mata kuliah sering menghadapi ujian dalam rentang waktu yang berdekatan. Waktu belajar terbatas, tetapi tidak jelas mata kuliah mana yang harus diprioritaskan: yang paling sulit, atau yang ujiannya paling dekat? Tanpa perencanaan, waktu habis untuk mata kuliah yang salah dan persiapan menjadi tidak merata.

## Pengguna

- **Mahasiswa** yang sedang menyusun rencana belajar menjelang ujian tengah/akhir semester.
- **Pengguna umum** yang ingin membagi waktu belajar untuk beberapa topik dengan tenggat berbeda.

Aplikasi dipakai tanpa akun, langsung dari browser.

## Fitur

- **Form daftar mata kuliah** berisi nama, tanggal ujian, dan tingkat kesulitan 1–5.
- **Tanggal mulai** (default hari ini) dan **jam belajar per hari** (1–12 jam).
- **Tambah/hapus baris mata kuliah** tanpa memuat ulang halaman (Alpine.js), maksimal 8 mata kuliah.
- **Tombol "Isi data contoh"** yang mengisi 4 mata kuliah dengan tanggal ujian relatif terhadap hari ini.
- **Total jam per mata kuliah** ditampilkan di atas tabel.
- **Tabel per hari** berisi tanggal, mata kuliah + durasi menit, dan total jam harian.
- **Label "Hari ujian"** pada tanggal yang bertepatan dengan ujian salah satu mata kuliah.
- **Validasi berbahasa Indonesia** untuk seluruh isian.
- Tabel dapat digeser horizontal di layar HP.

## Cara Kerja Penjadwalan

Konfigurasi bobot dan batas input berada di [`config/study.php`](config/study.php). Logika perhitungan berada di [`app/Services/StudySchedulerService.php`](app/Services/StudySchedulerService.php).

### Rumus

1. **Rentang jadwal**: dari tanggal mulai sampai **sehari sebelum tanggal ujian terakhir**. Sebuah mata kuliah hanya muncul pada hari yang lebih awal dari tanggal ujiannya sendiri.
2. **Skor harian** setiap mata kuliah yang masih memiliki ujian:

   ```
   skor = kesulitan × (1 + 1 / jumlah hari menuju ujian)
   ```

   `kesulitan` bernilai 1–5, dan `jumlah hari menuju ujian` dihitung dari hari yang sedang dijadwalkan. Semakin sulit dan semakin dekat ujiannya, semakin besar skor.
3. **Porsi waktu**: total menit hari itu (`jam per hari × 60`) dibagi proporsional terhadap skor:

   ```
   menit = total menit harian × skor / total skor hari itu
   ```
4. **Pembulatan**: setiap durasi dibulatkan ke kelipatan **15 menit**. Sisa pembulatan diberikan kepada mata kuliah dengan **skor tertinggi** pada hari itu sehingga total harian tetap tepat sesuai jam belajar per hari.

### Contoh hitung

Mulai **Kamis, 10 Desember 2026**, jam belajar **3 jam/hari = 180 menit**.

| Mata kuliah | Tanggal ujian | Kesulitan |
| --- | --- | --- |
| Kalkulus II | 12 Desember 2026 | 5 |
| Basis Data | 15 Desember 2026 | 4 |
| Statistika | 22 Desember 2026 | 2 |

Perhitungan untuk hari Kamis, 10 Desember 2026:

- Kalkulus II: 2 hari menuju ujian → `5 × (1 + 1/2) = 7,5`
- Basis Data: 5 hari menuju ujian → `4 × (1 + 1/5) = 4,8`
- Statistika: 12 hari menuju ujian → `2 × (1 + 1/12) ≈ 2,1667`
- Total skor: `7,5 + 4,8 + 2,1667 = 14,4667`

Porsi menit sebelum pembulatan:

- Kalkulus II: `180 × 7,5 / 14,4667 ≈ 93,31` → dibulatkan **90 menit**
- Basis Data: `180 × 4,8 / 14,4667 ≈ 59,72` → dibulatkan **60 menit**
- Statistika: `180 × 2,1667 / 14,4667 ≈ 26,96` → dibulatkan **30 menit**

Jumlahnya `90 + 60 + 30 = 180 menit` (3 jam), jadi tidak ada sisa yang perlu dialokasikan. Hasil ini tampil sebagai satu baris tanggal dengan tiga mata kuliah di tabel harian.

## Persyaratan

- PHP 8.2 atau lebih baru beserta ekstensi standar Laravel
- Composer
- Node.js 20+ dan npm (untuk membangun aset Tailwind/Alpine)

## Langkah Menjalankan

```bash
# 1. Pasang dependensi PHP
composer install

# 2. Siapkan environment (tanpa database)
cp .env.example .env
php artisan key:generate

# 3. Pasang dependensi frontend dan bangun aset
npm install
npm run build

# 4. Jalankan aplikasi
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Alternatif cepat: `composer run setup` menjalankan langkah 1–3 sekaligus.

Untuk pengembangan tampilan, jalankan `npm run dev` di terminal terpisah bersamaan dengan `php artisan serve` (atau gunakan `composer run dev`).

## Menjalankan Test

```bash
php artisan test
```

Test mencakup:

- total harian selalu sama dengan jam belajar per hari,
- mata kuliah yang lebih sulit mendapat porsi lebih besar,
- mata kuliah dengan ujian lebih dekat mendapat porsi lebih besar,
- tidak ada jadwal pada atau setelah tanggal ujian,
- semua durasi merupakan kelipatan 15 menit,
- hari ujian ditandai dan total per mata kuliah dihitung,
- validasi nama, kesulitan 1–5, jam per hari 1–12, format tanggal, dan tanggal ujian sebelum tanggal mulai (beserta pesan Indonesia).

## Struktur Penting

| Berkas | Fungsi |
| --- | --- |
| `config/study.php` | Bobot kedekatan ujian, pembulatan 15 menit, batas input, palet warna |
| `app/Services/StudySchedulerService.php` | Perhitungan skor, pembagian waktu, pembulatan, dan penyusunan jadwal |
| `app/Http/Requests/ScheduleRequest.php` | Validasi dan pesan berbahasa Indonesia |
| `app/Http/Controllers/ScheduleController.php` | Menampilkan form dan memanggil service |
| `resources/views/schedule.blade.php` | Tampilan satu halaman (Tailwind + Alpine.js) |
| `tests/Unit/StudySchedulerServiceTest.php` | Test logika penjadwalan |
| `tests/Feature/ScheduleValidationTest.php` | Test validasi dan tampilan |

## Catatan

- Zona waktu aplikasi: **Asia/Makassar**; tanggal mulai default diambil dari hari ini pada zona waktu tersebut.
- Tidak ada login, database, maupun penyimpanan data. Sesi dan cache memakai driver file hanya untuk menyimpan token CSRF dan pesan validasi.
- Bahasa antarmuka seluruhnya Indonesia, font Plus Jakarta Sans, ikon Heroicons inline.
