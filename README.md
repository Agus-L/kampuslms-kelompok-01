# KampusLMS — Kelompok 01

Aplikasi Portal Pembelajaran Terintegrasi (*Learning Management System*) untuk pengelolaan perkuliahan, materi, penugasan, penilaian, notifikasi asinkron, dan transkrip akademik (Semester 5 Pemrograman Web — SI2514024).

* **URL Aplikasi Live (Produksi):** [https://kampuslms-kelompok-01-production.up.railway.app](https://kampuslms-kelompok-01-production.up.railway.app)
* **Status:** Aktif (*Live* di Railway Cloud Platform) dengan sertifikat **HTTPS / SSL valid**.

---

##  Anggota

Tabel pembagian peran dan kontribusi di bawah ini disusun secara jujur mencerminkan riwayat repositori (`git shortlog`) serta tanggung jawab modul dari awal hingga perapian akhir (Minggu 15):

| Nama Anggota | NIM | Username GitHub | Bagian yang Dikerjakan |
|---|---|---|---|
| **Agus Liberty Purba** | `10241005` | `Agus-L` | Infrastruktur Docker & Railway, `deploy.sh`, CI/CD GitHub Actions, Skema Migrasi Core, Uji Alur Penuh Produksi & Perbaikan Bug Integrasi (`docs/integrasi.md`) |
| **Anastasya Salsabila K.** | `10241009` | `kh0oi` | Authorization Policies, Controller Transkrip & Rekap Presensi (W12), Optimasi Pagination, Dokumentasi API (`docs/api.md`), Analisis Debugging & Regresi (`docs/debugging.md`), Pengawalan CI, Laporan Proyek Akhir |
| **Aliya Labibah** | `10241007` | `10241007-ops` | CRUD Materi & Tugas, Endpoint API V1, Desain Transkrip PDF Landscape ITK, Laporan Terpadu Dosen, Indeks Database, Empty State & Halaman Error Kustom (`403`, `404`, `419`, `500`) |
| **Aan Mardiah** | `10241001` | `aanmardiah2306j` | Query Scoping Seluruh Index & Filter Pencarian, Audit Keamanan 23 Titik IDOR (`docs/keamanan.md`), Pengujian Keamanan Produksi, Finalisasi Dokumentasi Teknis (`docs/`) & `README.md` |
| **Annisa Dwi Lestari S.** | `10241011` | `Dwi-ctrl` | Whitelist `$fillable` & Proteksi Mass Assignment, `TranscriptPolicy`, Skrip Otomasi Otorisasi (`scripts/test-authz.sh`), Caching Dashboard Admin, Konsistensi Bahasa/Tanggal, Pembersihan Kode Mati & Laravel Pint |

Verifikasi pemerataan riwayat *commit* non-merge di repositori dapat dicek langsung dengan:

```bash
git shortlog -sn --no-merges
```

---

##  Fitur

### Wajib
* **Role-Based Access Control (RBAC) & Keamanan:** Isolasi hak akses peran **Admin**, **Dosen**, dan **Mahasiswa** memakai middleware `role`, Laravel Policies (`CoursePolicy`, `MaterialPolicy`, `AssignmentPolicy`, `SubmissionPolicy`, `GradePolicy`), serta *query scoping*.
* **Manajemen Perkuliahan & Enrollment:** Pengelolaan mata kuliah, penugasan dosen pengampu, dan pendaftaran mahasiswa ke kelas (`course_user`).
* **Materi & Pengumpulan Tugas Privat:** Berkas materi dan submission mahasiswa disimpan pada *private storage* (`local`) dengan otorisasi unduhan melalui `Gate::authorize()`, validasi berkas, dan status ketepatan waktu (`Tepat Waktu` / `Terlambat`).
* **Penilaian & Gradebook:** Input/perbarui nilai dan umpan balik oleh dosen pengampu beserta rekap nilai kelas (*gradebook*).
* **Notifikasi Event-Driven & Antrean:** Pengiriman notifikasi in-app (`database`) dan email (`mail`) secara asinkron dengan lonceng notifikasi di navbar (Livewire polling).
* **REST API v1 (Laravel Sanctum):** Endpoint terautentikasi Bearer token dengan *API Resources*, *pagination metadata*, pemisahan status error `401`/`403`/`422`, serta *rate limiting*.
* **Optimasi Performa & Ketahanan UI:** `Model::preventLazyLoading()`, eager loading, indeks database tambahan, pagination, caching dashboard admin dengan *auto-invalidation*, empty state di seluruh daftar, dan halaman error kustom (`403`, `404`, `419`, `500`).

### Diferensiasi: Ekspor Transkrip Nilai Akademik & Rekap Kehadiran Tugas (PDF)
* **Perhitungan Akademik & Presensi Tugas (`TranscriptService`):** Menghitung nilai akhir, huruf mutu, bobot SKS, IPK kumulatif (hanya dari mata kuliah yang telah memiliki nilai akhir), serta metrik kedisiplinan pengumpulan tugas (*Tepat Waktu*, *Terlambat*, *Tidak Mengumpulkan*).
* **Kontrol Akses Multi-Peran (`TranscriptPolicy`):** Mahasiswa mengunduh transkrip kumulatifnya sendiri, Dosen Pengampu meninjau dan mengekspor laporan transkrip kelas/mahasiswa yang diampunya, dan Admin mengakses transkrip akademik seluruh mahasiswa.
* **Ekspor PDF Siap Cetak:** Menghasilkan dokumen PDF resmi menggunakan `barryvdh/laravel-dompdf` (termasuk laporan terpadu dosen pengampu).

---

##  Teknologi

* **Backend & Framework:** Laravel 12 (`^12.0`), PHP 8.4 (produksi) / `^8.2`
* **Basis Data:** SQLite (`database/database.sqlite` dengan `busy_timeout`)
* **Frontend:** Livewire (`^4.4`), Blade Templates, Tailwind CSS (Vite)
* **Autentikasi API:** Laravel Sanctum (`^4.0`)
* **Queue & Background Worker:** Queue Database (`QUEUE_CONNECTION=database`) & Supervisord (`--queue=default,mail`)
* **Ekspor PDF:** `barryvdh/laravel-dompdf`
* **Pengujian & Kualitas Kode:** PHPUnit (`^11.5`), GitHub Actions CI, Laravel Pint (`^1.13`), Laravel Debugbar (`^4.4`, dev)

---

##  Instalasi Lokal

Seluruh kode aplikasi Laravel berada di subdirektori `kampuslms-kelompok-01/`.

```bash
# 1. Masuk ke direktori proyek Laravel
cd kampuslms-kelompok-01

# 2. Pasang dependensi PHP dan frontend
composer install
npm ci && npm run build

# 3. Siapkan berkas lingkungan & kunci aplikasi
cp .env.example .env
php artisan key:generate

# 4. Inisialisasi basis data SQLite & seeder akun demo
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

# 5. Jalankan server lokal
php artisan serve
```

Untuk memproses notifikasi di latar belakang, jalankan *queue worker* pada terminal terpisah:

```bash
cd kampuslms-kelompok-01
php artisan queue:work --queue=default,mail --tries=3
```

---

##  Akun Demo

Gunakan akun pra-konfigurasi dari *seeder* (`KampusLMSSeeder`) berikut untuk menguji berbagai peran pengguna:

| Peran (Role) | Email Akun | Kata Sandi | Deskripsi Hak Akses |
|---|---|---|---|
| **Admin** | `admin@kampuslms.test` | `password` | Pengelolaan data master pengguna, mata kuliah, enrollment, dan audit sistem |
| **Dosen 1** | `dosen@kampuslms.test` | `password` | Pembuatan materi, penilaian tugas, gradebook, dan rekap transkrip kelas diampu |
| **Dosen 2** | `dosen2@kampuslms.test` | `password` | Akun pembanding dosen pengampu lain (untuk uji isolasi kelas / `403`) |
| **Mahasiswa 1** | `mahasiswa@kampuslms.test` | `password` | Akses perkuliahan terdaftar, pengumpulan tugas, dan unduh transkrip nilai |
| **Mahasiswa 2** | `mahasiswa2@kampuslms.test` | `password` | Akun pembanding mahasiswa lain (untuk uji proteksi IDOR / `403`) |

---

##  Menjalankan Test

```bash
cd kampuslms-kelompok-01

# Jalankan seluruh automated test (Feature & Unit)
php artisan test --stop-on-failure

# Periksa standar pemformatan kode Laravel Pint
./vendor/bin/pint --test
```

Skrip pengujian endpoint API dan otorisasi berbasis `curl` juga tersedia di `kampuslms-kelompok-01/scripts/test-api.sh` dan `kampuslms-kelompok-01/scripts/test-authz.sh`.

---

##  Deployment

* **Platform & Arsitektur:** Aplikasi di-deploy ke **Railway Cloud Platform** memakai kontainer Docker (`kampuslms-kelompok-01/Dockerfile`, *Root Directory* `/kampuslms-kelompok-01`) dengan Apache 2.4, PHP 8.4, SQLite, HTTPS otomatis, dan Supervisord (`supervisord.conf`) yang menjalankan 2 *queue worker* (`--queue=default,mail`).
* **Alur Rilis:** Setiap pembaruan pada branch `main` memicu auto-deploy di Railway. Prosedur deployment ulang manual juga tersedia lewat skrip `kampuslms-kelompok-01/deploy.sh` (`composer install --no-dev`, `npm run build`, `php artisan migrate --force`, `config:cache`, `route:cache`, `view:cache`, dan `php artisan queue:restart`).
* **Rincian Lengkap:** Lihat panduan arsitektur, variabel lingkungan produksi, pembacaan log, dan catatan *troubleshooting* di [docs/deployment.md](docs/deployment.md).

---

##  Struktur Dokumentasi

* [docs/api.md](docs/api.md) — kontrak REST API v1 (Sanctum)
* [docs/keamanan.md](docs/keamanan.md) — titik rawan IDOR, pilar keamanan, dan penanganannya
* [docs/performa.md](docs/performa.md) — pengukuran performa sebelum/sesudah, index, pagination, dan caching
* [docs/deployment.md](docs/deployment.md) — langkah deployment produksi, arsitektur server, dan kendala
* [docs/debugging.md](docs/debugging.md) — studi kasus bug yang ditemui, uji regresi, dan pengawalan CI
* [docs/integrasi.md](docs/integrasi.md) — hasil uji alur penuh di server produksi (Minggu 15)
