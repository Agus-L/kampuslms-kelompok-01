# Catatan Minggu 15

## Identitas Mahasiswa

Nama: Anastasya Salsabila Khoirunnisa  
NIM: 10241009  

---

## READ - Membaca dan Memahami Kode Anggota Lain

Kegiatan READ berfokus pada dua hal: (1) mempelajari alur fitur yang ditulis anggota lain agar bisa menjelaskan sistem secara utuh saat interview UAS, dan (2) menjalankan **Audit Menyeluruh (Prompt Pack 15.2 A)** memakai `php artisan route:list --except-vendor` (`99` rute terdaftar) serta struktur folder `app/`.

---

### 1. Fitur Buatan Anggota Lain yang Dipelajari

#### A. Alur Notifikasi Event-Driven, Pemisahan Antrean (`viaQueues()`), dan `Supervisord` (Agus Liberty)
- **File yang dibaca:** `app/Http/Controllers/Dosen/AssignmentController.php`, `app/Listeners/SendAssignmentPublishedNotification.php`, `app/Listeners/SendSubmissionGradedNotification.php`, `app/Notifications/AssignmentPublishedNotification.php`, `app/Notifications/SubmissionGradedNotification.php`, `app/Livewire/NotificationBell.php`, dan `supervisord.conf`.
- **Alur kerjanya:**
  1. Saat dosen menerbitkan tugas (`AssignmentController@store` dengan status `published`), controller memanggil `event(new AssignmentPublished($assignment))` lalu langsung me-redirect halaman tanpa menunggu proses pengiriman email selesai.
  2. Listener `SendAssignmentPublishedNotification` mengimplementasikan `ShouldQueue`, sehingga tugas pengiriman notifikasi masuk dulu ke tabel `jobs`. Di dalam `handle()`, listener mengambil mahasiswa kelas secara bertahap per 100 orang (`chunk(100, ...)`) supaya RAM tidak habis kalau peserta kelas ratusan.
  3. Class `AssignmentPublishedNotification` dan `SubmissionGradedNotification` sama-sama mengimplementasikan `ShouldQueue` (`tries = 3`, `backoff = 10` detik) dan mengirim ke dua jalur sekaligus: `database` (lonceng notifikasi di navbar) dan `mail` (email mahasiswa).
  4. Method `viaQueues()` memisahkan antrean keduanya: `'database' => 'default'` dan `'mail' => 'mail'`. Tujuannya supaya kalau pengiriman email SMTP di server produksi lambat atau gagal, antrean notifikasi lonceng di web tidak ikut macet di belakang job email.
  5. Di `supervisord.conf`, web server Apache dijalankan bersamaan dengan 2 worker (`numprocs=2`) memakai perintah `--queue=default,mail --sleep=3 --tries=3 --timeout=30 --max-time=3600`. Artinya worker akan menghabiskan semua antrean `default` (notifikasi web) terlebih dahulu sebelum memproses `mail`.
  6. Pada `SubmissionGradedNotification::toArray()`, payload JSON di database sengaja hanya menyimpan `grade_id`, `submission_id`, judul, dan pesan umum tanpa menyertakan angka `score` atau `feedback` agar data nilai tidak bocor di data notifikasi.
  7. Di sisi tampilan, komponen Livewire `NotificationBell` menghitung `auth()->user()->unreadNotifications()->count()` dan menyinkronkan jumlahnya secara berkala.

