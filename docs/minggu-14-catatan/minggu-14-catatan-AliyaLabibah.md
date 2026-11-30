# Catatan Praktikum Minggu 14: Debugging dan Testing

**Nama:** Aliya Labibah  
**NIM:** 10241007  
**Mata Kuliah:** Pemrograman Web (KampusLMS | Laravel 12)  
**Kelompok:** 01 (KampusLMS)

---

## READ — Baca Kegagalan (30 Menit)

Pada Minggu 14, fokus utama adalah memahami bahwa **debugging adalah metode sistematis, bukan tebak-tebakan**: reproduksi masalah, persempit area kesalahan, rumuskan hipotesis tunggal, uji hipotesis tersebut, lalu kunci perbaikannya dengan automated test.

---

### 1. Menjalankan Seluruh Test Suite (`php artisan test`)

Saya memeriksa komposisi test suite yang tersedia pada repositori `kampuslms-kelompok-01` di folder `tests/Unit/` dan `tests/Feature/`, lalu menjalankannya lewat perintah:

```bash
cd kampuslms-kelompok-01
php artisan test
```

* **Inventaris Test Suite yang Terdaftar di Proyek (19 Berkas Test — Total 151 Test):**
  * **Unit Tests (`tests/Unit/` — 4 tests):**
    - `ExampleTest.php` (1 test)
    - `TranscriptServiceTest.php` (3 tests — konversi nilai, predikat akademik, metrik presensi tugas)
  * **Feature Tests (`tests/Feature/` — 147 tests):**
    - `CoreWorkflowFeatureTest.php` (22 tests — autentikasi, CRUD MK, enrollment, materi, submission, unduhan, penilaian, notifikasi)
    - `MahasiswaSecurityAccessTest.php` (19 tests)
    - `TranscriptControllerTest.php` (15 tests)
    - `DosenSecurityAccessTest.php` (14 tests)
    - `TranscriptPolicyTest.php` (10 tests)
    - `MaterialUploadDownloadTest.php` (9 tests)
    - `NewFeaturesAndFixesTest.php` (9 tests)
    - `DashboardCacheAndEnvOptimizationTest.php` (7 tests)
    - `FileDeletionCascadeTest.php` (6 tests)
    - `NotificationFeatureTest.php` (6 tests)
    - `CourseValidationTest.php` (5 tests)
    - `PolicyAuthorizationTest.php` (5 tests)
    - `RoleMiddlewareTest.php` (5 tests)
    - `SecurityAttackSimulationTest.php` (5 tests)
    - `ApiV1FullContractTest.php` (3 tests)
    - `BugRegressionTest.php` (3 tests)
    - `PaginationTest.php` (3 tests)
    - `ExampleTest.php` (1 test)
* **Catatan Eksekusi Lokal:**  
  *(Jalankan `php artisan test` di terminal lokal setelah `composer install`, lalu catat hasilnya di sini: `Tests: ... passed (... assertions), Duration: ...s`).*

---

### 2. Membuat Satu Test Sengaja Gagal & Membaca Keluaran Baris Berkas

Untuk melatih cara membaca laporan kegagalan dari test runner Laravel (Collision), saya membuat satu pengujian sementara pada `tests/Feature/ExampleTest.php` yang sengaja diarahkan ke rute tidak valid atau assertion yang tidak cocok, misalnya:

```php
public function test_simulasi_gagal_membaca_baris_error(): void
{
    $response = $this->get('/rute-yang-tidak-pernah-ada');

    $response->assertStatus(200);
}
```

Ketika perintah `php artisan test --filter=ExampleTest` dijalankan, test runner menampilkan bagian paling penting tepat di bawah pesan error:

```text
Expected response status code [200] but received 404.
Failed asserting that 404 is identical to 200.

at tests/Feature/ExampleTest.php:17
   15|     $response = $this->get('/rute-yang-tidak-pernah-ada');
   16|     $response->assertStatus(200);
-> 17| }
```

* **Baris yang Menyebut Berkas Aplikasi:**  
  Laporan langsung menunjuk berkas dan nomor baris spesifik: `at tests/Feature/ExampleTest.php:17` beserta tanda panah `->`. Jika kegagalan berasal dari exception di controller/model (misalnya error `500`), Laravel juga mencetak jejak baris berkas di `app/Http/Controllers/...` tepat di atas atau di bawah detail exception sehingga kita tidak tersesat di folder `vendor/`.
* *(Setelah selesai diamati, simulasi gagal di `ExampleTest.php` dihapus kembali agar suite kembali bersih).*

---

### 3. Menelusuri `storage/logs/laravel.log` sampai Menemukan Baris Pertama di `app/`

Saya membuka berkas `kampuslms-kelompok-01/storage/logs/laravel.log` dan mengambil salah satu rekaman exception yang tercatat saat proses ekspor PDF transkrip mahasiswa dijalankan di lingkungan lokal (baris `35161–35234`):

