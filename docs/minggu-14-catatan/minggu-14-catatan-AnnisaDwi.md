# Minggu 14

**Mata Kuliah:** Pemrograman Web A <br>
**Nama:** Annisa Dwi Lestari Sonny <br>
**NIM:** 10241013 <br>

---

## Read

---

### 1. Jalankan `php artisan test`. Catat berapa test yang ada dan berapa yang lolos.

**Jawaban:**  
Eksekusi seluruh rangkaian pengujian otomatis (*automated test suite*) dijalankan pada direktori proyek `kampuslms-kelompok-01` dengan perintah:

```bash
php artisan test
```

**Hasil Eksekusi:**
- **Total Pengujian:** **151 tests** (terdiri dari 4 Unit tests dan 147 Feature tests).
- **Hasil Kelulusan:** **151 passed (100% Lulus)**, **0 failed**.
- **Total Assertions:** **595 assertions** terverifikasi valid.
- **Durasi Eksekusi:** Sekitar **47,98 detik** menggunakan database pengujian SQLite in-memory (`:memory:`).

**Rincian Cakupan Modul Test:**
1. **Unit Test (4 tests):**
   - `Tests\Unit\ExampleTest` (1 test): Uji dasar lingkungan testing.
   - `Tests\Unit\TranscriptServiceTest` (3 tests): Pengujian fungsi konversi nilai angka ke huruf mutu, kalkulasi predikat kelulusan, dan metrik persentase kehadiran tugas.
2. **Feature Test (147 tests):**
   - `CoreWorkflowFeatureTest` (22 tests): Alur kritis login multi-role, enrollment mata kuliah, unggah materi, pengumpulan tugas, penilaian dosen, dan penerbitan notifikasi.
   - `MahasiswaSecurityAccessTest` (21 tests) & `DosenSecurityAccessTest` (14 tests): Verifikasi proteksi hak akses dan isolasi data antar-peran.
   - `TranscriptControllerTest` (15 tests) & `TranscriptPolicyTest` (10 tests): Uji otorisasi transkrip kumulatif dan ekspor PDF resmi.
   - `PolicyAuthorizationTest` (10 tests) & `SecurityAttackSimulationTest` (5 tests): Pengujian proteksi terhadap serangan IDOR, injeksi privilege, dan perlindungan admin terakhir.
   - `MaterialUploadDownloadTest` (9 tests) & `FileDeletionCascadeTest` (6 tests): Pengujian integritas penyimpanan berkas dan penghapusan berkas fisik saat data induk dihapus.
   - `DashboardCacheAndEnvOptimizationTest` (7 tests): Pengujian caching dashboard admin dan proteksi pemanggilan `env()` di luar konfigurasi.
   - `CourseValidationTest` (5 tests) & `PaginationTest` (6 tests): Validasi form dan paginasi data.
   - `BugRegressionTest` (3 tests): Pengujian regresi atas 3 kasus bug nyata yang pernah terjadi pada proyek kelompok.

---

### 2. Buat satu test sengaja gagal. Baca keluarannya: baris mana yang menyebut berkas Anda?

**Jawaban:**  
Pengujian yang sengaja digagalkan (*deliberate failure*) dibuat untuk mengamati bagaimana pelapor galat (Collision / PHPUnit) menyajikan jejak baris kegagalan.

**Contoh Potongan Kode Uji yang Digagalkan:**
```php
public function test_sengaja_dibuat_gagal(): void
{
    $response = $this->get('/rute-palsu-tidak-ada');
    $response->assertStatus(200);
}
```

**Keluaran Laporan Galat di Terminal:**
```text
   FAIL  Tests\Feature\ContohGagalTest
  ⨯ sengaja dibuat gagal                                                        0.14s  
  ───────────────────────────────────────────────────────────────────────────────────  
   FAILED  Tests\Feature\ContohGagalTest > sengaja dibuat gagal                        
  Expected response status code [200] but received 404.
  Failed asserting that 404 is identical to 200.

  at tests/Feature/ContohGagalTest.php:16
     12|     public function test_sengaja_dibuat_gagal(): void
     13|     {
     14|         $response = $this->get('/rute-palsu-tidak-ada');
  >  15|         $response->assertStatus(200);
     16|     }
```

**Baris yang Menyebut Berkas Aplikasi:**
- Laporan terminal menunjuk secara langsung ke berkas lokal proyek kita:  
  `at tests/Feature/ContohGagalTest.php:16`