#### B. Caching Dashboard Admin dengan Auto-Invalidation & `TranscriptPolicy` (Annisa Dwi)
- **File yang dibaca:** `app/Http/Controllers/DashboardController.php`, `app/Models/User.php`, `app/Models/Course.php`, `app/Policies/TranscriptPolicy.php`, dan `app/Providers/AppServiceProvider.php`.
- **Alur kerjanya:**
  1. Di `DashboardController@adminDashboard`, 9 statistik jumlah data (`total_users`, `total_admin`, `total_dosen`, `total_mahasiswa`, `total_courses`, `active_courses`, `total_materials`, `total_assignments`, `total_submissions`) dibungkus `Cache::remember('admin.dashboard.stats', now()->addMinutes(30), ...)`.
  2. Agar angka statistik tidak basi (*stale*) ketika ada data baru selama 30 menit tersebut, model terkait (`User`, `Course`, `Material`, `Assignment`, `Submission`) memanggil `Cache::forget('admin.dashboard.stats')` di event `booted()` (`static::saved`, `static::deleted`, dan `static::restored` pada `User`).
  3. Di `Course::booted()`, saat mata kuliah dihapus (`static::deleting`), sistem menghapus materi dan tugas anak satu per satu lewat model (`$material->delete()`, `$assignment->delete()`) dan membersihkan direktori fisik `materials/courses/{id}` di disk `local`. Alasannya, `cascadeOnDelete()` di database hanya menghapus baris SQL tanpa memicu event Eloquent untuk menghapus file fisiknya.
  4. `TranscriptPolicy` didaftarkan ke `Gate::define(...)` di `AppServiceProvider` untuk mengatur 4 ability (`viewStudentCourseTranscript`, `exportStudentCourseTranscript`, `viewCumulativeTranscript`, `exportCumulativeTranscript`): Admin bisa melihat semua mahasiswa, Dosen hanya bisa melihat mahasiswa yang terdaftar di mata kuliah yang ia ampu (ditolak untuk transkrip kumulatif lintas MK), dan Mahasiswa hanya boleh membuka datanya sendiri.

#### C. Komponen `x-empty-state` & Halaman Error Kustom (Aliya Labibah) dan Katalog Livewire (Aan Mardiah / Tim)
- **File yang dibaca:** `resources/views/components/empty-state.blade.php`, `app/Livewire/Courses/CourseList.php`, dan `app/Http/Controllers/CourseController.php`.
- **Alur kerjanya:**
  1. Komponen Blade `x-empty-state` menerima props `icon`, `title`, `message`, `actionUrl`, `actionLabel`, `secondaryUrl`, `secondaryLabel`, `compact`, dan `dashed`, sehingga seluruh halaman daftar punya tampilan kosong yang seragam lengkap dengan tombol aksi lanjut.
  2. `App\Livewire\Courses\CourseList` melayani halaman katalog `/courses` dengan properti `#[Url(as: 'q')]` dan `#[Url]` (filter tetap lewat query string URL, bukan session), `resetPage()` saat input pencarian berubah agar tidak nyangkut di halaman 2 yang kosong, serta query `with('lecturer')` dan `withCount(['materials', 'assignments'])`.

---

### 2. Hasil Audit Menyeluruh (Penerapan Prompt Pack 15.2 A)

Pemeriksaan terhadap output `php artisan route:list --except-vendor` (`99` route) dan struktur folder `app/`:

1. **Apakah ada route yang terdaftar tetapi tidak tertaut dari mana pun?**
   - Ditemukan route `GET /register` (`routes/web.php:88`) yang tidak ada tombolnya di navbar maupun form login. Namun setelah dibaca isinya, route tersebut sengaja dipertahankan sebagai pengaman: bila ada pengguna mengetik `/register` langsung di browser, Laravel mengarahkan ke `/login` dengan pesan bahwa pendaftaran akun khusus dilakukan oleh Admin.
2. **Apakah ada pola penamaan / struktur folder yang kurang konsisten?**
   - Di `app/Http/Controllers/`, `CourseController` dan `UserController` diletakkan langsung di folder utama controller, sementara `Admin/EnrollmentController` dan `Admin/TranscriptController` sudah memakai subfolder `Admin/` (mengikuti pola `Dosen/*` dan `Mahasiswa/*`).
   - Pada API vs Web pengumpulan tugas, validasi dan disk penyimpanan juga berbeda: Web (`Mahasiswa/SubmissionController.php:132`) menyimpan file ke disk privat `'local'` (`storage/app/private`), sedangkan API (`Api/V1/AssignmentSubmissionController.php:83`) masih menyimpan ke `'public'` (`$file->store('submissions', 'public')`) dengan batas ukuran `max:20480` (20 MB di API vs 5 MB `max:5120` di Web).