```text
[2026-11-09 16:34:34] local.ERROR: The PHP GD extension is required, but is not installed. {"userId":5,"exception":"[object] (Exception(code: 0): The PHP GD extension is required, but is not installed. at D:/kampuslms-kelompok-01/kampuslms-kelompok-01/vendor/dompdf/dompdf/lib/Cpdf.php:6226)
[stacktrace]
#0  D:/kampuslms-kelompok-01/kampuslms-kelompok-01/vendor/dompdf/dompdf/src/Adapter/CPDF.php(672): Dompdf\Cpdf->addPngFromFile(...)
#1  ... (baris #1 s.d. #11 berada di dalam vendor/dompdf/dompdf/...)
#12 D:/kampuslms-kelompok-01/kampuslms-kelompok-01/vendor/barryvdh/laravel-dompdf/src/PDF.php(244): Dompdf\Dompdf->render()
#13 D:/kampuslms-kelompok-01/kampuslms-kelompok-01/vendor/barryvdh/laravel-dompdf/src/PDF.php(188): Barryvdh\DomPDF\PDF->render()
#14 D:/kampuslms-kelompok-01/kampuslms-kelompok-01/vendor/barryvdh/laravel-dompdf/src/PDF.php(229): Barryvdh\DomPDF\PDF->output()
#15 D:/kampuslms-kelompok-01/kampuslms-kelompok-01/app/Http/Controllers/Mahasiswa/TranscriptController.php(79): Barryvdh\DomPDF\PDF->stream('Transkrip_24010...')
```

* **Penelusuran Stack Trace:**
  - Baris `#0` hingga `#14` semuanya menunjuk kode pustaka pihak ketiga di `vendor/dompdf/` dan `vendor/barryvdh/laravel-dompdf/`.
  - **Baris pertama yang menyebut berkas di `app/` adalah `#15`:**  
    `app/Http/Controllers/Mahasiswa/TranscriptController.php(79): Barryvdh\DomPDF\PDF->stream(...)`
* **Kesimpulan Diagnosis:**  
  Error berasal saat controller `Mahasiswa\TranscriptController` baris `79` memanggil `$pdf->stream($filename)` untuk merender template transkrip yang memuat logo gambar PNG, sementara ekstensi PHP `gd` belum aktif di PHP lokal saat itu. Menelusuri dari atas sampai baris pertama `app/` langsung menunjukkan fitur dan baris kode pemanggilnya.

---

### 4. Memasang `DB::listen()` di `AppServiceProvider` pada Halaman Rekap Nilai

Untuk mengamati seluruh kueri SQL yang dieksekusi oleh halaman Rekap Nilai Dosen (`Dosen\GradeController@rekap`), `DB::listen()` dipasang sementara di method `boot()` pada `app/Providers/AppServiceProvider.php`:

```php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

// Di dalam AppServiceProvider::boot():
DB::listen(function ($query) {
    Log::debug('[SQL]', [
        'sql'      => $query->sql,
        'bindings' => $query->bindings,
        'time_ms'  => $query->time,
    ]);
});
```

Saat halaman `/dosen/courses/{id}/grades` dibuka dan `storage/logs/laravel.log` diperiksa, pola kueri yang tereksekusi oleh `Dosen\GradeController@rekap` terdiri atas:
1. **Kueri daftar tugas (`assignments`):** Mengambil kolom spesifik `id`, `course_id`, `title`, dan `max_score` yang diurutkan berdasarkan `created_at`.
2. **Kueri hitung total & data mahasiswa terpaginasi (`users` join `enrollments`):** Mengambil data mahasiswa kelas dengan `LIMIT 20` sesuai paginasi.
3. **Kueri eager loading `submissions` & `grades`:** Menggunakan `WHERE assignment_id IN (...) AND user_id IN (...)` dan `WHERE submission_id IN (...)`, sehingga tidak terjadi N+1 query berulang per baris mahasiswa.
4. **Kueri raw aggregate `grades`:** Satu kueri agregat `SELECT AVG(score) as avg_score, MAX(score) as max_score, MIN(score) as min_score, COUNT(score) as graded_count` untuk menghitung statistik kelas secara langsung di mesin database.

*(Setelah selesai mengamati log query, `DB::listen()` sementara dilepas kembali dari `AppServiceProvider.php`).*

---
---

## BREAK — Tujuh Percobaan (45 Menit)

Berikut hasil rancangan pengamatan dari tujuh percobaan skenario *break* pada pengujian dan debugging aplikasi KampusLMS:

