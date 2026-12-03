# Catatan Praktikum Minggu 13: Kolaborasi, Version Control, dan Peer Review

**Nama:** Aliya Labibah  
**NIM:** 10241007  
**Mata Kuliah:** Pemrograman Web (KampusLMS | Laravel 12)  
**Kelompok:** 01 (KampusLMS)

---

## READ — Baca Riwayat Kelompok Anda (30 Menit)

Audit riwayat Git dilakukan langsung pada repositori `kampuslms-kelompok-01` menggunakan perintah berikut:

```bash
git log --oneline --graph --all
git shortlog -sn
git shortlog -sn --all
git log --pretty='%an' | sort | uniq -c
```

---

### 1. Berapa commit atas nama Anda? Tunjukkan `git shortlog -sn`.

Berdasarkan hasil perintah `git shortlog -sn` pada branch kerja aktif (`HEAD` / `Aliya-Labibah`) dan `git shortlog -sn --all` di seluruh cabang proyek:

```text
# git shortlog -sn (HEAD):
    85  kh0oi
    63  Aliya Labibah
    57  Agus-L
    55  Dwi-ctrl
    47  Agus L Purba
    43  aanmardiah2306j
    29  Aan Mardiah

# git shortlog -sn --all (mencakup seluruh cabang/stash):
    85  kh0oi
    66  Aliya Labibah
    57  Agus-L
    55  Dwi-ctrl
    47  Agus L Purba
    43  aanmardiah2306j
    29  Aan Mardiah
```

**Ringkasan Perbandingan Kontribusi Anggota (`HEAD` = 379 commit / `--all` = 382 commit):**

| Anggota (NIM) | Alias Git yang Tercatat | Commit di `HEAD` | Commit di `--all` | Porsi (`HEAD`) |
| :--- | :--- | :---: | :---: | :---: |
| Agus L Purba (10241005) | `Agus-L` (57) + `Agus L Purba` (47) | 104 | 104 | 27,4% |
| Anastasya Salsabila K. (10241009) | `kh0oi` | 85 | 85 | 22,4% |
| Aan Mardiah (10241001) | `aanmardiah2306j` (43) + `Aan Mardiah` (29) | 72 | 72 | 19,0% |
| **Aliya Labibah (10241007)** | **`Aliya Labibah`** | **63** | **66** | **16,6%** |
| Annisa Dwi (10241013) | `Dwi-ctrl` | 55 | 55 | 14,5% |

* **Analisis:** Commit atas nama saya (`Aliya Labibah`) berjumlah **63 commit pada branch `HEAD`** (**66 commit** jika menghitung 3 commit *stash* awal di `--all`). Distribusi kontribusi tim cukup seimbang di rentang **14,5% – 27,4%** per anggota, tanpa ada ketimpangan ekstrem. Selain itu, akun Git saya konsisten memakai satu nama (`Aliya Labibah`), berbeda dengan dua rekan yang sempat terpecah menjadi dua alias karena perbedaan konfigurasi `git config user.name` antar perangkat.

---

### 2. Adakah minggu di mana Anda tidak punya commit sama sekali?

Pemeriksaan tanggal commit dilakukan dengan `git log --author="Aliya" --date=short --pretty=format:"%h | %ad | %s"`:

* **September 2026:**
  - Pekan 1 (`03 Sep`): `c759384` (catatan minggu 1)
  - Pekan 2 (`09–15 Sep`): `49e619f`, `5f127e6`, `670f7af`, `6dbb3e8`, `4484636`, `06da924` (6 commit kerja + merge)
  - Pekan 3 (`21–24 Sep`): `5364b25`, `341ce97`, `d1f54c5`, `94a5d1e`, `fb15f1c` (setup project, modal konfirmasi hapus, catatan minggu 4)
  - Pekan 4 (`29 Sep–01 Okt`): `3062404`, `16422e8`, `7b1f33a` (ownership check, catatan minggu 5)
* **Oktober 2026:**
  - Pekan 5 (`05–07 Okt`): `d4a37de`, `a50499f` (API resources & controller, catatan minggu 6)
  - Pekan 6 (`10 Okt`): `bd1f682` (CRUD materi & tugas)
  - **Pekan Jeda UTS (`11–18 Okt`):** **Tidak ada commit** pada rentang 11–18 Oktober (jeda 9 hari antara `10 Okt` ke `19 Okt` saat pekan UTS).
  - Pekan 8 (`19–22 Okt`): `30e8453`, `74ed534` (rekap pengumpulan dosen, catatan minggu 7 & 9)
  - Pekan 9 (`26–28 Okt`): `de34901`, `86cb199` (rekap nilai per MK, catatan minggu 10)
