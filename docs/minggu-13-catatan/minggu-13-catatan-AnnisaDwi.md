# Minggu 13

**Mata Kuliah:** Pemrograman Web A <br>
**Nama:** Annisa Dwi Lestari Sonny <br>
**NIM:** 10241011 <br>

---

## Read

### 1. Berapa commit atas nama Anda? Bandingkan dengan anggota lain.

**Jawaban:**  
Berdasarkan rekapitulasi data komit pada seluruh cabang repositori melalui perintah `git shortlog -sn --all`, tercatat akumulasi sebanyak **379 komit** dengan rincian distribusi kontribusi antaranggota sebagai berikut:

| No | Nama Anggota / Pengguna Git | Akun / Alias Git | Jumlah Komit | Persentase Kontribusi |
|:--:|:----------------------------|:-----------------|:------------:|:---------------------:|
| 1  | Agus L Purba                | `Agus-L` (57) / `Agus L Purba` (47) | 104 komit | 27,4% |
| 2  | Anastasya Salsabila K.      | `kh0oi`          | 85 komit     | 22,4%                 |
| 3  | Aan Mardiah                 | `aanmardiah2306j` (43) / `Aan Mardiah` (29) | 72 komit | 19,0% |
| 4  | Aliya Labibah               | `Aliya Labibah`  | 61 komit     | 16,1%                 |
| 5  | **Annisa Dwi Lestari Sonny**| **`Dwi-ctrl`**   | **57 komit** | **15,0%**             |
| **Total** | **Seluruh Anggota Tim (5 Mahasiswa)** | | **379 komit** | **100,0%** |

**Perbandingan dan Analisis:**
- Komit atas nama saya (**`Dwi-ctrl`**) berjumlah **57 komit** atau mencakup **15,0%** dari total keseluruhan riwayat komit tim.
- Komposisi kontribusi di dalam kelompok terbagi cukup proporsional dan sehat (berkisar antara 15% hingga 27% per mahasiswa). Tidak ada satu anggota yang mendominasi porsi kerja secara ekstrem (>50%) dan tidak ada anggota yang pasif atau menitip nama (<10%).
- Perbedaan jumlah komit antaranggota juga dipengaruhi oleh karakteristik tugas masing-masing: pekerjaan perancangan pengujian fitur terintegrasi (*feature test*) dan otorisasi *policy* yang saya tangani umumnya dikerjakan dalam blok berkas yang padat dan komprehensif, sementara anggota lain memiliki variasi komit berupa penyesuaian tampilan antarmuka (UI) berkala dan sinkronisasi berkas secara bertahap.

---

### 2. Adakah minggu di mana Anda tidak punya commit sama sekali?

**Jawaban:**  
Penelusuran stempel waktu komit saya dilakukan dengan perintah:

```bash
git log --author="Dwi-ctrl" --format="%ad" --date=short
```