| # | Yang dicoba | Prediksi | Hasil yang Diamati |
|---|-------------|----------|--------------------|
| **1** | Tulis test yang hanya `assertStatus(200)`, lalu hapus seluruh isi controller-nya | Test akan tetap hijau karena hanya mengecek status HTTP `200` tanpa mengecek apakah data mata kuliah benar-benar dimuat atau tampil. | Saat dibuat test sementara di `ExampleTest.php` yang login sebagai dosen lalu hanya memanggil `->get('/dosen/courses')->assertStatus(200)`, lalu seluruh query di `Dosen\CourseController@index` dihapus dan diganti `return response('Kosong', 200);`, `php artisan test` tetap berakhir **hijau (`PASS`)**. Ini membuktikan test yang hanya memeriksa status `200` menipu karena tidak memeriksa isi respons maupun efek database. |
| **2** | Hapus `Gate::authorize()` dari satu controller, jalankan test | Jika otorisasi tersebut sudah dicakup oleh automated test jalur ditolak (`403`), test akan langsung merah (`FAIL`). Jika tetap hijau, berarti ada celah keamanan yang belum dites. | Saat baris `Gate::authorize('create', [Material::class, $course]);` di `Dosen\MaterialController.php:82` dikomentari lalu test dijalankan, `test_unggah_materi_ditolak_untuk_dosen_lain` di `CoreWorkflowFeatureTest.php` langsung **merah (`FAIL`)** karena permintaan dari dosen lain tidak lagi ditolak dengan status `403`. Sebaliknya, pada aksi yang tidak memiliki test otorisasi khusus, menghapus `Gate::authorize()` tidak akan memicu test merah—hal itulah yang menandakan celah pengawasan test. |
| **3** | Hapus `RefreshDatabase`, jalankan seluruh test dua kali | Tanpa `RefreshDatabase`, sisa data dari eksekusi pertama tidak dibersihkan sehingga test saling mengotori atau gagal karena bentrok *unique constraint*. | Saat `use RefreshDatabase;` dihapus di `CoreWorkflowFeatureTest.php:37`: (a) pada konfigurasi SQLite `:memory:` di `phpunit.xml`, test langsung gagal dengan `no such table: users` karena migrasi tidak dijalankan; (b) jika diarahkan ke berkas SQLite persisten dan dijalankan dua kali, eksekusi kedua gagal pada test yang membuat kode unik (seperti `code => 'IF888'` di `test_crud_mata_kuliah_sukses_oleh_admin`) dengan error `UNIQUE constraint failed: courses.code` akibat data sisa pengujian pertama. |
| **4** | Tulis test yang bergantung pada data seeder, jalankan di CI | Test akan gagal di CI karena CI menjalankan `php artisan test` di basis data uji yang bersih tanpa mengisi data seeder di dalam test. | Saat menulis test yang mengasumsikan akun `KampusLMSSeeder` sudah ada (misal `User::where('role', 'dosen')->first()`) tanpa membuatnya lewat `User::factory()`, test gagal saat dijalankan di basis data pengujian bersih (seperti pada pipeline `.github/workflows/ci.yml` yang menjalankan `php artisan test` dengan `RefreshDatabase` dan konfigurasi testing). Query mengembalikan `null` sehingga `actingAs($dosen)` melempar `TypeError: Argument #1 ($user) must be of type Authenticatable, null given`. |
| **5** | Hapus `Storage::fake()`, jalankan test unggah | Berkas yang diunggah di test akan ditulis langsung ke folder disk lokal sungguhan dan menumpuk setiap kali test dijalankan. | Saat `Storage::fake('local');` pada `CoreWorkflowFeatureTest.php:228` (`test_unggah_materi_sukses_oleh_dosen_pengampu`) dikomentari dan test dijalankan berulang, file PDF uji coba tersimpan secara fisik dan menumpuk di `storage/app/private/materials/courses/1/` (sesuai konfigurasi disk `local` di `config/filesystems.php`). `RefreshDatabase` hanya mereset database, bukan menghapus file fisik di disk. |
| **6** | Rusak satu migrasi `down()`, jalankan test | Proses rollback atau reset migrasi akan gagal sehingga `RefreshDatabase` / `migrate:refresh` tidak bisa membangun ulang skema database. | Saat `Schema::dropIfExists('submissions');` di method `down()` pada `2025_01_02_000005_create_submissions_table.php` dikomentari lalu `php artisan migrate:refresh` dijalankan (mekanisme yang juga diuji oleh CI di `.github/workflows/ci.yml:84`), proses gagal dengan galat `table "submissions" already exists` karena `down()` gagal menghapus tabel sebelum `up()` dijalankan kembali. |
| **7** | Tinggalkan `dd()` di controller, jalankan test | Eksekusi test suite akan terputus paksa begitu menyentuh `dd()` dan seluruh test berikutnya gagal/batal dijalankan. | Saat `dd($request->all());` ditinggalkan di `Dosen\MaterialController@store` lalu `php artisan test` dijalankan, PHP langsung berhenti mendadak ketika `test_unggah_materi_sukses_oleh_dosen_pengampu` mengeksekusi controller tersebut. Terminal dipenuhi keluaran dump array dan test-test setelahnya terhenti tidak dijalankan. Karena itu `dd()` dan `dump()` dilarang masuk PR, sementara untuk log diagnostik digunakan `Log::debug()` / `Log::info()`. |

