<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * CustomErrorAndEmptyStateTest — Uji Ketahanan Halaman Error Kustom (403, 404, 419, 500)
 * serta Empty State pada Seluruh Halaman Daftar (Minggu 15 — BUILD Poin 2 & 3).
 */
class CustomErrorAndEmptyStateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /* =========================================================================
     * 1. HALAMAN ERROR KUSTOM (403, 404, 419, 500)
     * ========================================================================= */

    public function test_halaman_error_403_kustom_tampil_tanpa_kebocoran_info(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $response = $this->actingAs($mahasiswa)->get('/admin/users');

        $response->assertStatus(403);
        $response->assertSee('403');
        $response->assertSee('Akses Ditolak');
        $response->assertSee('Ke Dashboard');
    }

    public function test_halaman_error_404_kustom_tampil_dengan_tautan_kembali(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $response = $this->actingAs($mahasiswa)->get('/halaman-yang-memang-tidak-ada-xyz');

        $response->assertStatus(404);
        $response->assertSee('404');
        $response->assertSee('Halaman Tidak Ditemukan');
        $response->assertSee('Ke Dashboard');
    }

    public function test_halaman_error_419_kustom_tampil_saat_sesi_kedaluwarsa(): void
    {
        Route::get('/_uji-error-419', fn () => abort(419));

        $response = $this->get('/_uji-error-419');

        $response->assertStatus(419);
        $response->assertSee('419');
        $response->assertSee('Sesi Halaman Berakhir');
        $response->assertSee('Muat Ulang Halaman');
    }

    public function test_halaman_error_500_kustom_tampil_aman_tanpa_stack_trace(): void
    {
        config(['app.debug' => false]);

        Route::get('/_uji-error-500', function () {
            throw new \RuntimeException('RAHASIA_INTERNAL_DB_PASSWORD_XYZ');
        });

        $response = $this->get('/_uji-error-500');

        $response->assertStatus(500);
        $response->assertSee('500');
        $response->assertSee('Terjadi Kesalahan pada Server');
        $response->assertSee('Ke Beranda');
        $response->assertDontSee('RAHASIA_INTERNAL_DB_PASSWORD_XYZ');
        $response->assertDontSee('RuntimeException');
    }

    /* =========================================================================
     * 2. EMPTY STATE DI SELURUH HALAMAN DAFTAR (KONDISI 0 DATA)
     * ========================================================================= */

    public function test_empty_state_halaman_daftar_admin_saat_data_kosong(): void
    {
        $admin = User::factory()->admin()->create();

        // Daftar mata kuliah kosong
        $coursesRes = $this->actingAs($admin)->get(route('admin.courses.index'));
        $coursesRes->assertStatus(200);
        $coursesRes->assertSee('Belum Ada Mata Kuliah');
        $coursesRes->assertSee('+ Tambah Mata Kuliah');

        // Pencarian pengguna tidak ditemukan
        $usersSearchRes = $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'pengguna-tidak-ada-999']));
        $usersSearchRes->assertStatus(200);
        $usersSearchRes->assertSee('Pengguna Tidak Ditemukan');
        $usersSearchRes->assertSee('Tampilkan Semua Pengguna');
    }

    public function test_empty_state_halaman_daftar_dosen_saat_data_kosong(): void
    {
        $dosen = User::factory()->dosen()->create();

        // Dosen belum mengampu mata kuliah apa pun
        $coursesRes = $this->actingAs($dosen)->get(route('dosen.courses.index'));
        $coursesRes->assertStatus(200);
        $coursesRes->assertSee('Belum Ada Mata Kuliah yang Diampu');

        // Transkrip pengampu dosen saat belum mengampu MK
        $transcriptRes = $this->actingAs($dosen)->get(route('dosen.transcript.index'));
        $transcriptRes->assertStatus(200);
        $transcriptRes->assertSee('Belum Ada Mata Kuliah yang Diampu');

        // Buat 1 MK kosong (tanpa materi, tugas, atau mahasiswa)
        $emptyCourse = Course::factory()->create([
            'lecturer_id' => $dosen->id,
            'status' => 'active',
        ]);

        // Daftar materi kosong + tombol aksi untuk dosen
        $materialsRes = $this->actingAs($dosen)->get(route('dosen.courses.materials.index', $emptyCourse));
        $materialsRes->assertStatus(200);
        $materialsRes->assertSee('Belum Ada Materi');
        $materialsRes->assertSee('+ Tambah Materi');

        // Daftar tugas kosong + tombol aksi untuk dosen
        $assignmentsRes = $this->actingAs($dosen)->get(route('dosen.courses.assignments.index', $emptyCourse));
        $assignmentsRes->assertStatus(200);
        $assignmentsRes->assertSee('Belum Ada Tugas');
        $assignmentsRes->assertSee('+ Buat Tugas Baru');

        // Rekap nilai saat tugas kosong
        $rekapEmptyAssign = $this->actingAs($dosen)->get(route('dosen.courses.grades.rekap', $emptyCourse));
        $rekapEmptyAssign->assertStatus(200);
        $rekapEmptyAssign->assertSee('Belum Ada Penugasan');
        $rekapEmptyAssign->assertSee('Buat Tugas Pertama');

        // Rekap nilai saat tugas ada tetapi mahasiswa 0 (uji aman dari division by zero)
        Assignment::factory()->active()->create(['course_id' => $emptyCourse->id]);
        $rekapEmptyStudents = $this->actingAs($dosen)->get(route('dosen.courses.grades.rekap', $emptyCourse));
        $rekapEmptyStudents->assertStatus(200);
        $rekapEmptyStudents->assertSee('Belum Ada Mahasiswa Terdaftar');
        $rekapEmptyStudents->assertSee('+ Daftarkan Mahasiswa');
    }

    public function test_empty_state_halaman_daftar_mahasiswa_saat_data_kosong(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        // Mahasiswa belum terdaftar di kelas mana pun
        $coursesRes = $this->actingAs($mahasiswa)->get(route('mahasiswa.courses.index'));
        $coursesRes->assertStatus(200);
        $coursesRes->assertSee('Belum Ada Mata Kuliah Terdaftar');

        // Notifikasi kosong
        $notifRes = $this->actingAs($mahasiswa)->get(route('notifications.index'));
        $notifRes->assertStatus(200);
        $notifRes->assertSee('Belum Ada Notifikasi');

        // Transkrip kosong
        $transcriptRes = $this->actingAs($mahasiswa)->get(route('mahasiswa.transcript.index'));
        $transcriptRes->assertStatus(200);
        $transcriptRes->assertSee('Belum Ada Data Mata Kuliah');

        // Kelas yang diikuti mahasiswa tetapi belum ada materi & tugas
        $dosen = User::factory()->dosen()->create();
        $course = Course::factory()->create(['lecturer_id' => $dosen->id, 'status' => 'active']);
        $course->students()->attach($mahasiswa->id, ['enrolled_at' => now()]);

        $materialsRes = $this->actingAs($mahasiswa)->get(route('mahasiswa.courses.materials.index', $course));
        $materialsRes->assertStatus(200);
        $materialsRes->assertSee('Belum Ada Materi');

        $assignmentsRes = $this->actingAs($mahasiswa)->get(route('mahasiswa.courses.assignments.index', $course));
        $assignmentsRes->assertStatus(200);
        $assignmentsRes->assertSee('Belum Ada Tugas');

        $gradesRes = $this->actingAs($mahasiswa)->get(route('mahasiswa.courses.grades.index', $course));
        $gradesRes->assertStatus(200);
        $gradesRes->assertSee('Belum Ada Penugasan');
    }
}