* **November 2026:**
  - Pekan 10 (`02–05 Nov`): `b5fac4e`, `e4d0ff1` (migrasi index performa, catatan minggu 11)
  - Pekan 11 (`09–11 Nov`): `7f9f9f1`, `46bdbf5`, `bc2c09e`, `bae300f` (template PDF transkrip & dokumentasi deployment)
  - Pekan 12 (`17–18 Nov`): `bc3198f`, `fc0ab82`, `346f3b1` (laporan transkrip terpadu dosen, catatan minggu 12, template PR)
  - Pekan 13 (`23 Nov`): `c2ba491`, `c2b5d0a`, `633ec54` (perbaikan review A09 & kelengkapan test keamanan)
  - Pekan 14 (`30 Nov`): `21e0758`, `3bcbfa5` (empty state, halaman error kustom, catatan minggu 14)

**Kesimpulan:** Hampir seluruh minggu sepanjang semester terisi rutin oleh commit, **kecuali jeda 1 pekan pada 11–18 Oktober 2026** (masa evaluasi tengah semester / UTS di antara `10 Okt` dan `19 Okt`), lalu kembali aktif berkelanjutan setiap minggu hingga akhir November.

---

### 3. Berapa persen pesan commit yang mengikuti Conventional Commits?

Dari **63 commit** atas nama `Aliya Labibah` pada `HEAD`:
* **30 commit** merupakan *merge commit* otomatis (`Merge pull request #...` atau `Merge branch ...`).
* **33 commit** merupakan commit kerja mandiri (`git log --author="Aliya" --no-merges`).
  - **Mengikuti Conventional Commits:** **29 commit (87,9% dari commit kerja mandiri**, atau 46,0% dari total seluruh commit termasuk merge), menggunakan prefix standar seperti `feat:`, `feat(ui):`, `feat(api):`, `feat(transcripts):`, `fix:`, `docs:`, `refactor:`, `chore:`, dan `test:`.
  - **Tidak mengikuti Conventional Commits:** **4 commit (12,1% dari commit kerja mandiri)**, seluruhnya terjadi pada Minggu 1–4 awal:
    1. `c759384` — `menambahkan catatan minggu 01 - Aliya Labibah`
    2. `5f127e6` — `Menambahkan catatan minggu 1 dan 2-Aliya Labibah-10241007`
    3. `670f7af` — `Memperbaiki kode yg tidak sengaja terubah`
    4. `16422e8` — `update catatan minggu 4`

Sejak awal Oktober hingga November, kedisiplinan mengikuti format Conventional Commits mencapai **100%**.

---

### 4. Temukan satu commit Anda sendiri yang pesannya buruk. Tulis ulang seharusnya bagaimana.

* **Hash Commit:** `670f7af` (`13 Sep 2026`)
* **Pesan Asli:**
  ```text
  Memperbaiki kode yg tidak sengaja terubah
  ```
* **Berkas yang Diubah (`git show --stat 670f7af`):**
  - `My-Laravel-app/resources/views/courses/index.blade.php` (`1 insertion, 5 deletions`)
  - `My-Laravel-app/routes/web.php` (`2 deletions`)
* **Kenapa Buruk:** Tidak memiliki tipe/prefix Conventional Commits (`fix:`), dan kalimatnya terlalu samar—pembaca tidak tahu *kode apa* yang diperbaiki dan pada modul mana perubahannya terjadi tanpa membuka *diff*.
* **Penulisan Ulang yang Seharusnya:**
  ```text
  fix(courses): hapus rute dan baris berlebih pada tampilan daftar mata kuliah
  ```

---

### 5. `git log --stat` — Temukan commit terbesar Anda. Apakah seharusnya dipecah?

Berdasarkan `git log --author="Aliya" --no-merges --shortstat`, terdapat dua commit terbesar dari dua sisi berbeda:

1. **Terbesar berdasarkan jumlah baris (`3062404` — `29 Sep 2026`):**
   - Pesan: `feat: tambah abort_unless ownership check di controller Dosen & Mahasiswa`
   - Statistik: **15 files changed, 3.875 insertions(+), 31 deletions(-)**
   - **Temuan:** Sebanyak **3.806 baris** berasal dari berkas cache bundler Vite (`.vite/deps/axios.js` dan file `.vite/deps/` lain) yang ikut ter-commit tidak sengaja bersama 11 berkas Controller & Model! Ini bukti nyata bahaya `git add .` tanpa memeriksa `git status` atau memakai `git add -p`.
2. **Terbesar berdasarkan berkas kode aplikasi (`bd1f682` — `10 Okt 2026`):**
   - Pesan: `feat: implementasi CRUD materi dan tugas dengan otorisasi yang benar`
   - Statistik: **22 files changed, 1.526 insertions(+), 70 deletions(-)**
   - Mengubah sekaligus: 7 controller (`Admin`, `Dosen`, `Mahasiswa`), 4 Form Request (`Store/UpdateMaterialRequest`, `Store/UpdateAssignmentRequest`), `phpunit.xml`, serta **10 berkas Blade** (`assignments/*`, `materials/*`, `courses/*`).