3. **Apakah ada perbedaan fitur antar modul serupa?**
   - Halaman katalog `/courses` (`Livewire\Courses\CourseList`) mendukung pencarian nama dosen pengampu sekaligus nama/kode MK dengan 9 kartu per halaman, sedangkan `/admin/courses` (`CourseController@index`) memakai pagination 15 per halaman tanpa pencarian nama dosen, dan `Dosen\GradeController@rekap` memakai `paginate(20)`.
   - Di `CourseController@index` baris 33-34, query pencarian memakai `->where('name', 'like', ...)->orWhere('code', 'like', ...)` tanpa pembungkus closure `where(function ($sub) { ... })`, dan masih menyisakan komentar blok kode lama (`KODE RUSAK`) dari modul sebelumnya.
4. **Apakah ada controller yang jauh lebih gemuk dari yang lain?**
   - Logika perhitungan nilai akhir, IPK, dan presensi tugas sudah dipindahkan dengan baik ke `app/Services/TranscriptService.php` (`540` baris), sehingga `TranscriptController` menjadi tipis (`98`-`148` baris untuk Admin, Mahasiswa, dan Dosen).
   - Controller yang paling padat adalah `Dosen/GradeController@rekap` (`168` baris karena merakit matriks nilai mahasiswa dan statistik SQL aggregate) dan `DashboardController` (`134` baris karena menangani 3 peran sekaligus: Admin, Dosen, Mahasiswa).

---

### 3. Pertanyaan yang Belum Terjawab / Temuan Penting dari READ

1. **Mengapa `Api\V1\AssignmentSubmissionController@store` (baris 83) masih menggunakan disk `'public'` bukan `'local'`, dan apakah ada endpoint API download yang mengimbanginya?** Saat dicek di `route:list`, API v1 belum menyediakan route khusus download submission (hanya `show` JSON yang di payload-nya ikut menampilkan `student` beserta `email`). Perlu konfirmasi ke penulis API apakah penyimpanan disk `'public'` di endpoint API akan disamakan menjadi `'local'` agar file tugas tidak terbuka di folder publik.
2. **Apakah filter `?q=...&status=...` di `CourseController@index` berisiko bocor saat digabung?** Karena `orWhere('code', ...)` tidak dibungkus dalam satu grup kurung `where(function ($q) { ... })`, secara SQL kondisi `status = ...` hanya mengikat ke bagian `OR` terakhir (`code LIKE ... AND status = ...`), bukan ke `name LIKE ...`.

---

## BREAK - Uji Ketahanan Aplikasi (8 Skenario)

Pengujian dijalankan pada database SQLite `:memory:` yang bersih (simulasi HTTP request Laravel dan pengecekan kode langsung) tanpa mengubah data kerja proyek.