Hasil pengecekan linimasa per minggu perkuliahan:
- **Minggu 01 (September 2026):** Tanggal 03 & 10 September (Inisialisasi dokumen catatan, eksplorasi berkas bootstrap dan routing dasar).
- **Minggu 02 (September 2026):** Tanggal 10 & 14 September (Penyusunan model Eloquent: Course, Assignment, Material, Grade, Submission).
- **Minggu 03 (September 2026):** Tanggal 21 & 23 September (Konfigurasi .gitignore, relasi model, dan sinkronisasi cabang dev).
- **Minggu 04 (September 2026):** Tanggal 24 & 29 September (Fitur pencarian, filter status, dan pagination pada modul Course).
- **Minggu 05 (Oktober 2026):** Tanggal 01 & 05 Oktober (Implementasi halaman error kustom 403 Forbidden dan 404 Not Found).
- **Minggu 06 (Oktober 2026):** Tanggal 06, 07, 08, & 11 Oktober (Penyusunan skrip pengujian API kontrak dan dokumen REST API).
- **Minggu 07 (Oktober 2026):** Tanggal 19 & 22 Oktober (Skrip pengujian otorisasi otomatis `test-authz.sh` dan penyesuaian RoleMiddleware).
- **Minggu 08 (Oktober 2026):** Tanggal 26 Oktober (Integrasi pengumpulan tugas, unduh berkas privat, dan persiapan evaluasi UTS).
- **Minggu 09 (Oktober 2026):** Tanggal 27 Oktober (Validasi dokumen sanitasi berkas dan dokumentasi catatan mingguan).
- **Minggu 10 (November 2026):** Tanggal 02 & 03 November (Implementasi lonceng notifikasi Livewire polling dan feature test notifikasi).
- **Minggu 11 (November 2026):** Tanggal 09 & 10 November (Refactoring cache dashboard admin, proteksi pemanggilan `env()`, dan pembuatan TranscriptPolicy).
- **Minggu 12 (November 2026):** Tanggal 18 November (Konfigurasi deployment script `deploy.sh`, validasi HTTPS trustProxies, dan catatan deploy).
- **Minggu 13 (November 2026):** Tanggal 23 November (Audit riwayat git, pengujian anti-IDOR mahasiswa `MahasiswaSecurityAccessTest.php`, dan resolusi review PR #104).

**Kesimpulan:**  
**Tidak ada minggu kosong.** Saya memiliki aktivitas komit yang tercatat secara kontinu dan berkesinambungan di setiap minggu perkuliahan dari Minggu 1 hingga Minggu 13. Hal ini membuktikan keterlibatan aktif dan progres pengerjaan tugas yang teratur sepanjang semester.

---

### 3. Berapa persen pesan commit yang mengikuti Conventional Commits?

**Jawaban:**  
Dari total 57 komit atas nama `Dwi-ctrl`:
1. **Komit Penggabungan / Merge:** Terdapat **23 komit** (40,35%) yang dihasilkan secara otomatis dari aktivitas penggabungan cabang (`Merge pull request #...` atau `Merge branch 'dev' into Dwi_11`).
2. **Komit Mandiri (Pekerjaan Langsung):** Terdapat **34 komit** (59,65%).
   - **Mematuhi Conventional Commits:** Sebanyak **26 komit** (menggunakan prefix baku seperti `feat:`, `fix:`, `docs:`, `test:`, `refactor:`, `chore:`).
   - **Format Bebas / Belum Konvensional:** Sebanyak **8 komit** (pesan informal tanpa prefix tipe).

**Perhitungan Persentase:**
- Berdasarkan **komit mandiri (non-merge):**  
  $$\frac{26}{34} \times 100\% = \mathbf{76,47\%}$$
- Jika dihitung terhadap **seluruh komit (termasuk merge):**  
  $$\frac{26}{57} \times 100\% = \mathbf{45,61\%}$$

**Analisis Pola Kedisiplinan:**  
Seluruh 8 komit yang tidak berformat konvensional berada pada fase awal semester (Minggu 1 sampai Minggu 3), di mana kebiasaan standarisasi tim belum diterapkan secara ketat (contoh: `upadate catatan`, `update docs minggu 2`, `Penambahan Model update by Annisa Dwi`). Namun mulai Minggu 4 hingga Minggu 13, tingkat kepatuhan terhadap format Conventional Commits meningkat hingga **100%**, dengan pencantuman tipe dan deskripsi aksi yang presisi.

---

### 4. Temukan satu commit Anda sendiri yang pesannya buruk. Tulis ulang seharusnya bagaimana.

**Jawaban:**  

**Komit Bermasalah yang Ditemukan:**
- **Hash Komit:** `d0877b7`
- **Pesan Komit Asli:** `upadate catatan`
- **Berkas yang Tersentuh:** `minggu-01-catatan-AnnisaDwi.md` dan `minggu-02-catatan-AnnisaDwi.md`

**Kelemahan dan Masalah Pesan Tersebut:**
1. Mengandung kesalahan pengetikan/saltik (*typo*) pada kata `"upadate"`.
2. Tidak mengimplementasikan standar Conventional Commits (`docs:`), sehingga mempersulit proses otomatisasi pembacaan riwayat rilis (*changelog*).
3. Sangat ambigu dan tidak deskriptif. Anggota tim lain maupun dosen penguji tidak memperoleh informasi mengenai modul minggu berapa yang diperbarui dan materi spesifik apa yang ditambahkan tanpa harus memeriksa perubahan diff kode secara manual.

**Penulisan Ulang yang Seharusnya:**
```text
docs(minggu-01): lengkapi rangkuman alur bootstrap request dan analisis rute web
```
*(Atau jika mencakup kedua berkas: `docs(catatan): perbarui dokumentasi praktikum minggu 1 dan minggu 2`)*.

---

### 5. `git log --stat` — temukan commit terbesar Anda. Apakah seharusnya dipecah?

**Jawaban:**  
Berdasarkan penelusuran statistik perubahan baris kode menggunakan perintah `git log --author="Dwi-ctrl" --stat --no-merges`:

**Komit Terbesar yang Ditemukan:**
- **Hash Komit:** `8a52a66`
- **Pesan Komit:** `test: implementasi skrip pengujian otorisasi test-authz.sh dan penyesuaian CI test`
- **Statistik Diff:** **13 berkas diubah**, **708 baris penambahan (+)**, **27 baris pengurangan (-)**.

**Apakah Seharusnya Dipecah?**  
**Ya, komit tersebut sangat layak dan seharusnya dipecah.**  

**Alasan Evaluasi:**  
Komit `8a52a66` memuat perubahan dalam cakupan yang terlalu luas (*monolithic commit*) dan mencampurkan beberapa domain tanggung jawab yang berbeda:
1. Pembuatan skrip otomasi pengujian shell mandiri (`scripts/test-authz.sh` sepanjang 651 baris).
2. Perubahan logika otorisasi dan endpoint pada controller serta rute aplikasi (`routes/api.php`, `routes/web.php`, `AssignmentSubmissionController.php`).
3. Penyesuaian skenario pengujian unit dan fitur pada alur CI (`RoleMiddlewareTest.php`, `ApiV1FullContractTest.php`, `SecurityAttackSimulationTest.php`).

**Rekomendasi Pemecahan Menjadi 3 Komit Terpisah:**
1. `test(scripts): buat skrip pengujian otorisasi endpoint test-authz.sh`  
   *(Fokus hanya pada penambahan berkas otomasi bash script)*.
2. `fix(auth): perbaiki pemeriksaan hak akses rute pada web dan api controller`  
   *(Fokus pada perbaikan rute dan kontroler yang terindikasi celah otorisasi)*.
3. `test(ci): sesuaikan feature test otorisasi role middleware untuk pipeline github actions`  
   *(Fokus pada berkas pengujian di direktori `tests/Feature/`)*.

**Manfaat Jika Dipecah:**  
Memisahkan komit mempermudah rekan kerja saat melakukan *code review*, memperjelas pelacakan bug jika ada rute yang bermasalah, serta memungkinkan dilakukannya pembalikan kode (*git revert*) pada salah satu modul tanpa membatalkan skrip pengujian yang sudah benar.

---

## Break

Eksperimen subbab 13.3 dilakukan di branch khusus uji coba (*testing branch*) untuk memahami mekanisme proteksi, integritas data, dan alur kerja kolaborasi Git.

> ⛔ **Peringatan Keamanan Percobaan 1:** Percobaan nomor 1 wajib menggunakan berkas `.env` **palsu** dengan perintah isolasi:
> ```bash
> cp .env .env.asli.jangan-disentuh
> printf 'APP_KEY=base64:PALSU\nDB_PASSWORD=palsu-untuk-latihan\n' > .env
> ```
> Setelah pengujian selesai, file dikembalikan dengan `mv .env.asli.jangan-disentuh .env`.

Tabel berikut mendokumentasikan skenario percobaan, prediksi awal, dan fakta hasil pengujian sebenarnya:

| # | Yang dicoba | Prediksi | Hasil Sebenarnya |
|:---:|:---|:---|:---|
| **1** | Commit `.env` **palsu** (lihat kotak di atas), lalu `git push` | Pipeline Continuous Integration (CI) pada GitHub Actions akan otomatis mendeteksi keberadaan file rahasia dan menolak eksekusi (*build failed*). | **Pipeline CI langsung gagal (*red build*) pada Step 2!**<br>Alur kerja CI di `.github/workflows/ci.yml` menjalankan perintah verifikasi `Check .env not committed` menggunakan `git ls-files --error-unmatch kampuslms-kelompok-01/.env`. Deteksi ini menyebabkan runner GitHub Actions mencetak pesan error `GAGAL: kampuslms-kelompok-01/.env ter-commit ke repository!` dan keluar dengan status `exit 1`. Mekanisme ini mencegah kunci rahasia lolos ke lingkungan pengujian/produksi. |
| **2** | Hapus `.env` dari riwayat dengan `git rm --cached`, commit lagi | File `.env` akan terlepas dari pelacakan komit aktif (HEAD), namun tetap tertinggal di snapshot commit lama. | **File hilang dari HEAD, tetapi TETAP TERSEDIA DI RIWAYAT GIT!**<br>Perintah `git rm --cached` hanya menghapus berkas dari indeks pelacakan komit saat ini. Isi kredensial `.env` tetap tersimpan utuh di pohon objek commit sebelumnya. Siapa pun dapat mengaksesnya via `git checkout <hash-lama>` atau menu riwayat commit di web GitHub. **Pelajaran Penting:** Jika rahasia sudah terdorong ke repositori remote publik, rahasia tersebut harus dianggap bocor dan wajib segera dirotasi (ganti password DB & generate ulang `APP_KEY`). |
| **3** | Dua anggota mengubah baris yang sama di `routes/web.php`, merge | Terjadi konflik penggabungan (*merge conflict*) karena sistem Git tidak dapat menentukan baris mana yang harus dipertahankan. | **Proses merge terhenti dengan status `CONFLICT (content)`!**<br>Git menyisipkan penanda konflik (`<<<<<<< HEAD`, `=======`, `>>>>>>>`) pada berkas `routes/web.php`. Konflik tidak bisa diselesaikan secara otomatis; kedua pengembang harus berkoordinasi, menelaah tujuan perubahan dari kedua sisi, menyatukan definisi rute yang valid, menghapus penanda konflik, lalu melakukan commit penyelesaian secara sadar. |
| **4** | Push langsung ke `main` | Perintah dorong kode (*push*) akan ditolak mentah-mentah oleh server GitHub karena adanya aturan proteksi cabang (*Branch Protection Rule*). | **Ditolak oleh GitHub dengan pesan error `GH006: Protected branch hook declined`!**<br>Cabang `main` telah dikunci dengan proteksi ketat. Pengembang dilarang melakukan *direct push* maupun *force push*. Seluruh pembaruan ke cabang utama wajib diajukan melalui mekanisme Pull Request (PR) dari cabang `dev`, melewati review persetujuan anggota lain, dan memiliki status CI yang hijau. |
| **5** | Buka PR yang gagal CI, coba merge | Tombol persetujuan penggabungan (*Merge*) pada antarmuka GitHub tidak bisa ditekan atau berada dalam kondisi terkunci. | **Tombol "Merge pull request" terkunci berwarna abu-abu (*Merge Blocked*)!**<br>GitHub menampilkan peringatan proteksi *"Required status checks must pass before merging"*. Kebijakan ini menjamin bahwa kode yang merusak alur build, gagal pengujian unit/feature test, atau memicu migrasi error tidak akan pernah bisa masuk ke cabang utama. |
| **6** | Buat commit dengan `git commit --author="Orang Lain <x@x.com>"` | Komit berhasil dibuat dengan meminjam nama dan alamat email orang lain pada metadata Git lokal. | **Identitas kepenulisan (*authorship*) Git berhasil dipalsukan sepenuhnya!**<br>Saat diperiksa melalui perintah `git log` atau `git shortlog`, komit tersebut tercatat atas nama orang lain. Namun pada antarmuka web GitHub, commit tersebut berlabel **Unverified** (tidak memiliki centang verifikasi GPG). Eksperimen ini menegaskan bahwa keaktifan dan kontribusi anggota tidak boleh dinilai murni dari hitungan angka komit saja, melainkan wajib melalui wawancara kode (*interview*) langsung. |

---