- Tanda panah (`>`) secara spesifik menandai baris 15–16 pada baris assertion `$response->assertStatus(200);`.
- **Kesimpulan Praktis:** Test runner modern Laravel secara otomatis menyaring seluruh tumpukan file internal pustaka framework (*vendor noise*) dan langsung menampilkan nama berkas serta nomor baris spesifik di direktori kode kita yang menjadi penyebab kegagalan assertion.

---

### 3. Buka `storage/logs/laravel.log`, cari satu exception lama. Telusuri stack trace-nya sampai menemukan baris pertama di `app/`.

**Jawaban:**  
Berkas catatan kesalahan pada `storage/logs/laravel.log` ditelusuri untuk menganalisis rekaman exception nyata yang pernah terjadi selama fase pengembangan (sebagaimana tercatat pada `docs/debugging.md` Kasus Bug 2).

**Pesan Exception yang Ditemukan:**
```text
[2026-09-21 07:29:44] testing.ERROR: SQLSTATE[23000]: Integrity constraint violation: 19 NOT NULL constraint failed: courses.description (Connection: sqlite, Database: .../database.sqlite, SQL: insert into "courses" ("code", "name", "description", "sks", "lecturer_id", "status", "updated_at", "created_at") values (MK835, Pemrograman Berorientasi Objek, ?, 3, 35, active, ...))
[stacktrace]
#0 .../vendor/laravel/framework/src/Illuminate/Database/Connection.php(794): Illuminate\Database\Connection->runQueryCallback(...)
#1 .../vendor/laravel/framework/src/Illuminate/Database/Connection.php(573): Illuminate\Database\Connection->run(...)
#2 .../vendor/laravel/framework/src/Illuminate/Database/Connection.php(537): Illuminate\Database\Connection->statement(...)
... (baris #3 s.d. #14 berada di dalam folder vendor/laravel/framework/) ...
#15 .../app/Http/Controllers/CourseController.php(57): Illuminate\Database\Eloquent\Model::__callStatic('create', Array)
#16 .../vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php(46): App\Http\Controllers\CourseController->store(...)
```