* **Apakah Seharusnya Dipecah?**  
  **Ya, mutlak seharusnya dipecah.**
  - Untuk `3062404`, folder `.vite/` seharusnya tidak pernah di-commit (harus masuk `.gitignore`).
  - Untuk `bd1f682`, fitur **CRUD Materi** dan **CRUD Penugasan** adalah dua domain berbeda yang jauh lebih layak dipecah menjadi beberapa commit terfokus agar mudah direview rekan tim dan aman di-`revert` jika salah satu modul bermasalah:
    1. `feat(materials): implementasi CRUD, validasi request, dan otorisasi materi`
    2. `feat(assignments): implementasi CRUD, validasi request, dan otorisasi penugasan`
    3. `feat(courses): tampilkan modul materi dan tugas pada halaman detail mata kuliah`

---
---

## BREAK — Enam Percobaan (40 Menit)

> ⛔ **Catatan Keamanan:** Percobaan 1 wajib dilakukan di branch eksperimen sementara menggunakan berkas `.env` **PALSU** (`APP_KEY=base64:PALSU`), bukan kredensial sungguhan, dan dikembalikan segera setelah diamati.

| # | Yang dicoba | Prediksi | Hasil Sebenarnya & Analisis |
|---|-------------|----------|-----------------------------|
| **1** | Commit `.env` **palsu**, lalu `git push` | Pipeline GitHub Actions CI akan langsung menolak karena mendeteksi file `.env` masuk ke pelacakan Git. | **CI menolak keras dan langsung gagal (merah) pada langkah ke-2!** Di berkas `.github/workflows/ci.yml` proyek ini (baris 24–33), terdapat step `Check .env not committed` yang menjalankan `git ls-files --error-unmatch kampuslms-kelompok-01/.env`. Begitu `.env` palsu terlacak oleh Git dan di-push, CI otomatis berhenti dengan `exit 1` dan pesan `GAGAL: kampuslms-kelompok-01/.env ter-commit ke repository!`. Ini membuktikan pagar otomatis CI bekerja mencegah kebocoran rahasia server. |
| **2** | Hapus `.env` dari riwayat dengan `git rm --cached`, commit lagi | File `.env` akan hilang dari daftar file di commit terbaru (`HEAD`), tetapi isinya sebenarnya masih tersimpan di commit sebelumnya. | **Berkas `.env` hilang dari `HEAD`, TETAPI isinya masih bisa dibaca penuh dari riwayat Git lama!** Ketika dijalankan `git show <hash-commit-lama>:kampuslms-kelompok-01/.env`, seluruh teks `APP_KEY` dan password palsu dari percobaan nomor 1 muncul kembali dengan utuh. Hal ini membuktikan bahwa `git rm --cached` saja **tidak cukup**—jika `.env` asli terlanjur ter-push ke repo publik, seluruh kredensial wajib dianggap bocor dan segera diganti (`APP_KEY` dibuat ulang, password DB diubah). |
| **3** | Dua anggota mengubah baris yang sama di `routes/web.php`, merge | Git tidak bisa memutuskan baris mana yang dipakai secara otomatis sehingga memunculkan *merge conflict*. | **Merge berhenti dengan pesan `CONFLICT (content): Merge conflict in kampuslms-kelompok-01/routes/web.php`.** Git menyisipkan penanda `<<<<<<< HEAD`, `=======`, dan `>>>>>>>` pada baris rute yang bentrok. Penyelesaian yang benar bukan memilih secara membabi buta (*Accept Current* / *Accept Incoming*), melainkan membaca maksud kedua sisi dan menggabungkan kedua rute secara utuh, baru kemudian menghapus penanda konflik dan melakukan commit merge. |
| **4** | Push langsung ke `main` | Perintah push akan ditolak langsung oleh GitHub karena `main` diproteksi aturan branch protection. | **Push langsung ditolak oleh remote GitHub dengan pesan penolakan (`GH006: Protected branch hook declined` / aturan branch protection aktif).** Semua perubahan kode ke `main` wajib melewati alur Pull Request (PR) dari branch fitur/`dev`, lolos pemeriksaan CI, serta mendapat approval dari anggota tim terlebih dahulu. |
| **5** | Buka PR yang gagal CI, coba merge | Tombol merge di halaman Pull Request GitHub akan terkunci dan tidak bisa ditekan selama status check CI masih merah. | **Tombol *Merge pull request* diblokir / dinonaktifkan oleh GitHub** dengan keterangan bahwa pemeriksaan wajib (*Required status checks*) belum lulus. Hal ini mencegah kode yang test-nya gagal, migrasi yang error, atau kode berisi `.env` masuk mencemari branch `dev` maupun `main`. |
| **6** | Buat commit dengan `git commit --author="Orang Lain <x@x.com>"` | Git akan menerima nama dan email palsu tersebut tanpa memverifikasi identitas asli pemiliknya. | **Commit tercatat di `git log` dan `git shortlog -sn` atas nama `Orang Lain`, bukan pembuat aslinya!** Ini membuktikan bahwa atribut *author* di Git lokal dapat dipalsukan dengan mudah karena Git mempercayai konfigurasi klien (dan di GitHub commit tersebut tampil tanpa lencana *Verified*). Oleh sebab itu, penilaian kontribusi individu tidak bisa hanya mengandalkan angka `git shortlog`, melainkan harus diuji lewat pemahaman kode saat wawancara. |

