# Laporan Pengujian Integrasi Alur Penuh (Minggu 15 — Build #1 & #9)

**Aplikasi:** KampusLMS — Kelompok 01  
**Lingkungan Produksi:** [https://kampuslms-kelompok-01-production.up.railway.app](https://kampuslms-kelompok-01-production.up.railway.app)  
**Tanggal Pengujian:** 30 November 2026  
**Mata Kuliah Uji:** `UJI1501` — *Uji Integrasi Produksi* (3 SKS, Dosen: Dr. Budi Santoso, 20 Mahasiswa Terdaftar)

---

## 1. Ringkasan Hasil Uji Alur Penuh (7 Langkah di Server Produksi)

Pengujian dijalankan langsung melalui browser pada server produksi Railway mengikuti alur lengkap Minggu 15 Subbab 15.1 (ditambah pengecekan halaman error kustom `404` dan viewport mobile `390x844`):

| Langkah | Aktor & Skenario | Hasil di Produksi | Catatan / Bukti Pengamatan |
|---|---|---|---|
| **0** | Cek halaman `/` & halaman `404` | **Sebagian Temuan** | `/halaman-uji-404-tidak-ada` menampilkan halaman 404 kustom KampusLMS, namun `/` masih menampilkan welcome page bawaan Laravel (karena `main` produksi tertinggal dari `dev`). |
| **1** | **Admin:** Buat MK `UJI1501`, tugaskan `Dr. Budi Santoso`, enroll 20 mahasiswa | **Berhasil** | Login `admin@kampuslms.test` sukses; MK `UJI1501` tersimpan (`/admin/courses/6`); 20 dari 30 mahasiswa berhasil didaftarkan termasuk `mahasiswa@kampuslms.test` & `mahasiswa2@kampuslms.test`. |
| **2** | **Dosen:** Unggah materi PDF & buat Tugas 1 (deadline besok) + Tugas 2 (deadline kemarin) | **Berhasil dengan Temuan** | Materi `UJi integrasi bagian 1` (`uji-integrasi.pdf`) terunggah; Tugas 1 (`01 Dec 2026`) & Tugas 2 (`29 Nov 2026`, `allow_late = true`) tersimpan; muncul dua banner sukses bersamaan di halaman daftar tugas. |
| **3** | **Mahasiswa:** Cek notifikasi tugas baru | **Temuan Bug** | Notifikasi Tugas 1 masuk ke lonceng & `/notifications` (`mahasiswa@kampuslms.test` & `mahasiswa2@kampuslms.test`), tetapi **notifikasi Tugas 2 tidak masuk**. |
| **4** | **Mahasiswa:** Unduh materi & kumpul Tugas 1 (tepat waktu) + Tugas 2 (terlambat); 19 mahasiswa lain tidak kumpul | **Berhasil** | `GET /mahasiswa/materials/14/download` mengembalikan HTTP `200` (`application/pdf`, `329` bytes); Tugas 1 & Tugas 2 berhasil dikumpulkan oleh `mahasiswa@kampuslms.test`. |
| **5** | **Dosen:** Cek daftar pengumpulan, unduh submission, beri nilai (`90` & `75`), & cek gradebook | **Berhasil** | Tugas 1 tercatat `✓ Tepat Waktu` (`Sudah Kumpul: 1`, `Belum Kumpul: 19`, `Terlambat: 0`), Tugas 2 tercatat `⏰ Terlambat` (`Terlambat: 1`); `GET /dosen/submissions/1/download` mengembalikan HTTP `200`; Gradebook `/dosen/courses/6/grades` menampilkan rata-rata kelas `82.50`, tertinggi `90.00`, terendah `75.00`, dan 19 mahasiswa belum kumpul tampil `—`. |
| **6** | **Mahasiswa:** Cek notifikasi nilai, rekap nilai MK, & transkrip kumulatif | **Temuan Bug** | `/mahasiswa/courses/6/grades` cocok 100% (`90/100`, `75/100`, `82.5%`); namun **notifikasi nilai tidak masuk ke `/notifications`**, dan di `/mahasiswa/transcript` **IPK Kumulatif tercatat `0.59 (Kurang Memuaskan)`** meski nilai satu-satunya MK bernilai adalah `A-` (`82.50`). |
| **7** | **Admin:** Cek statistik dashboard & detail MK + cek tampilan mobile (`390x844`) | **Berhasil dengan Temuan UI** | Statistik Dashboard Admin ter-update real-time tanpa cache usang (MK `5 → 6`, Materi `13 → 14`, Penugasan `0 → 2`, Submission `0 → 2`); namun di viewport `390x844` Top Navbar dan kartu mahasiswa terdaftar mengalami overflow horizontal. |

---

## 2. Daftar Temuan dan Perbaikan yang Diterapkan

### Temuan 1 — Anomali Perhitungan IPK Kumulatif pada Transkrip Mahasiswa
- **Gejala di Produksi:** Pada `/mahasiswa/transcript`, mahasiswa hanya memiliki nilai pada 1 MK (`UJI1501`, 3 SKS, nilai `82.50` / `A-` = bobot `3.75`), sementara 5 MK lainnya (`16 SKS`) belum memiliki nilai (`—`). Namun sistem menampilkan **IPK Kumulatif = `0.59` (`Kurang Memuaskan`)**.
- **Akar Masalah:** Di `app/Services/TranscriptService.php` (`getStudentCumulativeData()`), seluruh SKS mata kuliah yang diikuti (`$totalCreditsTaken = 19`) tetap dijadikan pembagi `$totalQualityPoints` (`11.25 / 19 = 0.59`), sehingga MK yang belum dinilai diperlakukan seolah mendapat nilai `0.00 (E)`.
- **Perbaikan:** Menambahkan penghitung `$totalCreditsGraded` di `app/Services/TranscriptService.php` agar `gpa` hanya membagi `$totalQualityPoints` dengan SKS mata kuliah yang sudah memiliki nilai akhir (`$courseGrade['final_score'] !== null`), tanpa mengubah informasi `total_credits_taken`.
- **Test Regresi:** `test_ungraded_courses_do_not_drag_down_cumulative_gpa` pada `tests/Feature/BugRegressionTest.php`.

### Temuan 2 — Notifikasi Tugas Lanjutan & Notifikasi Nilai Tidak Masuk ke Lonceng/Halaman Notifikasi
- **Gejala di Produksi:** Notifikasi publikasi Tugas 1 berhasil masuk ke `/notifications`, tetapi notifikasi publikasi Tugas 2 dan notifikasi penilaian Tugas 1 & 2 tidak kunjung muncul (>1 menit setelah dinilai).
- **Akar Masalah:** `AssignmentPublishedNotification` dan `SubmissionGradedNotification` sama-sama mengimplementasikan `ShouldQueue` dengan `via() = ['database', 'mail']` pada antrean `default`. Saat puluhan job `mail` masuk antrean dan koneksi SMTP di produksi lambat/gagal/timeout (dengan `tries = 3`, `backoff = 10`), 2 worker `supervisord` tersumbat retry pengiriman email sehingga job `database` untuk notifikasi berikutnya tertahan di belakang antrean. Selain itu, SQLite produksi tidak menyetel `busy_timeout` untuk akses konkuren 2 worker + Apache.
- **Perbaikan:**
  1. Menambahkan `viaQueues()` (`'database' => 'default'`, `'mail' => 'mail'`) pada `app/Notifications/AssignmentPublishedNotification.php` dan `app/Notifications/SubmissionGradedNotification.php` agar notifikasi in-app dipisahkan dari antrean email.
  2. Memperbarui `supervisord.conf` menjadi `--queue=default,mail --sleep=3 --tries=3 --timeout=30 --max-time=3600` agar Laravel worker selalu mendahulukan seluruh job `default` (notifikasi in-app) sebelum memproses `mail`.
  3. Menambahkan `'busy_timeout' => env('DB_BUSY_TIMEOUT', 5000)` pada koneksi `sqlite` di `config/database.php`.
- **Test Regresi:** `test_notifications_isolate_database_and_mail_queues` pada `tests/Feature/BugRegressionTest.php`.

### Temuan 3 — Horizontal Overflow pada Viewport Mobile (`390x844`)
- **Gejala di Produksi:** Pada lebar layar HP `390px` (`/admin/courses`, `/admin/courses/6`, `/admin/users`, `/dosen/courses/6/grades`), Top Navbar melebar keluar viewport kanan sehingga memotong tombol `Keluar` dan toggle `Mode Gelap`, serta mendorong elemen indeks `A–Z` di `/admin/users`. Pada `/admin/courses/6`, baris kartu mahasiswa terdaftar juga sedikit melewati tepi kanan kontainer.
- **Akar Masalah:** `.navbar` dan `.nav-links` di `resources/css/app.css` tidak memakai `flex-wrap: wrap` pada `@media (max-width: 768px)`, dan baris flex peserta kelas di `resources/views/livewire/courses/enrollment-manager.blade.php` belum menerapkan `flex-wrap: wrap` serta `min-width: 0`.
- **Perbaikan:**
  1. Menambahkan `flex-wrap: wrap; gap: 0.75rem;` pada `.navbar` dan `flex-wrap: wrap; width: 100%; gap: 0.65rem 1rem;` pada `.nav-links` di `@media (max-width: 768px)` (`resources/css/app.css`).
  2. Menambahkan `flex-wrap: wrap;` dan `min-width: 0; flex: 1 1 220px;` pada baris kartu mahasiswa di `resources/views/livewire/courses/enrollment-manager.blade.php`.

### Temuan 4 — Versi Produksi Tertinggal (`main` vs `dev`), Duplikasi Banner Sukses, & Label Ketepatan Waktu Mahasiswa
- **Gejala di Produksi:** Halaman `/` masih menampilkan welcome page bawaan Laravel dan `/dosen/courses/6/assignments` menampilkan dua alert sukses bersamaan karena branch `main` produksi tertinggal 5 commit dari `dev` (belum memuat PR `#153` & `#154`). Di branch `dev`, `resources/views/courses/show.blade.php` juga masih menyimpan `@if (session('success'))` duplikat selain flash global di `layout.blade.php`. Selain itu, di `/mahasiswa/assignments/{id}`, status pengumpulan belum menampilkan badge `Tepat Waktu` / `Terlambat` sebelum dinilai.
- **Perbaikan:**
  1. Menghapus blok `@if (session('success'))` duplikat di `resources/views/courses/show.blade.php`.
  2. Menambahkan badge `✓ Tepat Waktu` / `⚠️ Terlambat` pada status pengumpulan di `resources/views/assignments/show.blade.php`.
  3. Menyinkronkan perubahan dari branch kerja (`liberty-1708`) → `dev` → `main` (Build #9) agar aplikasi produksi memakai kode terbaru dan seluruh test CI hijau.

### Temuan 5 — Catatan UX Non-Blocker (Rekomendasi Pasca-UAS)
- Halaman enrollment (`/admin/courses/{course}/enrollments`) belum memiliki fitur centang massal (*bulk enroll*) sehingga pendaftaran 20 mahasiswa dilakukan satu per satu; serta mengosongkan kotak pencarian Livewire tidak langsung me-reset daftar sebelum halaman di-reload.

---

## 3. Verifikasi Kualitas Kode, Test Suite, dan CI (Build #9)

- **Laravel Pint (`./vendor/bin/pint --test`):** `passed`
- **PHPUnit (`php artisan test`):** `160 passed (652 assertions)`
- **Pipeline CI & Produksi:** Dipastikan push ke remote dan merge ke `main` agar GitHub Actions CI hijau serta Railway auto-deploy versi terbaru.