**Penelusuran Jejak Baris Pertama di `app/`:**
- Baris jejak teratas (#0 hingga #14) seluruhnya berasal dari direktori pustaka internal framework (`vendor/laravel/framework/...`). Baris tersebut hanyalah alur driver database PDO saat mengeksekusi sintaks SQL ke SQLite.
- Baris pertama yang merujuk pada kode aplikasi kita berada pada **baris jejak #15**:
  ```text
  app/Http/Controllers/CourseController.php:57
  ```
- **Akar Penyebab Masalah:** Baris 57 pada `CourseController.php` memanggil method `Course::create()` dengan data tanpa kolom `description`, sementara skema migrasi tabel `courses` menetapkan kolom tersebut bersifat `NOT NULL` tanpa nilai default.
- **Pelajaran Diagnostik:** Saat menghadapi tumpukan *stack trace* yang panjang, abaikan jejak awal yang berawalan `vendor/` dan cari baris pertama yang memuat path `app/`. Di baris itulah letak perintah buatan developer yang memicu terjadinya error.

---

### 4. Pasang `DB::listen()` di `AppServiceProvider`, buka halaman rekap nilai, baca log query-nya.

**Jawaban:**  
Pemantauan kueri SQL dilakukan dengan menyematkan query listener pada method `boot()` di `app/Providers/AppServiceProvider.php`:

```php
public function boot(): void
{
    \Illuminate\Support\Facades\DB::listen(function ($query) {
        \Illuminate\Support\Facades\Log::debug('SQL: ' . $query->sql, $query->bindings);
    });
}
```

Ketika halaman rekap nilai dan transkrip mahasiswa dibuka melalui rute dosen (`/dosen/transcript` atau `/transcripts/course/{course}`), berkas `storage/logs/laravel.log` mencatat runtutan kueri SQL berikut:

```text
[2026-11-23 15:04:43] testing.DEBUG: SQL: select * from "courses" where "id" = ? limit 1 ["1"]
[2026-11-23 15:04:43] testing.DEBUG: SQL: select "users".*, "course_user"."course_id" as "pivot_course_id", "course_user"."user_id" as "pivot_user_id" from "users" inner join "course_user" on "users"."id" = "course_user"."user_id" where "course_user"."course_id" = ? and "users"."id" = ? and "users"."deleted_at" is null limit 1 [1,"4"]
[2026-11-23 15:04:43] testing.DEBUG: SQL: select "id", "name", "nim_nip" from "users" where "users"."id" in (2) and "users"."deleted_at" is null
[2026-11-23 15:04:43] testing.DEBUG: SQL: select "id", "course_id", "title", "max_score", "due_at", "status" from "assignments" where "assignments"."course_id" = ? and "assignments"."course_id" is not null and "status" = ? order by "due_at" asc [1,"published"]
[2026-11-23 15:04:43] testing.DEBUG: SQL: select count(*) as aggregate from "notifications" where "notifications"."notifiable_type" = ? and "notifications"."notifiable_id" = ? and "read_at" is null ["App\\Models\\User",2]
```

**Evaluasi Mutu dan Efisiensi Kueri:**
1. **Bebas Masalah N+1:** Kueri relasi mahasiswa dan tugas memanfaatkan klausul `WHERE IN (...)` melalui teknik *eager loading* terpadu. Jumlah kueri tetap konstan O(1) dan tidak berlipat ganda meskipun jumlah mahasiswa dalam kelas bertambah banyak.
2. **Prinsip Minimisasi Data (*Data Minimization*):** Perhatikan klausul seleksi kolom:  
   `select "id", "name", "nim_nip" from "users"`  
   Data privat seperti kolom `email`, `password`, dan timestamp internal sengaja tidak ditarik dari database, sehingga mencegah potensi kebocoran data pribadi mahasiswa pada antarmuka transkrip nilai dosen.

---

## Break

Eksperimen subbab 14.3 dilakukan untuk menguji ketangguhan test suite, mengenali pola pengujian yang menipu (*false positive*), serta memahami dampak kesalahan teknis terhadap siklus pengujian otomatis.

Tabel berikut mencatat skenario yang dicoba, prediksi awal, dan fakta hasil pengujian sebenarnya:

| # | Yang dicoba | Prediksi | Hasil Sebenarnya |
|:---:|:---|:---|:---|
| **1** | Tulis test yang hanya `assertStatus(200)`, lalu hapus seluruh isi controller-nya | Test tetap berhasil lulus (hijau) meskipun seluruh isi controller sudah dihapus. | **Test tetap HIJAU (PASS)!**<br>Ini membuktikan bahaya pengujian yang menipu (*false positive*). Pengujian yang sekadar memeriksa kode status HTTP 200 tidak dapat membuktikan apakah logika penyimpanan database berjalan, relasi termuat, atau otorisasi bekerja. Pengujian yang bermakna wajib menyertakan validasi struktur data, efek di database (`assertDatabaseHas`), atau isi tampilan. |
| **2** | Hapus `Gate::authorize()` dari satu controller, jalankan test | Pengujian jalur penolakan akses (*negative test*) akan mendeteksi hilangnya proteksi dan menjadi merah. | **Test langsung GAGAL (MERAH): status 200 diterima padahal diharapkan 403!**<br>Pada pengujian `TranscriptControllerTest` dan `MahasiswaSecurityAccessTest`, saat baris otorisasi dihapus, assertion `assertForbidden()` langsung gagal karena pengguna yang tidak berhak ternyata diizinkan mengakses data. Ini membuktikan bahwa *negative test* adalah benteng utama penutup celah IDOR. |
| **3** | Hapus `RefreshDatabase`, jalankan seluruh test dua kali | Terjadi benturan data sisa dari pengujian pertama yang merusak independensi pengujian kedua. | **Test GAGAL: Terjadi galat tabrakan data `UNIQUE constraint failed`!**<br>Tanpa pembersihan oleh `RefreshDatabase`, record yang dibuat pada eksekusi pertama tetap tersimpan di database. Pada putaran kedua, pembuatan akun uji gagal karena duplikasi alamat email unik (`users.email`). Test suite menjadi rapuh dan tidak deterministik. |
| **4** | Tulis test yang bergantung pada data seeder, jalankan di CI | Pengujian akan gagal di lingkungan CI karena database pengujian dibangun bersih tanpa mengeksekusi seeder statis. | **Test GAGAL dengan pesan `ModelNotFoundException`!**<br>Pengujian yang mencari record statis (misalnya mencari `admin@kampuslms.test`) langsung crash di alur GitHub Actions. Pengujian yang tangguh wajib mandiri dengan membuat datanya sendiri menggunakan Model Factory. |
| **5** | Hapus `Storage::fake()`, jalankan test unggah | Berkas biner uji coba akan benar-benar terbuat dan mengotori direktori penyimpanan fisik server/laptop. | **Berkas sampah biner tertinggal di folder `storage/app/` fisik!**<br>File PDF tiruan benar-benar tersimpan di disk lokal. Jika dijalankan ratusan kali di runner CI/CD, kapasitas penyimpanan server akan habis terisi tumpukan berkas sampah pengujian. Pemanggilan `Storage::fake('local')` wajib dipasang agar operasi berkas hanya hidup di memori virtual sementara. |
| **6** | Rusak satu migrasi `down()`, jalankan test | Siklus reset dan migrasi ulang database oleh `RefreshDatabase` akan mengalami kegagalan fatal. | **Eksekusi rollback gagal dengan `RuntimeException` atau `QueryException`!**<br>`RefreshDatabase` mengandalkan method `down()` untuk membatalkan struktur tabel sebelum melakukan migrasi ulang. Jika `down()` rusak (tidak reversible), inisialisasi basis data pengujian terhenti dan seluruh test suite gagal dijalankan. |
| **7** | Tinggalkan `dd()` di controller, jalankan test | Eksekusi test runner akan terhenti seketika dan mencetak dump teks ke layar terminal. | **Test runner berhenti mendadak dengan kode keluar error (*Exit Code 1*)!**<br>Perintah `dd()` mematikan siklus hidup request PHP secara paksa. Akibatnya, test runner tidak menerima respons HTTP yang valid dan seluruh pengujian pada controller tersebut langsung gagal total. Inilah alasan mengapa `dd()` dan `dump()` dilarang keras masuk ke cabang utama / PR. |

---

## Checkpoint Minggu 14

Pertanyaan evaluasi konsep dan persiapan wawancara praktikum:

- **Peragakan: hapus satu fitur, tunjukkan test yang menjadi merah karenanya.**  
  *Jawaban:* Ketika baris otorisasi `Gate::authorize('viewStudentCourseTranscript', [$course, $student])` pada controller transkrip dihapus, feature test `dosen_cannot_view_transcript_in_other_lecturers_course` langsung berubah menjadi **MERAH** karena menerima status 200 OK bukannya 403 Forbidden.
- **Kenapa test yang hanya `assertStatus(200)` sering tidak bermakna?**  
  *Jawaban:* Karena status 200 hanya mengindikasikan bahwa server tidak melempar error crash, bukan membuktikan bahwa fitur bekerja benar. Bahkan controller kosong yang hanya mengembalikan string kosong sudah cukup membuat `assertStatus(200)` berwarna hijau tanpa pernah menguji logika bisnis di dalamnya.
- **Kenapa test jalur ditolak lebih penting daripada test jalur sukses di aplikasi ini?**  
  *Jawaban:* Pada aplikasi web multi-role seperti KampusLMS, celah keamanan fatal (seperti IDOR atau eskalasi wewenang) terjadi saat sistem lupa menolak pengguna yang tidak berhak. Test jalur sukses membuktikan fitur berjalan bagi pengguna sah, tetapi hanya test jalur ditolak (`assertForbidden`) yang dapat menjamin data rahasia tidak bisa diintip oleh pihak lain.
- **Apa fungsi `RefreshDatabase`? Kenapa migrasi harus reversible agar ia bekerja?**  
  *Jawaban:* `RefreshDatabase` bertugas mereset basis data ke kondisi awal sebelum setiap pengujian dijalankan agar antar-test tidak saling mencemari data (*test isolation*). Trait ini membutuhkan migrasi yang reversible karena proses reset dilakukan dengan memanggil method `down()` untuk membersihkan tabel secara tuntas sebelum dimigrasikan kembali.
- **Buka `docs/debugging.md`. Ceritakan satu bug: bagaimana Anda mempersempit penyebabnya?**  
  *Jawaban:* Pada kasus bug validasi mata kuliah (Kasus Bug 2), server crash 500 saat deskripsi dikosongkan. Wilayah dipersempit dengan memeriksa `storage/logs/laravel.log`, menelusuri stack trace ke baris pertama di `app/` (`CourseController.php:57`), dan menemukan bahwa `Course::create()` dieksekusi tanpa kolom description yang berstatus NOT NULL. Solusinya adalah melengkapi form request validation dan menguncinya dengan regression test.
- **Kenapa `dd()` tidak boleh masuk PR, sementara `Log::info()` boleh?**  
  *Jawaban:* `dd()` mematikan proses eksekusi program seketika dan mencetak dump data mentah ke antarmuka pengguna (merusak halaman web dan mematikan API). Sebaliknya, `Log::info()` tidak mengganggu alur respon aplikasi pengguna dan menuliskan informasi diagnostik secara aman ke berkas log server di latar belakang.