| # | Yang Dicoba | Prediksi Awal | Apa yang Terjadi Sebenarnya (Hasil Pengamatan Nyata) |
| :---: | :--- | :--- | :--- |
| **1** | `migrate:fresh` tanpa seeder, buka seluruh halaman | Halaman bisa dibuka tanpa error 500 dan menampilkan pesan data kosong yang jelas. | **Berhasil `200 OK` di semua halaman.** `/courses`, `/admin/courses`, `/admin/users?q=...`, `/dosen/courses`, `/dosen/transcript`, `/mahasiswa/courses`, `/mahasiswa/transcript`, dan `/notifications` menampilkan komponen *empty state* lengkap dengan ikon, penjelasan, serta tombol aksi. Catatan: pada `dashboard/dosen.blade.php` dan `dashboard/mahasiswa.blade.php`, kotak kosong baru menampilkan teks paragraf sederhana (belum memakai `<x-empty-state>` dengan tombol aksi langsung), sedangkan statistik Admin aman menampilkan angka `0`. |
| **2** | Buat mata kuliah tanpa mahasiswa, buka rekap nilai | Tidak muncul error pembagian dengan nol (*Division by Zero*). | **Aman `200 OK`, tidak ada pembagian dengan nol.** Pada `/dosen/courses/{course}/grades`, saat belum ada tugas tampil empty state `"Belum Ada Penugasan"`; saat ada 1 tugas tetapi 0 mahasiswa tampil empty state `"Belum Ada Mahasiswa Terdaftar"` dengan statistik atas `-`. Di `TranscriptService` (`getLecturerCoursesData` dan `getStudentCumulativeData`), kondisi 0 mahasiswa/0 MK dicegah dengan pengecekan `> 0` (`avg_score = null`, `pass_rate = 0.0`, `gpa = 0.0`). |
| **3** | Buat tugas dengan deadline kemarin, coba kumpulkan | Jika `allow_late = true` boleh kumpul dan bertanda Terlambat; jika `allow_late = false` ditolak. | **Web & API konsisten menolak `allow_late = false`, tetapi berbeda mekanisme.** Web menerima `allow_late = true` (`302`, tersimpan `is_late = true`) dan menolak `allow_late = false` dengan `403 Forbidden` (via `SubmissionPolicy`). API menerima `allow_late = true` (`201`, `"is_late": true`) dan menolak `allow_late = false` dengan `422 ValidationException` (`"Tenggat waktu pengumpulan tugas telah lewat."`). Perbedaan lain: Web memakai `updateOrCreate` agar mahasiswa bisa revisi di form upload, sedangkan API menolak upload kedua (`422`) dan masih menyimpan berkas ke disk `'public'`. |
| **4** | Nama mata kuliah 200 karakter, nama berkas panjang sekali | Validasi menyimpan data dengan aman tanpa error dan tampilan tidak pecah. | **Data tersimpan penuh (`200` karakter pada MK, `129` karakter pada `original_name`), status `302` sukses.** Di `submissions/show.blade.php`, nama berkas panjang sudah diberi `max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap` agar tidak merusak kotak info. Namun di `resources/css/app.css`, class `.course-nama` belum memakai `overflow-wrap: anywhere` / `word-break: break-word`; teks 200 karakter *dengan spasi* turun baris aman, sedangkan teks 200 karakter *tanpa spasi sama sekali* berisiko melebarkan kartu mata kuliah. |
| **5** | Buka aplikasi di layar HP (`360x800` / `390x844`) | Tidak ada tabel atau navbar yang melebar keluar layar HP. | **Temuan awal sempat bermasalah lalu sudah dirapikan.** Sebelum diperbaiki, navbar atas melebar keluar layar, navigasi huruf A-Z menutupi tombol aksi, dan lencana `"Belum Dinilai"` di Dashboard Dosen terpotong serta pudar di Light Mode. Setelah penambahan menu hamburger responsif (`layout.blade.php`, `app.js`), `overflow-x: auto` pada tabel, `flex-wrap`, dan penyesuaian kontras warna di `resources/css/app.css`, tampilan di layar HP (`360x800`) berjalan rapi tanpa horizontal overflow pada halaman. |
| **6** | Akses `/dashboard` tanpa login | Otomatis dialihkan ke `/login`, bukan error `500`. | **Aman.** Permintaan browser `GET /dashboard` tanpa login langsung menghasilkan `HTTP 302` dengan header `Location` menuju `/login`. Permintaan JSON ke `/api/v1/me` tanpa token juga langsung mengembalikan status `401` JSON (`{"message":"Unauthenticated."}`). |
| **7** | Ubah `APP_TIMEZONE` (misal ke `Asia/Jakarta`), periksa seluruh tampilan tanggal | Seluruh jam dan label zona waktu berubah mengikuti pengaturan `APP_TIMEZONE`. | **Ditemukan ketidakkonsistenan label zona waktu.** Di 15 baris view Blade (termasuk `dashboard/dosen.blade.php`, `dashboard/mahasiswa.blade.php`, `submissions/show.blade.php`, `assignments/*`, dan `materials/*`), akhiran teks `' WITA'` ditulis statis (*hardcoded*), bukan diambil dinamis dari timezone aplikasi. Jadi saat `config(['app.timezone' => 'Asia/Jakarta'])` diuji pada tampilan `/mahasiswa/submissions/{id}`, label di layar tetap mencetak `01 Dec 2026, 20:47 WITA`. Selain itu, SQLite menyimpan kolom datetime tanpa offset zona waktu, sehingga data lama tetap terbaca sebagai angka jam yang sama meski timezone aplikasi diubah. |
| **8** | Matikan queue worker, kumpulkan tugas / terbitkan tugas / beri nilai | Aksi dosen dan mahasiswa di web tetap berhasil; hanya notifikasi in-app dan email yang tertunda. | **Aplikasi tetap berjalan lancar (`302` sukses tanpa error/timeout).** Saat `QUEUE_CONNECTION=database` aktif tanpa menjalankan worker (`php artisan queue:work`), penerbitan tugas baru dan penilaian submission tetap selesai seketika. Sebanyak `2` job antrean (`SendAssignmentPublishedNotification` dan `SendSubmissionGradedNotification`) tertahan rapi di tabel `jobs` (antrean `default`) dengan tabel `notifications` sementara masih `0`, lalu otomatis terkirim begitu worker dijalankan kembali. |

