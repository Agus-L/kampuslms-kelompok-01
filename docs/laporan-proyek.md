# Laporan Proyek Akhir (UAS) - KampusLMS Kelompok 01

**Mata Kuliah:** Pemrograman Web (`SI2514024`) · 3 SKS · Semester 5 (Ganjil 2026/2027)  
**Institusi:** Institut Teknologi Kalimantan (ITK)  
**Nama Aplikasi:** KampusLMS (Portal Pembelajaran Daring Berbasis Laravel 12)  
**Link Aplikasi Live (Produksi):** [https://kampuslms-kelompok-01-production.up.railway.app](https://kampuslms-kelompok-01-production.up.railway.app)  
**Penyusun:** Kelompok 01 (`Agus Liberty Purba`, `Anastasya Salsabila Khoirunnisa`, `Aliya Labibah`, `Aan Mardiah`, `Annisa Dwi Lestari Sonny`)  

---

## Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Analisis Kebutuhan](#2-analisis-kebutuhan)
3. [Perancangan](#3-perancangan)
4. [Implementasi](#4-implementasi)
5. [Pengujian](#5-pengujian)
6. [Keamanan](#6-keamanan)
7. [Deployment](#7-deployment)
8. [Refleksi](#8-refleksi)
9. [Pembagian Kerja](#9-pembagian-kerja)
10. [Lampiran](#10-lampiran)

---

## 1. Pendahuluan

### 1.1 Latar Belakang
Di banyak kampus, sistem pembelajaran daring seperti Moodle sering terasa terlalu berat, tampilannya kaku, dan susah disesuaikan dengan alur akademik kampus sendiri. Dari kondisi itu, mata kuliah Pemrograman Web (`SI2514024`) menugaskan tiap kelompok membangun sistem LMS yang lebih ringan bernama **KampusLMS** menggunakan **Laravel 12**.

Aplikasi ini dikerjakan bertahap dari Minggu 1 sampai Minggu 15. Targetnya bukan sekadar fitur bisa dibuka di laptop, tapi juga memastikan struktur datanya rapi di database, file tugas mahasiswa aman tidak bisa diintip lewat URL langsung, query database ringan saat data bertambah, pengiriman notifikasi berjalan di latar belakang (*queue*), serta aplikasi benar-benar bisa diakses publik memakai HTTPS.

### 1.2 Tujuan
1. Membangun aplikasi web perkuliahan untuk tiga peran pengguna (**Admin**, **Dosen**, dan **Mahasiswa**) yang tetap nyaman dipakai di layar laptop maupun HP.
2. Menerapkan pengamanan dan optimasi Laravel 12 dengan benar - mulai dari pembatasan hak akses per data (*Policy*), penyimpanan file di folder privat, antrean notifikasi asinkron (*Queue* agar web tidak lemot menunggu kirim email), REST API v1, sampai perbaikan query lambat.
3. Menghadirkan fitur unggulan kelompok (fitur diferensiasi) berupa **Ekspor Transkrip Nilai Akademik & Rekap Kedisiplinan Tugas ke PDF**.
4. Memastikan keandalan sistem lewat 160 pengujian otomatis (`PHPUnit`) serta uji alur lengkap dari awal sampai akhir langsung di server produksi Railway.

### 1.3 Ruang Lingkup
* **10 Fitur Wajib (`F1`–`F10`):** Login & pembagian peran, kelola pengguna, kelola mata kuliah, pendaftaran mahasiswa ke kelas (*enrollment*), unggah & unduh materi, buat & kumpul tugas, penilaian + komentar dosen, rekap nilai (*gradebook* dan rapor mahasiswa), notifikasi in-app + email via antrean (*queue*), serta dashboard masing-masing peran.
* **1 Fitur Diferensiasi Kelompok 01:** Ekspor transkrip nilai akademik dan persentase kedisiplinan pengumpulan tugas ke PDF siap cetak (memakai `barryvdh/laravel-dompdf`), lengkap dengan halaman web-nya untuk Mahasiswa, Dosen Pengampu (termasuk laporan terpadu semua kelas yang diajar), dan Admin.
* **Yang Tidak Dikerjakan (Di Luar Batas Proyek):** Fitur *video conference*, pembayaran SPP, *chat realtime* antar pengguna, aplikasi Android/iOS terpisah, atau arsitektur *multi-tenant*, karena sejak awal memang dilarang di kontrak proyek agar kualitas fitur inti tetap terjaga.

---

## 2. Analisis Kebutuhan

### 2.1 Peran Pengguna dan Hak Akses

Aplikasi membagi pengguna ke dalam tiga peran (`admin`, `dosen`, `mahasiswa`). Agar tidak ada peran yang bisa masuk ke halaman atau data orang lain, pengecekannya dipasang tiga lapis sekaligus:
* **Penjaga Halaman (`EnsureUserHasRole` Middleware):** Mengecek peran akun sebelum halaman dibuka (contoh: akun `mahasiswa` otomatis ditolak jika mencoba mengakses alamat `/admin/*`).
* **Penjaga Kepemilikan Data (*Laravel Policies*):** Mengecek apakah akun tersebut memang pemilik atau pengampu data itu (contoh: sesama `dosen`, Dosen A hanya boleh menilai kelasnya sendiri dan ditolak jika membuka submission kelas Dosen B).
* **Penyaringan Query (*Query Scoping*):** Menyaring data langsung dari query database di controller sehingga daftar kelas yang muncul selalu sesuai akun yang sedang login.

| Fitur / Kegiatan | Admin | Dosen | Mahasiswa |
|---|:---:|:---:|:---:|
| Login, Logout, & Lupa Kata Sandi | ✔ | ✔ | ✔ |
| Tambah, Ubah, & Hapus Pengguna | ✔ | ✘ | ✘ |
| Tambah, Ubah, & Hapus Mata Kuliah | ✔ | ✘ | ✘ |
| Daftarkan Mahasiswa ke Mata Kuliah | ✔ (Semua kelas) | ✔ (Hanya kelas yang diajar) | ✘ |
| Lihat Daftar Mata Kuliah | ✔ (Semua) | ✔ (Hanya yang diajar) | ✔ (Hanya yang diikuti) |
| Kelola & Unduh Materi | ✔ | ✔ (Hanya kelas yang diajar) | Lihat & Unduh (Kelas diikuti) |
| Buat, Ubah, & Hapus Tugas | ✔ | ✔ (Hanya kelas yang diajar) | Lihat tugas berstatus `published` |
| Kumpul & Revisi Tugas | ✘ | Lihat & Unduh punya mahasiswa di kelasnya | ✔ (Hanya milik sendiri & kelas diikuti) |
| Beri Nilai, Komentar, & Lihat Rekap Kelas | ✘ | ✔ (Hanya kelas yang diajar) | Lihat nilai milik sendiri |
| Lihat & Unduh Transkrip Nilai (PDF) | ✔ (Semua mahasiswa) | ✔ (Mahasiswa di kelasnya & rekap semua kelas) | ✔ (Hanya milik sendiri) |
| Buka Pusat Notifikasi | ✔ (Milik sendiri) | ✔ (Milik sendiri) | ✔ (Milik sendiri) |

### 2.2 Kebutuhan Fungsional
1. **Masuk & Keamanan Sesi:** Pengguna bisa login pakai email atau NIM/NIP. Tidak ada menu daftar akun bebas di halaman depan karena pembuatan akun khusus oleh Admin. Setiap kali gagal login, pesan error dibuat sama (*"Email/NIM/NIP atau kata sandi yang Anda masukkan salah"*) agar orang luar tidak bisa menebak email mana yang terdaftar.
2. **Pengelolaan Pengguna, Mata Kuliah, & Enrollment:** Admin dapat mencari pengguna lewat URL query string (`?q=...&role=...`), memakai navigasi huruf A–Z di layar desktop, serta melihat katalog mata kuliah interaktif (memakai komponen Livewire `CourseList` yang langsung mencari tanpa reload halaman). Pendaftaran mahasiswa ke kelas juga dibuat dinamis tanpa reload dan mencegah mahasiswa yang sama didaftarkan dua kali ke satu kelas.
3. **Materi & Pengumpulan Tugas:** Dosen bisa membagikan materi berupa file dokumen (PDF/PPT/PPTX/DOC/DOCX maks. 20 MB) atau link luar. Mahasiswa mengunggah tugas (maks. 5 MB) dengan catatan waktu otomatis: jika dikumpulkan sebelum tenggat (`due_at`), statusnya **Tepat Waktu**; jika lewat dan fitur terlambat diizinkan (`allow_late`), statusnya otomatis ditandai **Terlambat**; jika terlambat tidak diizinkan, tombol kumpul ditutup.
4. **Penilaian, Gradebook, & Transkrip PDF:** Dosen mengisi angka nilai (`0` sampai nilai maksimal tugas) dan catatan evaluasi. Nilai kelas otomatis terangkum di tabel matriks *Gradebook* dosen, rapor belajar mahasiswa, serta dapat dicetak menjadi transkrip resmi PDF.
5. **Notifikasi Otomatis:** Saat dosen menerbitkan tugas (`published`) atau memberi nilai, sistem mengirim notifikasi ke database (lonceng notifikasi di navbar yang memperbarui jumlah belum dibaca tiap 30 detik) dan email melalui antrean latar belakang (*queue*).
6. **REST API v1:** Tersedia akses API berbasis token (`Laravel Sanctum`) untuk autentikasi, melihat mata kuliah/materi/tugas, mengumpulkan tugas, memberi nilai, hingga membaca notifikasi sesuai kontrak `docs/api.md`.

### 2.3 Kebutuhan Non-Fungsional & Batasan Teknis
* **Keamanan File & Data:** File materi dan jawaban tugas mahasiswa ditaruh di folder privat (`storage/app/private/`), bukan di `public/` yang bisa dibuka siapa saja lewat browser. Setiap kali file ingin diunduh, file harus melewati controller yang memeriksa izin `Gate::authorize()` terlebih dahulu.
* **Kecepatan & Pencegahan Query Berulang (*N+1 Query*):** Masalah *N+1* terjadi kalau sistem mengambil 1 daftar tugas (1 query), lalu saat menampilkan tabel di halaman, Laravel diam-diam menembak query lagi satu per satu untuk mengambil nama mahasiswa tiap baris (*lazy loading*). Solusinya adalah **Eager Loading** (`with([...])`) agar semua data terkait diambil sekaligus dalam sedikit query. Di mode pengembangan dan testing, sistem mengaktifkan `Model::preventLazyLoading()` sebagai alarm otomatis bila ada query yang lupa di-*eager load*. Halaman daftar juga dipaginasi 15 data per halaman, dan halaman Rekap Nilai dijaga berjalan di bawah 15 query.
* **Tampilan & Ketahanan Sistem:** Halaman daftar yang masih kosong menampilkan komponen *empty state* (pesan ramah beserta tombol aksi, bukan tabel kosong membingungkan). Halaman error (`403` dilarang akses, `404` tidak ditemukan, `419` sesi form kadaluwarsa, `500` error server) memakai tampilan kustom agar pesan teknis internal Laravel tidak bocor ke layar. Teks antarmuka memakai bahasa Indonesia yang seragam, zona waktu `Asia/Makassar` (`WITA`), pilihan Mode Gelap & Mode Terang, serta tata letak responsif di layar HP (`360px`–`390px`).

---

## 3. Perancangan

### 3.1 Diagram Hubungan Data (ERD) & Aturan Database

Seluruh struktur tabel database tidak dibuat manual lewat antarmuka SQL, melainkan ditulis lewat file migrasi di `database/migrations/` agar seragam di laptop semua anggota tim maupun di server. Setiap file migrasi dipastikan punya method `down()` yang benar-benar menghapus tabel/kolom yang dibuat di `up()`, sehingga aman ketika perlu dibatalkan atau diulang (*rollback* / `migrate:refresh`).

```mermaid
erDiagram
    users ||--o{ course_user : "terdaftar_di"
    users ||--o{ courses : "mengampu"
    users ||--o{ materials : "mengunggah"
    users ||--o{ assignments : "membuat"
    users ||--o{ submissions : "mengumpulkan"
    users ||--o{ grades : "memberi_nilai"

    courses ||--o{ course_user : "memiliki_peserta"
    courses ||--o{ materials : "memiliki"
    courses ||--o{ assignments : "memiliki"

    assignments ||--o{ submissions : "menerima"
    submissions ||--o| grades : "dinilai_menjadi"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin|dosen|mahasiswa"
        string nim_nip UK "nullable"
        timestamp email_verified_at "nullable"
        timestamps created_at_updated_at
        softdeletes deleted_at "nullable"
    }

    courses {
        bigint id PK
        string code UK
        string name
        text description "nullable"
        tinyint sks
        bigint lecturer_id FK "restrictOnDelete"
        enum status "draft|active|archived"
        timestamps created_at_updated_at
    }

    course_user {
        bigint id PK
        bigint course_id FK "cascadeOnDelete"
        bigint user_id FK "cascadeOnDelete"
        timestamp enrolled_at "nullable"
        timestamps created_at_updated_at
    }

    materials {
        bigint id PK
        bigint course_id FK "cascadeOnDelete"
        bigint uploaded_by FK "cascadeOnDelete"
        string title
        text description
        enum type "file|link"
        string file_path "nullable"
        string original_name "nullable"
        unsignedbigint file_size "nullable"
        string mime_type "nullable"
        string external_url "nullable"
        timestamps created_at_updated_at
    }

    assignments {
        bigint id PK
        bigint course_id FK "cascadeOnDelete"
        bigint created_by FK "cascadeOnDelete"
        string title
        text instructions
        datetime due_at
        unsignedtinyint max_score "default 100"
        boolean allow_late "default true"
        enum status "draft|published"
        timestamps created_at_updated_at
    }

    submissions {
        bigint id PK
        bigint assignment_id FK "cascadeOnDelete"
        bigint user_id FK "cascadeOnDelete"
        string file_path
        string original_name
        unsignedbigint file_size
        text note "nullable"
        datetime submitted_at
        boolean is_late "default false"
        timestamps created_at_updated_at
    }

    grades {
        bigint id PK
        bigint submission_id FK "unique, cascadeOnDelete"
        bigint graded_by FK "restrictOnDelete"
        decimal score "5,2"
        text feedback "nullable"
        datetime graded_at
        timestamps created_at_updated_at
    }

    notifications {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at "nullable"
        timestamps created_at_updated_at
    }
```

*(Selain 8 tabel inti di atas, sistem juga memakai tabel bawaan Laravel dan Sanctum: `password_reset_tokens`, `sessions`, `cache`, `jobs`, dan `personal_access_tokens`).*

**Kenapa Aturan Tabel dan Indeksnya Dibuat Seperti Ini?**
* **Benteng Anti-Duplikat di Level Database (`unique`):**
  * `course_user` memakai `unique(['course_id', 'user_id'])` agar satu mahasiswa tidak mungkin masuk dua kali ke kelas yang sama, bahkan kalau validasi di kode terlewat atau tombol diklik dua kali berbarengan.
  * `submissions` memakai `unique(['assignment_id', 'user_id'])` agar satu mahasiswa cukup punya satu baris pengumpulan aktif per tugas (ketika mengirim revisi, baris dan file lama langsung diperbarui, bukan menumpuk data ganda).
  * `grades.submission_id` memakai `unique()` untuk mengunci hubungan satu-ke-satu (satu pengumpulan hanya boleh punya satu nilai).
* **Kapan Menolak Hapus (`restrictOnDelete`) vs Ikut Hapus (`cascadeOnDelete`):** Kolom `courses.lecturer_id` dan `grades.graded_by` memakai `restrictOnDelete()` supaya akun dosen tidak bisa dihapus begitu saja jika masih mengampu kelas atau pernah memberi nilai - kalau terhapus paksa, data kelas atau riwayat nilai mahasiswa akan ikut rusak. Sebaliknya, materi (`materials.course_id`) dan tugas (`assignments.course_id`) memakai `cascadeOnDelete()` karena memang bagian langsung dari mata kuliah tersebut; jika mata kuliah dihapus, materi dan tugas di dalamnya wajar ikut dibersihkan.
* **6 Indeks Performa (`2026_11_02_000001_add_performance_indexes_to_tables.php`):** Indeks bekerja seperti daftar isi pada buku - database tidak perlu membaca seluruh baris tabel dari awal sampai akhir (*full table scan*) saat memfilter data. Keenam indeksnya (`idx_courses_lecturer_status`, `idx_courses_status`, `idx_assignments_course_status`, `idx_submissions_user_id`, `idx_submissions_assignment_is_late`, `idx_grades_graded_at`) mempercepat query dashboard, cek keterlambatan tugas, dan pengurutan nilai.

### 3.2 Struktur Route Web (`routes/web.php`)
Alamat URL web dipisah per peran agar rapi dan aman. Pada rute dosen dan mahasiswa dipakai dua fitur route Laravel:
* **`shallow()`:** Membuat URL halaman detail anak lebih ringkas (misalnya `/dosen/materials/5` ketimbang `/dosen/courses/1/materials/5`), sambil tetap menjaga keamanannya lewat Policy.
* **`scopeBindings()`:** Mengecek kecocokan ID induk dan anak di URL. Misalnya, jika tugas ID `9` milik kelas ID `2`, lalu seseorang membuka `/dosen/courses/1/assignments/9`, Laravel otomatis memblokirnya dengan `404`.

| Grup Route | Awalan URL | Penjaga (Middleware) | Fitur yang Ditangani |
|---|---|---|---|
| **Umum / Guest** | `/`, `/tentang`, `/courses`, `/login`, `/forgot-password`, `/reset-password/{token}` | `web`, `guest` | Halaman depan, halaman tentang tim, katalog mata kuliah Livewire, login, dan reset kata sandi |
| **Semua Pengguna Login** | `/dashboard`, `/notifications`, `/notifications/{notification}`, `/notifications/mark-all-read` | `auth:sanctum,web` | Dashboard sesuai role dan halaman pusat notifikasi |
| **Admin** | `/admin/*` (`admin.`) | `auth:sanctum,web`, `role:admin` | Kelola pengguna (tanpa halaman `show`), kelola mata kuliah, enrollment peserta, dan lihat/unduh transkrip mahasiswa |
| **Dosen** | `/dosen/*` (`dosen.`) | `auth:sanctum,web`, `role:dosen` + `scopeBindings()` | Kelas yang diampu, kelola materi (+ download), kelola tugas, lihat & unduh submission, beri/ubah nilai & gradebook kelas, enrollment, serta transkrip kelas & rekap PDF semua kelas |
| **Mahasiswa** | `/mahasiswa/*` (`mahasiswa.`) | `auth:sanctum,web`, `role:mahasiswa` + `scopeBindings()` | Daftar kelas yang diikuti, baca/unduh materi, lihat tugas, kumpul/revisi/unduh tugas sendiri (tanpa fitur hapus), rapor nilai per kelas, dan transkrip kumulatif PDF |

### 3.3 Kontrak REST API v1 (`routes/api.php` & `docs/api.md`)
Selain halaman web, sistem menyediakan jalur **REST API v1** (mengembalikan data JSON untuk aplikasi lain atau pengujian `curl`) dengan awalan URL `/api/v1`. Autentikasinya menggunakan token **Laravel Sanctum** yang dikirim lewat header `Authorization: Bearer <token>`. Format balasan JSON sudah diseragamkan lewat *API Resource*: `{"data": ...}` untuk satu objek, ditambah `"meta"` (`current_page`, `last_page`, `total`) untuk daftar yang memakai halaman (paginasi). Saat terjadi error, status HTTP dibuat tegas: **`401`** (belum login atau token salah), **`403`** (login valid, tapi tidak berhak mengakses data tersebut), dan **`422`** (isian data tidak lolos validasi). Rincian contoh perintah `curl` lengkap ada di [api.md](api.md).

| Method | Endpoint | Siapa yang Boleh Akses | Controller & Penjelasan |
|---|---|---|---|
| `POST` | `/api/v1/auth/login` | Publik (dibatasi 5x/menit) | `Api\V1\AuthController@login` - mengembalikan token & data user |
| `POST` | `/api/v1/auth/logout` | Sudah login (`auth:sanctum`) | `Api\V1\AuthController@logout` - menghapus token aktif |
| `GET` | `/api/v1/me` | Sudah login (`auth:sanctum`) | `Api\V1\AuthController@me` - cek profil & role pengguna |
| `GET` | `/api/v1/courses` | Dosen / Mahasiswa | `Api\V1\CourseController@index` - MK yang diampu atau diikuti |
| `GET` | `/api/v1/courses/{course}` | Dosen pengampu / Mahasiswa peserta | `Api\V1\CourseController@show` - detail MK + jumlah materi & tugas |
| `GET` | `/api/v1/courses/{course}/materials` | Dosen pengampu / Mahasiswa peserta | `Api\V1\CourseMaterialController@index` - daftar materi |
| `GET` | `/api/v1/courses/{course}/assignments` | Dosen pengampu / Mahasiswa peserta | `Api\V1\CourseAssignmentController@index` - mendukung `?status=` & `?page=` |
| `POST` | `/api/v1/assignments` | Dosen pengampu | `Api\V1\AssignmentController@store` - buat tugas baru |
| `PUT/PATCH` | `/api/v1/assignments/{assignment}` | Dosen pemilik tugas | `Api\V1\AssignmentController@update` - ubah tugas |
| `DELETE` | `/api/v1/assignments/{assignment}` | Dosen pemilik tugas | `Api\V1\AssignmentController@destroy` - hapus tugas |
| `GET` | `/api/v1/assignments/{assignment}/submissions` | Dosen pemilik tugas | `Api\V1\AssignmentSubmissionController@index` - daftar pengumpulan |
| `POST` | `/api/v1/assignments/{assignment}/submissions` | Mahasiswa peserta MK | `Api\V1\AssignmentSubmissionController@store` - upload file multipart |
| `GET` | `/api/v1/submissions/{submission}` | Pemilik submission / Dosen pengampu | `Api\V1\AssignmentSubmissionController@show` - detail submission |
| `PUT` | `/api/v1/submissions/{submission}/grade` | Dosen pemilik tugas | `Api\V1\SubmissionGradeController@update` - simpan/perbarui nilai (`201` saat baru dibuat, `200` saat diperbarui) |
| `GET` | `/api/v1/notifications` | Sudah login (`auth:sanctum`) | `Api\V1\NotificationController@index` - daftar notifikasi milik sendiri |
| `POST` | `/api/v1/notifications/{id}/read` | Pemilik notifikasi | `Api\V1\NotificationController@markAsRead` - tandai sudah dibaca |

---

## 4. Implementasi

### 4.1 Teknologi yang Dipakai
* **Backend & Database:** Laravel 12 (`^12.0`), PHP 8.4 (di produksi & CI), database SQLite 3 (dengan setelan `busy_timeout` agar aman saat diakses bersamaan oleh web server dan queue worker).
* **Tampilan (Frontend):** Blade Templates (`<x-layout>`), Livewire 4 (`^4.4`), Vite 6, Tailwind CSS 4, plus styling kustom di `resources/css/app.css` untuk Mode Gelap/Terang dan menu *hamburger* di layar HP.
* **Autentikasi API & PDF:** Laravel Sanctum (`^4.0`) dan `barryvdh/laravel-dompdf`.
* **Antrean & Deployment:** Queue `database`, Supervisord (`2` worker `--queue=default,mail`), Docker, Apache 2.4 di Railway Cloud.
* **Alat Uji & Kerapian Kode:** PHPUnit (`^11.5`), GitHub Actions CI, Laravel Pint (`^1.13`), dan Laravel Debugbar (khusus lokal).

### 4.2 Susunan Kode & Pembagian Tugas per Folder
Agar kode tidak menumpuk di satu file, tanggung jawab aplikasi dipisah per folder:
1. **Pengaturan Aplikasi (`bootstrap/app.php`):** Mulai Laravel 12, file `Kernel.php` versi lama sudah tidak ada lagi. Pendaftaran middleware `role`, kepercayaan ke proxy HTTPS Railway (`trustProxies`), serta aturan balasan JSON error API (`401`, `403`, `422`) semuanya diatur dari sini.
2. **Validasi Input (`app/Http/Requests/`):** Seluruh pengecekan form web maupun API dipisahkan ke *Form Request* (`StoreCourseRequest`, `StoreMaterialRequest`, `StoreAssignmentRequest`, `GradeRequest`, dll.). Dengan memakai `$request->validated()`, controller hanya menerima kolom yang diizinkan dan otomatis membuang field sisipan dari luar.
3. **Penjaga Otorisasi (`app/Policies/`):** Ada 6 kelas Policy (`CoursePolicy`, `MaterialPolicy`, `AssignmentPolicy`, `SubmissionPolicy`, `GradePolicy`, `TranscriptPolicy`) yang dipanggil lewat `Gate::authorize()` di controller sebelum aksi dijalankan, misalnya memastikan dosen tidak menilai mata kuliah dosen lain.
4. **Layanan Perhitungan Akademik (`app/Services/TranscriptService.php`):** Semua rumus konversi nilai angka ke huruf mutu (`A`, `A-`, dst.), bobot IPK, sampai persentase ketepatan waktu pengumpulan tugas disatukan di file ini. Tujuannya supaya angka di halaman web dan cetakan PDF selalu sama persis dan mudah dirawat di satu tempat.
5. **Event, Listener, & Queue (`app/Events/`, `app/Listeners/`, `app/Notifications/`):** Saat dosen menerbitkan tugas (`AssignmentPublished`) atau memberi nilai (`SubmissionGraded`), listener mengirim notifikasi lewat **antrean (*queue*)**. Jadi browser pengguna langsung selesai loading tanpa menunggu server selesai mengirim email.
6. **Komponen Interaktif Livewire (`app/Livewire/`):** Menangani katalog pencarian mata kuliah (`CourseList`), daftar & pendaftaran peserta kelas (`EnrollmentManager`, `EnrollStudentList`), serta lonceng notifikasi (`NotificationBell`) secara dinamis tanpa reload penuh.

### 4.3 Keputusan Penting Selama Pengerjaan dan Alasannya

| No | Keputusan yang Diambil | Pilihan Lain yang Tidak Dipakai | Kenapa Kami Memilih Ini |
|---|---|---|---|
| 1 | **Memakai Blade + Livewire 4** | Membuat SPA terpisah (misal React/Vue) | Lebih cepat diselesaikan dan langsung terhubung dengan `@can` serta Policy di sisi server, tapi tetap bisa punya fitur interaktif (cari MK tanpa reload, kelola peserta, lonceng notifikasi) tanpa perlu merawat dua aplikasi frontend-backend terpisah. |
| 2 | **Memisahkan jalur antrean notifikasi (`viaQueues()`: `default` vs `mail`) + `busy_timeout`** | Menaruh notifikasi lonceng web & email di antrean yang sama | Waktu diuji langsung di server Railway (`docs/integrasi.md`), pengiriman email SMTP yang lambat sempat menyumbat worker sehingga notifikasi lonceng di web ikut tertahan. Dengan dipisah dan dijalankan dengan prioritas `--queue=default,mail` (kerjakan antrean `default` dulu baru `mail`), notifikasi lonceng langsung masuk seketika. Tambahan `busy_timeout = 5000` ms membuat SQLite (yang memakai 1 file database) mau menunggu sebentar jika Apache dan worker menulis bersamaan, daripada langsung error terkunci. |
| 3 | **Membagi IPK hanya dengan SKS mata kuliah yang sudah ada nilainya (`$totalCreditsGraded`)** | Membagi total bobot nilai dengan seluruh SKS yang diikuti | Sebelum diperbaiki, mahasiswa yang nilainya baru keluar 1 MK (nilai `A-`, 3 SKS) tapi ikut 5 MK lain yang belum dinilai (`16 SKS`) mendapat IPK `0.59` karena MK yang belum ada nilainya ikut jadi pembagi (seolah dapat `E`). Menghitung `$totalCreditsGraded` di `TranscriptService` membuat IPK akurat sekaligus tetap menampilkan jumlah total SKS yang diambil. |
| 4 | **Menyimpan file tugas di folder privat (`local`) & pakai `restrictOnDelete()` untuk dosen** | Menyimpan di `storage/app/public` & memakai `cascadeOnDelete()` | File di folder `public` bisa diunduh siapa saja yang menebak alamatnya tanpa login. Sedangkan `restrictOnDelete()` mencegah akun dosen yang masih punya kelas atau riwayat nilai terhapus secara tidak sengaja bersama seluruh data nilai mahasiswanya. |
| 5 | **Meng-cache statistik Dashboard Admin saja, tidak meng-cache nilai atau antrean tugas** | Meng-cache semua halaman dashboard | *Cache* (menyimpan hasil hitungan sementara selama 30 menit) dipasang di Dashboard Admin karena menghitung 9 angka rekap sekaligus, lalu otomatis dihapus (`Cache::forget`) lewat event model `saved`/`deleted` jika ada data berubah. Sebaliknya, nilai mahasiswa dan antrean tugas belum dinilai di dashboard dosen sengaja **tidak** di-cache supaya perubahannya langsung tampil seketika. |
| 6 | **Memindahkan semua `env()` ke folder `config/` & membatasi kolom query (`select()`)** | Memanggil `env()` langsung di seeder & mengambil semua kolom (`SELECT *`) | Saat produksi dijalankan `php artisan config:cache`, Laravel menggabungkan seluruh isi folder `config/` menjadi satu file cepat dan **berhenti membaca `.env`**, sehingga `env()` di luar `config/` menghasilkan `null`. Sementara `select(['users.id', 'users.name', 'users.nim_nip'])` mencegah kolom sensitif seperti `email` mahasiswa ikut terkirim ke JSON transkrip dosen. |

---

## 5. Pengujian

### 5.1 Cara Kami Menguji Aplikasi
Pengujian otomatis di proyek ini menggabungkan **Feature Test** (menjalankan simulasi request HTTP lengkap dari route, middleware, policy, controller, sampai ke database) dan **Unit Test** (menguji langsung logika perhitungan nilai di `TranscriptService`).

Supaya hasil test konsisten dan tidak mengotori komputer maupun server:
* **Database Bersih di Tiap Skenario (`RefreshDatabase` + `:memory:`):** Tiap satu test selesai, database sementara di RAM langsung dikosongkan dan dimigrasi ulang, lalu datanya dibuat khusus untuk test itu dengan *Factory* (jadi test tidak bergantung pada isi seeder).
* **Simulasi File & Email (`Storage::fake()` & `Notification::fake()`):** File dummy dan notifikasi hanya dibuat di memori selama test berjalan agar tidak menumpuk sampah file upload di folder proyek.
* **Menguji Penolakan (`403`, `401`, `422`), Bukan Sekadar Sukses (`200`):** Dalam 1 skenario test bisa dilakukan beberapa pemeriksaan (*assertions*): memastikan status ditolak (`403 Forbidden`), memastikan database tidak berubah, dan memastikan data pihak lain tetap aman. *BugRegressionTest* juga dibuat khusus sebagai pengunci agar bug yang pernah ditemukan tidak terulang saat ada teman mengedit kode lain.

### 5.2 Daftar Lengkap Berkas Pengujian (`160 tests, 652 assertions`)

| Jenis | Nama Berkas Test | Jumlah Test | Apa Saja yang Diuji |
|---|---|:---:|---|
| Feature | `CoreWorkflowFeatureTest.php` | 22 | Alur inti: login berhasil/gagal, pengalihan guest ke login, CRUD MK, pembatasan enrollment, unggah/unduh materi & tugas (termasuk penolakan lewat deadline & bukan pemilik), penilaian, dan notifikasi |
| Feature | `MahasiswaSecurityAccessTest.php` | 19 | Pengujian anti-IDOR seluruh rute Mahasiswa (#12–#23 di `docs/keamanan.md`) |
| Feature | `TranscriptControllerTest.php` | 15 | Akses web & PDF transkrip untuk Mahasiswa, Dosen, Admin, penolakan lintas kelas/peran, serta memastikan email mahasiswa tidak bocor di JSON |
| Feature | `DosenSecurityAccessTest.php` | 14 | Pengujian anti-IDOR seluruh rute Dosen (#1–#11 & #22 di `docs/keamanan.md`) |
| Feature | `TranscriptPolicyTest.php` | 10 | Pengujian aturan izin `TranscriptPolicy` antar peran dan antar mahasiswa |
| Feature | `MaterialUploadDownloadTest.php` | 9 | Unggah & unduh file materi maupun link eksternal memakai `Storage::fake()` |
| Feature | `NewFeaturesAndFixesTest.php` | 9 | Fitur lupa kata sandi, filter status, dan perbaikan temuan *peer review* PR #104, #122, dan #124 |
| Feature | `CustomErrorAndEmptyStateTest.php` | 7 | Halaman error kustom `403`, `404`, `419`, `500` tanpa bocoran detail sistem & tampilan data kosong (*empty state*) |
| Feature | `DashboardCacheAndEnvOptimizationTest.php` | 7 | Caching Dashboard Admin, pembersihan cache otomatis di 5 model, cek 0 pemanggilan `env()` di luar `config/`, dan `DemoAccountSeeder` |
| Feature | `FileDeletionCascadeTest.php` | 6 | Memastikan file fisik ikut terhapus saat materi atau mata kuliah dihapus |
| Feature | `NotificationFeatureTest.php` | 6 | Pengiriman & isolasi notifikasi, tombol tandai dibaca/semua dibaca, dan larangan mengubah notifikasi orang lain |
| Feature | `BugRegressionTest.php` | 5 | Pengunci agar 3 bug di `docs/debugging.md`, bug IPK MK belum dinilai, dan bentrok antrean email/database tidak kambuh lagi |
| Feature | `CourseValidationTest.php` | 5 | Validasi form mata kuliah (kode kembar, batas maksimal SKS, izin simpan kode lama saat edit) |
| Feature | `PolicyAuthorizationTest.php` | 5 | Pengecekan langsung 5 kelas Policy utama |
| Feature | `RoleMiddlewareTest.php` | 5 | Penolakan `403` jika mahasiswa/dosen mengakses rute Admin |
| Feature | `SecurityAttackSimulationTest.php` | 5 | Simulasi serangan *mass assignment*, manipulasi `lecturer_id`, dan larangan menghapus/menurunkan peran admin terakhir |
| Feature | `ApiV1FullContractTest.php` | 3 | Kepatuhan kontrak JSON REST API v1 Sanctum (auth, courses, assignments) |
| Feature | `PaginationTest.php` | 3 | Paginasi daftar pengguna, mata kuliah, dan pengumpulan tugas |
| Feature | `ExampleTest.php` | 1 | Cek halaman awal `/` dapat diakses |
| Unit | `TranscriptServiceTest.php` | 3 | Rumus konversi skor ke huruf mutu, predikat kelulusan IPK, dan hitungan persentase presensi tugas |
| Unit | `ExampleTest.php` | 1 | Unit test dasar |
| **Total** | **21 Berkas Pengujian** | **160** | **652 Assertions - Semua Lolos (0 Gagal, 0 Dilewati)** |

### 5.3 Hasil Pemeriksaan Terbaru
* **PHPUnit (`php artisan test` setelah perapian akhir):** `160 passed (652 assertions)` dalam `17.62s`. Artinya seluruh 160 skenario uji dan 652 titik pemeriksaan lolos tanpa ada yang gagal atau dilewati.
* **GitHub Actions CI (`.github/workflows/ci.yml`):** Robot pengecekan otomatis di GitHub yang aktif tiap ada push/Pull Request. Alurnya mengecek file `.env` tidak ikut ter-commit, menjalankan `migrate:fresh --seed`, menjalankan `migrate:refresh` (membuktikan seluruh method `down()` migrasi bekerja benar), lalu menjalankan `php artisan test --stop-on-failure`.
* **Skrip Uji Otorisasi Produksi (`scripts/test-authz.sh`):** **73 skenario lolos, 0 gagal** saat ditembakkan langsung ke server live Railway ([deployment.md](deployment.md)).
* **Uji Alur Penuh Produksi (7 Langkah Minggu 15):** Tercatat lengkap beserta bug yang sempat muncul dan perbaikannya di [integrasi.md](integrasi.md).

---

## 6. Keamanan

### 6.1 Cara Aplikasi Mengamankan Data (5 Lapis Perlindungan)
1. **Mencegah *Mass Assignment* (`app/Models/User.php`):** *Mass Assignment* terjadi kalau orang iseng menyisipkan input tambahan (misal `role=admin`) lewat Inspect Element saat mendaftar atau mengedit profil. Untuk mencegahnya, kolom `role` sengaja tidak dimasukkan ke `$fillable` (`['name', 'email', 'password', 'nim_nip']`) dan hanya boleh diisi eksplisit oleh controller Admin. Selain itu seluruh form memakai `$request->validated()`, bukan `$request->all()`.
2. **Keamanan Login & Sesi (`LoginController.php`):** Setiap login berhasil, ID sesi diganti baru (`session()->regenerate()`) untuk mencegah pembajakan sesi lama (*session fixation*), sesi dihapus bersih saat logout, dan pesan error saat login salah dibuat seragam.
3. **Pembatasan Request API (*Rate Limiting*, `AppServiceProvider.php`):** Login API dibatasi maksimal **5 kali/menit** per alamat IP (mencegah tebak password otomatis), sedangkan endpoint API lainnya dibatasi maksimal **60 kali/menit**.
4. **Penyimpanan File Privat (`storage/app/private/`):** Semua file materi dan tugas tidak ditaruh di folder publik (`public/`), melainkan harus melewati endpoint download dengan pengecekan `Gate::authorize('download', ...)`.
5. **Pengaman Lingkungan Produksi (`bootstrap/app.php` & `AppServiceProvider.php`):** `APP_DEBUG=false` (mencegah error detail kode/database muncul di browser user), pemaksaan protokol HTTPS (`URL::forceScheme('https')`), `trustProxies(at: '*')`, dan pemisahan format JSON untuk error API (`401`/`403`).

### 6.2 Penutupan 23 Titik Rawan IDOR (`docs/keamanan.md`)
**IDOR (*Insecure Direct Object Reference*)** adalah celah keamanan ketika pengguna yang sudah login iseng mengganti angka ID di URL browser - contohnya mahasiswa A mengganti `/mahasiswa/submissions/5` menjadi `/mahasiswa/submissions/6` untuk mengintip atau mengunduh file tugas milik mahasiswa B. Pada audit Minggu 5, kami mendata 23 rute yang berpotensi ditembus seperti ini, lalu seluruhnya dikunci dengan Policy dan Query Scoping di Minggu 7 serta dipetakan satu per satu ke automated test di [keamanan.md](keamanan.md):
* **Rute Dosen (#1–#11):** Akses detail kelas, materi, tugas, submission, gradebook, dan pemberian nilai dikunci oleh `CoursePolicy`, `MaterialPolicy`, `AssignmentPolicy`, `SubmissionPolicy`, dan `GradePolicy` (hanya dosen pengampu kelas tersebut yang diizinkan).
* **Rute Mahasiswa (#12–#20):** Akses kelas, materi, dan tugas dicek ke daftar enrollment mahasiswa, sedangkan melihat, mengunduh, dan merevisi submission dicek kepemilikan mutlak (`$submission->user_id === $user->id`) agar mahasiswa A selalu mendapat `403` jika membuka submission mahasiswa B.
* **Notifikasi & Filter Daftar (#21–#23):** Menandai notifikasi dibaca mewajibkan pemilik notifikasi yang sama (`403` jika milik orang lain), sementara halaman daftar kelas dosen dan mahasiswa disaring langsung dari relasi akun yang login (`taughtCourses()` dan `courses()`).

### 6.3 Bukti Keamanan Langsung di Server Produksi
Hasil pengecekan `curl` langsung ke server live Railway ([deployment.md](deployment.md)) membuktikan:
* Akses `/.env` → **`HTTP/2 404`** (file berisi password dan kunci rahasia tidak bisa dibuka dari internet).
* Akses `/storage/logs/laravel.log` dan `/composer.json` → **`HTTP/2 404`**.
* Akses `http://` otomatis dialihkan ke `https://` (`301`), `APP_DEBUG` bernilai `false`, dan seluruh unduhan submission terkunci oleh login & Policy.

---

## 7. Deployment

### 7.1 Spesifikasi Server Produksi
Aplikasi dijalankan di **Railway Cloud Platform** ([https://kampuslms-kelompok-01-production.up.railway.app](https://kampuslms-kelompok-01-production.up.railway.app)) memakai kontainer **Docker** (`kampuslms-kelompok-01/Dockerfile`, dengan *Root Directory* diarahkan ke `/kampuslms-kelompok-01` - artinya environment server dikemas menjadi satu paket terisolasi agar perilakunya di cloud sama persis dengan yang diuji di Docker):
* **OS & Web Server:** Debian 12 (Bookworm), Apache 2.4 (`mod_rewrite`, `headers`), Document Root `/var/www/html/public`.
* **Runtime & Database:** PHP 8.4.27, Node.js 20 (untuk `npm run build` Vite agar file CSS/JS terkompilasi rapi), dan SQLite 3 (`/var/www/html/database/database.sqlite`).
* **Worker & SSL:** **Supervisord** (`supervisord.conf`) berperan sebagai pengawas proses di dalam server yang menjalankan web server Apache sekaligus 2 proses worker (`kampuslms-worker_00` dan `kampuslms-worker_01`) secara terus-menerus - dan otomatis menghidupkan ulang jika salah satunya berhenti - dengan perintah `--queue=default,mail --sleep=3 --tries=3 --timeout=30 --max-time=3600`. Sertifikat HTTPS/SSL dipasang otomatis oleh Railway.

### 7.2 Cara Update & Deploy Ulang
Setiap kali branch `main` mendapat pembaruan (lewat merge Pull Request), Railway otomatis membangun ulang image Docker dan memperbarui aplikasi. Selain itu, disiapkan pula skrip `kampuslms-kelompok-01/deploy.sh` untuk standarisasi update manual dengan urutan: mengaktifkan mode maintenance (`php artisan down`), mengecek `.git` sebelum `git pull`, memasang library produksi tanpa library dev (`composer install --no-dev`), mengompilasi CSS/JS (`npm run build`), menjalankan migrasi baru (`migrate --force`), membuat shortcut folder storage (`storage:link`), meng-cache config/route/view supaya akses cepat, me-restart queue worker (`queue:restart`), lalu membuka kembali aplikasi (`php artisan up`). Panduan lengkap variabel lingkungan dan pembacaan log ada di [deployment.md](deployment.md).

### 7.3 Kendala Saat Deployment dan Cara Mengatasinya

| No | Kendala yang Terjadi | Penyebabnya | Solusi yang Diterapkan |
|---|---|---|---|
| 1 | **Build Railway gagal mengenali aplikasi Laravel** | Proyek Laravel berada di subfolder `/kampuslms-kelompok-01`, bukan langsung di root repositori GitHub. | Mengatur **Root Directory** di pengaturan Railway ke `/kampuslms-kelompok-01` dan menyesuaikan `Dockerfile`. |
| 2 | **Seeder produksi berhenti di tengah jalan (`Call to undefined method ...::sentence()`) & 16 test otorisasi error `404`** | `KampusLMSSeeder` memanggil `fake()->sentence()`, tapi di server produksi `composer install --no-dev` tidak memasang paket `fakerphp/faker` sehingga data tugas & submission tidak terbuat. | Memasang fallback di seeder, menyelaraskan `composer.lock` & PHP 8.4 di CI/Docker, lalu menjalankan `migrate:fresh --seed --force` di Railway sampai 73/73 uji `test-authz.sh` lolos. |
| 3 | **Skrip `deploy.sh` gagal saat `git pull`** | Di dalam kontainer Docker produksi tidak ada folder `.git`. | Menambahkan pengecekan `if [ -d .git ]` di `deploy.sh` agar langkah `git pull` dilewati jika berjalan di dalam container. |
| 4 | **Tampilan CSS/JS diblokir browser (*Mixed Content*)** | Railway meneruskan lalu lintas ke dalam container lewat HTTP biasa, sehingga Laravel mengira link asetnya pakai `http://`. | Menambahkan `trustProxies(at: '*')` di `bootstrap/app.php` dan `URL::forceScheme('https')` untuk mode produksi di `AppServiceProvider.php`. |
| 5 | **Notifikasi lonceng macet di produksi & database lock** | Email SMTP yang gagal/lambat menyumbat antrean yang sama dengan notifikasi in-app; 2 worker + Apache mengakses SQLite bersamaan. | Memisahkan channel via `viaQueues()`, memprioritaskan `--queue=default,mail`, dan menambah `busy_timeout = 5000` ms di `config/database.php`. |

---

## 8. Refleksi

### 8.1 Bagian yang Paling Menyita Waktu dan Pola Masalah yang Berulang
Jika melihat ke belakang dari riwayat commit (`git log`), catatan bug ([debugging.md](debugging.md)), catatan performa ([performa.md](performa.md)), dan uji integrasi ([integrasi.md](integrasi.md)), ada beberapa hal yang paling banyak menguras waktu kelompok kami:

1. **Menyelaraskan Lingkungan Lokal dengan Server Produksi & CI:**  
   Dari banyaknya commit perbaikan berulang pada `Dockerfile`, `deploy.sh`, `supervisord.conf`, dan workflow CI (`66737fd`, `0b48be5`, `2f7d112`, `4205618`, `96384b9`, `b33718f`, `ce32cb0`, `99943e8`, `7bc2aa9`), fase deployment ternyata jauh lebih menantang daripada membuat CRUD di laptop. Masalah-masalah seperti `faker` yang tidak ikut terpasang saat `--no-dev`, pemanggilan `env()` yang berubah jadi `null` setelah `config:cache`, perbedaan versi PHP 8.4, hingga server produksi (`main`) yang sempat tertinggal beberapa commit dari `dev` membuat kami bolak-balik memperbaiki area yang sama.
2. **Menambal Celah Keamanan & Logika pada Fitur Transkrip:**  
   Setelah fitur diferensiasi transkrip selesai dibuat, beberapa kali muncul temuan perbaikan di area yang sama - baik dari *peer review* kelompok lain (`c2ba491`, `6ce2b83`, `c421194`, `d24974c`, `8367047`) maupun uji integrasi (`a6f3e20`). Masalah utamanya berputar di pembatasan kolom query (`SELECT *` yang sempat membocorkan `email` mahasiswa), otorisasi peran pada tombol/route, hingga logika hitungan IPK ketika belum semua mata kuliah dinilai.
3. **Menunda Uji Tampilan HP Sampai Akhir Semester:**  
   Selama Minggu 1–14, kami terlalu fokus ke backend dan test otomatis. Baru saat uji integrasi Minggu 15 di layar HP (`390x844` dan `360x800`), banyak masalah tampilan baru ketahuan beruntun: navbar melebar keluar layar, grid kartu di dashboard memaksa lebar `450px` sehingga halaman bocor ke kanan, navigasi abjad A–Z di halaman pengguna menutupi tombol aksi tabel, lencana `"Belum Dinilai"` di dashboard dosen terpotong dan warnanya pudar di Mode Terang, serta beberapa form dan daftar tombol yang tidak mau turun baris.

### 8.2 Apa yang Berhasil dengan Baik
* **Keamanan Otorisasi & Test Regresi Sangat Terjaga:** Penggunaan 6 kelas Policy, `scopeBindings()`, middleware `role`, dan 160 automated tests terbukti menjaga aplikasi dari celah IDOR maupun error lama yang kambuh lagi. Uji otomatis ke server live Railway lewat `scripts/test-authz.sh` berhasil lolos **73/73 skenario**.
* **Optimasi Performa Terbukti Angkanya:** Mengaktifkan `Model::preventLazyLoading()`, memindah hitungan rata-rata langsung ke query database (`SQL COUNT/AVG` agar PHP tidak perlu menarik seluruh baris dulu ke memori), menambah 6 index, serta meng-cache Dashboard Admin benar-benar terasa hasilnya: waktu muat Rekap Nilai dosen turun dari **954 ms** menjadi **91.19 ms**, dan Dashboard Admin turun dari **666 ms** menjadi **52.10 ms**.
* **Kerja Tim & Respon Terhadap Peer Review:** Kontribusi commit di `git shortlog` tersebar merata di antara kelima anggota (masing-masing 31–51 commit di branch aktif), dan setiap catatan *peer review* dari kelompok lain benar-benar ditindaklanjuti menjadi perbaikan kode beserta test-nya.

### 8.3 Kegagalan Nyata yang Sempat Terjadi dan Pelajarannya
Kami tidak menutupi bahwa proyek ini sempat mengalami beberapa kegagalan nyata sebelum akhirnya stabil:
1. **IPK Mahasiswa Terbaca `0.59` Saat Uji Alur Penuh:** Saat diuji di Railway pada Minggu 15, akun mahasiswa yang mendapat nilai `82.50 (A-)` pada 1 mata kuliah (3 SKS) malah tertulis mendapat **IPK `0.59 (Kurang Memuaskan)`** karena 5 mata kuliah lain (`16 SKS`) yang belum ada nilainya ikut dijadikan pembagi IPK. Pelajarannya: kasus data setengah lengkap (sebagian sudah dinilai, sebagian belum) wajib dites sejak awal, bukan hanya saat semua data seeder sudah terisi penuh.
2. **Notifikasi In-App Hilang di Produksi Gara-Gara Antrean Email:** Di laptop, notifikasi terasa langsung masuk karena queue lokal memakai mode sinkron dan email hanya dicatat ke file log (`MAIL_MAILER=log`). Begitu masuk produksi memakai database queue dan email SMTP asli yang lambat/timeout, antrean notifikasi di web ikut macet tertahan di belakang job email. Pelajarannya: pekerjaan yang bergantung pada jaringan luar seperti email wajib dipisah antreannya (`viaQueues()`).
3. **Seeder Produksi Crash & Memicu 16 Error `404`:** Ketika `test-authz.sh` pertama kali dijalankan ke Railway, 16 test gagal `404` karena seeder berhenti di tengah jalan akibat `fakerphp/faker` tidak ada pada `composer install --no-dev`.
4. **Kebocoran Email di Payload JSON & Celah Unduhan Awal:** Sebelum audit keamanan dan *peer review*, query transkrip sempat mengirim atribut `email` mahasiswa secara utuh, dan rute download awal belum dipasangi `Gate::authorize()`.
5. **Kebiasaan Commit Awal yang Kurang Rapi:** Di minggu 1–3, masih ada pesan commit yang tidak jelas (seperti *"simpan pekerjaan lokal"* pada `843d4fe`) dan commit yang terlalu besar (misalnya `7918972` yang mengubah 8 file dan 1.074 baris sekaligus), yang menyulitkan proses review bila terjadi konflik.

### 8.4 Apa yang Akan Kami Lakukan Berbeda ke Depan
1. **Langsung Tulis Test Jalur Gagal & Kasus Kosong Bersamaan dengan Fiturnya:** Tidak menunggu Minggu 14 baru menulis test untuk error `403`, data kosong, atau mata kuliah yang belum dinilai.
2. **Pisahkan Antrean Job Berat Sejak Awal:** Pekerjaan kirim email atau ekspor tidak boleh dicampur ke satu antrean dengan notifikasi utama di dalam web.
3. **Commit Kecil per Fitur & Rutin Sinkron ke `main`:** Biasakan `git add -p` agar isi commit fokus, serta rutin menyinkronkan branch produksi supaya tidak tertinggal dari `dev`.
4. **Selalu Cek Tampilan HP & Mode Terang/Gelap di Setiap Perubahan UI:** Setiap kali menyentuh tampilan Blade atau CSS, langsung cek di ukuran `360px` supaya perapian responsif tidak menumpuk di pekan terakhir.

### 8.5 Catatan Evaluasi Pribadi (Bekal Pertanyaan Interview UAS)
Agar setiap anggota - khususnya penyusun laporan ini - siap saat ditanya langsung oleh penguji di Minggu 16, berikut lima poin refleksi yang perlu dipahami dari pengalaman mengerjakan proyek ini:
1. **Kenapa data `email` mahasiswa sempat bocor di `TranscriptController`?** Karena Eloquent mengambil seluruh kolom (`SELECT *`) saat memanggil relasi, sehingga kita belajar selalu membatasi kolom dengan `select([...])` setiap kali data dikirim ke JSON atau tampilan pihak lain.
2. **Apa perbedaan nyata antara environment lokal dan server Railway?** Di lokal banyak masalah tersembunyi (seperti `env()` yang masih terbaca, `faker` yang tersedia, dan email yang cuma masuk file log), sedangkan di produksi `config:cache`, `--no-dev`, dan antrean paralel langsung membongkar asumsi-asumsi tersebut.
3. **Apa bedanya test sekadar `assertStatus(200)` dengan test bermakna?** `assertStatus(200)` hanya mengecek halaman bisa dibuka tanpa crash, sedangkan test yang sebenarnya menjaga aplikasi adalah test yang memeriksa `assertForbidden()` (`403`) saat akses ilegal dan benar-benar berubah gagal (*merah*) ketika `Gate::authorize()` sengaja dimatikan.
4. **Bagaimana kami memverifikasi kode yang dibantu AI?** AI sangat membantu membuat kerangka awal atau merangkum struktur, tetapi tetap harus dicek ulang agar sesuai Laravel 12 (bukan Laravel 10 yang masih memakai `Kernel.php`), sesuai aturan tabel migrasi, dan lolos cek tampilan nyata di browser (seperti perbaikan CSS *mobile* dan kontras Mode Terang).
5. **Bagaimana pemahaman silang fitur rekan tim?** Sebelum presentasi UAS, tiap anggota mempelajari modul yang ditulis teman sekelompok (seperti `Dockerfile` & `supervisord.conf`, `TranscriptService`, migrasi indeks performa, serta `test-authz.sh`) agar paham keseluruhan alur sistem dari depan sampai server.

---

## 9. Pembagian Kerja

Pembagian tugas berikut ditulis jujur sesuai peran nyata di proyek, isi [README.md](../README.md), dan hasil pengecekan riwayat commit `git shortlog -sn --no-merges HEAD` (total **194 komit non-merge** pada branch aktif; catatan: jika digabung dengan seluruh branch historis dan komit merge hingga Minggu 13, tercatat 326 komit lintas cabang):

| No | Nama Anggota | NIM | Akun GitHub | Branch Kerja | Jumlah Komit (`HEAD`) | Bagian yang Dikerjakan |
|---:|---|---|---|---|:---:|---|
| 1 | **Agus Liberty Purba** | `10241005` | `Agus-L` | `liberty-1708` | **51** | Setup Docker & Railway, `deploy.sh`, CI/CD GitHub Actions, skema migrasi awal, autentikasi multi-peran & `bootstrap/app.php`, uji integrasi penuh di produksi & perbaikannya (`docs/integrasi.md`) |
| 2 | **Anastasya Salsabila Khoirunnisa** | `10241009` | `kh0oi` | `tasya-1009` | **47** | 5 kelas Policy utama (`Course`, `Material`, `Assignment`, `Submission`, `Grade`), controller transkrip & rekap presensi, CRUD mata kuliah, tampilan Dark/Light Mode + perapian *mobile view*, paginasi, dokumentasi API (`docs/api.md`), analisis debugging & uji regresi (`docs/debugging.md`), pengawalan CI, serta laporan proyek akhir & refleksi (`docs/laporan-proyek.md`) |
| 3 | **Aliya Labibah** | `10241007` | `10241007-ops` (`Aliya Labibah`) | `Aliya-Labibah` | **33** | CRUD materi & tugas beserta *Form Requests*, endpoint REST API v1, desain PDF transkrip landscape & laporan terpadu dosen, migrasi indeks performa database, komponen `x-empty-state` & halaman error kustom (`403`, `404`, `419`, `500`) |
| 4 | **Aan Mardiah** | `10241001` | `aanmardiah2306j` | `aan-mardiah` | **32** | Penyaringan query (*query scoping*) di semua halaman daftar & pencarian query string, perbaikan N+1 query (`docs/performa.md`), audit keamanan 23 titik IDOR (`docs/keamanan.md`), pengujian keamanan produksi, finalisasi dokumentasi teknis `docs/` & `README.md` |
| 5 | **Annisa Dwi Lestari Sonny** | `10241011` | `Dwi-ctrl` | `Dwi_11` | **31** | Pengaturan `$fillable` & pencegahan *mass assignment*, `TranscriptPolicy`, skrip uji otorisasi otomatis (`scripts/test-authz.sh`), caching Dashboard Admin + invalidasi otomatis, penyeragaman bahasa & format tanggal, pembersihan kode mati & Laravel Pint |

---

## 10. Lampiran

### 10.1 Tangkapan Layar Aplikasi Live & Bukti Pengujian
Seluruh gambar bukti tersimpan di folder `docs/screenshoot/`:

#### A. Antarmuka Aplikasi Produksi (Tampilan Desktop)
* **Halaman Autentikasi Admin:**  
  ![Login Admin](screenshoot/Langkah%202-Tugas%207/login-admin.png)
* **Dashboard Dosen:**  
  ![Dashboard Dosen](screenshoot/Langkah%202-Tugas%207/dashboard-dosen.png)
* **Dashboard Mahasiswa:**  
  ![Dashboard Mahasiswa](screenshoot/Langkah%202-Tugas%207/dashboard-mahasiswa-terdaftar.png)
* **Transkrip Nilai Akademik Mahasiswa:**  
  ![Transkrip Mahasiswa](screenshoot/Langkah%202-Tugas%207/transkrip-mahasiswa.png)

#### B. Bukti Deployment, Worker, & Keamanan Produksi (`cURL` & `test-authz.sh`)
* **Status Supervisord & Queue Worker Aktif di Produksi:**  
  ![Supervisor Running](screenshoot/Langkah%202-Tugas%204%20(bukti%20supervisor%20running).jpeg)
* **Eksekusi Deploy Ulang Sukses (`deploy.sh`):**  
  ![Deploy Ulang Sukses](screenshoot/langkah3-tugas3.png)
* **Verifikasi Keamanan `.env` Terblokir (`404 Not Found`):**  
  ![cURL .env 404](screenshoot/Langkah%204-Tugas%202/2-curl-env-404-not-found.png)
* **Verifikasi Redirect Otomatis HTTP ke HTTPS:**  
  ![cURL Redirect HTTPS](screenshoot/Langkah%204-Tugas%202/5-curl-redirect-http-to-https.png)
* **Ringkasan Akhir Uji Otorisasi Produksi (`test-authz.sh` - 73/73 Passed):**  
  ![Hasil Pengujian Otorisasi Bagian 6](screenshoot/Langkah%204-Tugas%202/6-Hasilpengujian.png)

#### C. Bukti Pengujian Tampilan Responsif Smartphone (*Mobile Views*)
* **Halaman Login (Mobile):**  
  ![Halaman Login Smartphone](screenshoot/Langkah%204-Tugas%202/Halaman-login.jpeg)
* **Dashboard Administrator (Mobile):**  
  ![Dashboard Admin Smartphone](screenshoot/Langkah%204-Tugas%202/Dashboard-admin.jpeg)
* **Dashboard Dosen (Mobile):**  
  ![Dashboard Dosen Smartphone](screenshoot/Langkah%204-Tugas%202/Dashboard-dosen.jpeg)
* **Dashboard Mahasiswa (Mobile):**  
  ![Dashboard Mahasiswa Smartphone](screenshoot/Langkah%204-Tugas%202/Dashboard-Mahasiswa.jpeg)

### 10.2 Keluaran Test Suite & Riwayat Kontribusi Terakhir

#### A. Keluaran `php artisan test` (Pasca Perapian Akhir Minggu 15)
```text
   PASS  Tests\Unit\ExampleTest (1 test)
   PASS  Tests\Unit\TranscriptServiceTest (3 tests)
   PASS  Tests\Feature\ApiV1FullContractTest (3 tests)
   PASS  Tests\Feature\BugRegressionTest (5 tests)
   PASS  Tests\Feature\CoreWorkflowFeatureTest (22 tests)
   PASS  Tests\Feature\CourseValidationTest (5 tests)
   PASS  Tests\Feature\CustomErrorAndEmptyStateTest (7 tests)
   PASS  Tests\Feature\DashboardCacheAndEnvOptimizationTest (7 tests)
   PASS  Tests\Feature\DosenSecurityAccessTest (14 tests)
   PASS  Tests\Feature\ExampleTest (1 test)
   PASS  Tests\Feature\FileDeletionCascadeTest (6 tests)
   PASS  Tests\Feature\MahasiswaSecurityAccessTest (19 tests)
   PASS  Tests\Feature\MaterialUploadDownloadTest (9 tests)
   PASS  Tests\Feature\NewFeaturesAndFixesTest (9 tests)
   PASS  Tests\Feature\NotificationFeatureTest (6 tests)
   PASS  Tests\Feature\PaginationTest (3 tests)
   PASS  Tests\Feature\PolicyAuthorizationTest (5 tests)
   PASS  Tests\Feature\RoleMiddlewareTest (5 tests)
   PASS  Tests\Feature\SecurityAttackSimulationTest (5 tests)
   PASS  Tests\Feature\TranscriptControllerTest (15 tests)
   PASS  Tests\Feature\TranscriptPolicyTest (10 tests)

  Tests:    160 passed (652 assertions)
  Duration: 17.62s
```

#### B. Keluaran `git shortlog -sn --no-merges HEAD`
```text
    51  Agus-L
    47  kh0oi
    33  Aliya Labibah
    32  aanmardiah2306j
    31  Dwi-ctrl
```

### 10.3 Rujukan Dokumen Teknis Pendukung
* [api.md](api.md) - Spesifikasi kontrak REST API v1 (Sanctum)
* [keamanan.md](keamanan.md) - Audit keamanan 5 lapis & 23 titik rawan IDOR beserta pemetaan test
* [performa.md](performa.md) - Pengukuran performa sebelum/sesudah, index database, paginasi, & caching
* [deployment.md](deployment.md) - Arsitektur server Railway, `deploy.sh`, Supervisord, & bukti uji `curl` + `test-authz.sh`
* [debugging.md](debugging.md) - Studi kasus 3 bug nyata, metode debugging 5 langkah, & uji regresi CI
* [integrasi.md](integrasi.md) - Laporan pengujian alur penuh 7 langkah di server produksi (Minggu 15)