---

## Keterkaitan dengan Prompt Pack Minggu 15

Dari 4 prompt di subbab 15.2 modul, ada 2 prompt yang berkaitan langsung dengan kegiatan READ dan BREAK di atas:

1. **Prompt A (Audit Menyeluruh `route:list` dan `app/`):**
   Dipakai pada bagian **READ** untuk memeriksa keseluruhan rute (`99` rute) dan struktur folder `app/`. Dari audit ini ditemukan alasan keberadaan route `/register` (redirect keamanan), ketidakkonsistenan letak folder controller Admin (`UserController` & `CourseController` di root vs `Admin/*`), kode komentar lama + `orWhere` tanpa kurung di `CourseController@index`, serta perbedaan penyimpanan file Web (`local`) vs API (`public`).
2. **Prompt B (Uji Empty State untuk Nol Data, Normal, dan Sangat Banyak):**
   Dipakai pada **BREAK #1 dan #2** untuk memeriksa apakah tiap halaman daftar punya pesan dan tombol aksi yang jelas saat data masih `0` baris. Hasilnya, halaman utama daftar sudah memakai `<x-empty-state>` yang konsisten dengan tombol CTA (misal `+ Tambah Mata Kuliah`, `+ Daftarkan Mahasiswa`), sementara bagian kosong pada `dashboard/dosen.blade.php` dan `dashboard/mahasiswa.blade.php` masih menggunakan paragraf teks biasa tanpa tombol aksi langsung.

*(Prompt C untuk persiapan presentasi dan Prompt D untuk kerangka refleksi laporan proyek tidak dipakai di catatan ini karena keduanya berfokus pada BUILD #8 dan Minggu 16, bukan READ & BREAK.)*

---

## Kesimpulan Singkat untuk Dipahami

1. **Alur Asinkron & Queue:** Pemisahan queue `'database' => 'default'` dan `'mail' => 'mail'` di `viaQueues()` ditambah `Supervisord` (`--queue=default,mail`) memastikan notifikasi web tidak terhambat antrean email yang lambat, dan saat worker mati aplikasi web tetap normal.
2. **Caching & Penghapusan Data:** Statistik Admin di-cache 30 menit dan dibersihkan otomatis lewat model event `saved`/`deleted`, sedangkan file fisik di disk `local` dihapus manual pada event `deleting` karena `cascadeOnDelete()` di SQL tidak menghapus berkas di folder storage.
3. **Poin Perbaikan / Temuan Jujur dari Uji Ketahanan:** Meskipun seluruh fitur inti, empty state utama, pembagian dengan nol, pengalihan login, dan tampilan HP berjalan aman, masih ada catatan kecil yang layak diketahui saat tanya jawab UAS: label `' WITA'` di 15 baris Blade masih statis saat `APP_TIMEZONE` diubah, `.course-nama` belum memiliki `overflow-wrap: anywhere` untuk kata 200 karakter tanpa spasi, dan endpoint upload API masih mengarah ke disk `'public'`.
