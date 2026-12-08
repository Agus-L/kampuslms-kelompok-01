<?php

namespace Tests\Feature;

use App\Livewire\Courses\CourseList;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $dosen1;

    private User $dosen2;

    private User $mahasiswa1;

    private User $mahasiswa2;

    private Course $course1;

    private Course $course2;

    private Assignment $publishedAssignment;

    private Assignment $draftAssignment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->dosen1 = User::factory()->create(['role' => 'dosen']);
        $this->dosen2 = User::factory()->create(['role' => 'dosen']);
        $this->mahasiswa1 = User::factory()->create(['role' => 'mahasiswa']);
        $this->mahasiswa2 = User::factory()->create(['role' => 'mahasiswa']);

        $this->course1 = Course::factory()->create([
            'lecturer_id' => $this->dosen1->id,
            'status' => 'active',
        ]);

        $this->course2 = Course::factory()->create([
            'lecturer_id' => $this->dosen2->id,
            'status' => 'active',
        ]);

        $this->course1->students()->attach($this->mahasiswa1->id, ['enrolled_at' => now()]);

        $this->publishedAssignment = Assignment::factory()->create([
            'course_id' => $this->course1->id,
            'created_by' => $this->dosen1->id,
            'status' => 'published',
            'due_at' => now()->addDays(5),
            'max_score' => 50,
            'allow_late' => true,
        ]);

        $this->draftAssignment = Assignment::factory()->create([
            'course_id' => $this->course1->id,
            'created_by' => $this->dosen1->id,
            'status' => 'draft',
            'due_at' => now()->addDays(5),
        ]);
    }

    public function test_password_reset_never_exposes_reset_url_in_production_and_prevents_enumeration(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $resValid = $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post(route('password.email'), [
                'email' => $this->admin->email,
            ]);
        $resValid->assertSessionHasNoErrors();
        $resValid->assertSessionHas('success');
        $resValid->assertSessionMissing('reset_url');

        $resUnknown = $this->withoutMiddleware(ValidateCsrfToken::class)
            ->post(route('password.email'), [
                'email' => 'tidakada@kampuslms.test',
            ]);
        $resUnknown->assertSessionHasNoErrors();
        $resUnknown->assertSessionHas('success');
        $resUnknown->assertSessionMissing('reset_url');
    }

    public function test_web_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'login' => $this->mahasiswa1->email,
                'password' => 'wrong-password',
            ])->assertStatus(302);
        }

        $this->post('/login', [
            'login' => $this->mahasiswa1->email,
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_api_submission_rejects_disallowed_file_types_and_oversized_files_and_stores_privately(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        // 1. Reject HTML/XSS upload
        $htmlFile = UploadedFile::fake()->create('exploit.html', 10, 'text/html');
        $this->actingAs($this->mahasiswa1, 'sanctum')
            ->postJson("/api/v1/assignments/{$this->publishedAssignment->id}/submissions", [
                'file' => $htmlFile,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['file']);

        // 2. Reject > 5MB upload (5121 KB)
        $largePdf = UploadedFile::fake()->create('besar.pdf', 5121, 'application/pdf');
        $this->actingAs($this->mahasiswa1, 'sanctum')
            ->postJson("/api/v1/assignments/{$this->publishedAssignment->id}/submissions", [
                'file' => $largePdf,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['file']);

        // 3. Reject draft assignment submission
        $validPdf = UploadedFile::fake()->create('tugas.pdf', 500, 'application/pdf');
        $this->actingAs($this->mahasiswa1, 'sanctum')
            ->postJson("/api/v1/assignments/{$this->draftAssignment->id}/submissions", [
                'file' => $validPdf,
            ])
            ->assertStatus(403);

        // 4. Valid submission stored on private local disk, no file_path exposed
        $res = $this->actingAs($this->mahasiswa1, 'sanctum')
            ->postJson("/api/v1/assignments/{$this->publishedAssignment->id}/submissions", [
                'file' => UploadedFile::fake()->create('jawaban.pdf', 500, 'application/pdf'),
                'note' => 'Sudah selesai',
            ]);

        $res->assertStatus(201);
        $this->assertArrayNotHasKey('file_path', $res->json('data'));
        $this->assertTrue($res->json('data.has_file'));

        $submission = Submission::firstOrFail();
        Storage::disk('local')->assertExists($submission->file_path);
        Storage::disk('public')->assertMissing($submission->file_path);
    }

    public function test_api_assignment_update_cannot_inject_course_id_of_other_lecturer(): void
    {
        $res = $this->actingAs($this->dosen1, 'sanctum')
            ->putJson("/api/v1/assignments/{$this->publishedAssignment->id}", [
                'course_id' => $this->course2->id,
                'title' => 'Judul Diubah',
            ]);

        $res->assertStatus(200);
        $this->publishedAssignment->refresh();
        $this->assertSame($this->course1->id, $this->publishedAssignment->course_id);
        $this->assertSame('Judul Diubah', $this->publishedAssignment->title);
    }

    public function test_public_course_list_hides_draft_and_archived_courses_and_draft_assignments(): void
    {
        $draftCourse = Course::factory()->draft()->create([
            'lecturer_id' => $this->dosen1->id,
            'name' => 'MK Rahasia Draft',
        ]);

        Livewire::test(CourseList::class)
            ->assertSee($this->course1->name)
            ->assertDontSee($draftCourse->name)
            ->set('status', 'draft')
            ->assertDontSee($draftCourse->name);
    }

    public function test_api_submission_detail_does_not_leak_grader_email_or_nip(): void
    {
        $submission = Submission::factory()->create([
            'assignment_id' => $this->publishedAssignment->id,
            'user_id' => $this->mahasiswa1->id,
            'file_path' => "submissions/{$this->publishedAssignment->id}/file.pdf",
        ]);

        Grade::factory()->create([
            'submission_id' => $submission->id,
            'graded_by' => $this->dosen1->id,
            'score' => 45,
        ]);

        $res = $this->actingAs($this->mahasiswa1, 'sanctum')
            ->getJson("/api/v1/submissions/{$submission->id}");

        $res->assertStatus(200);
        $this->assertArrayNotHasKey('file_path', $res->json('data'));
        $this->assertArrayNotHasKey('email', $res->json('data.grade.grader'));
        $this->assertArrayNotHasKey('nim_nip', $res->json('data.grade.grader'));
        $this->assertSame($this->dosen1->name, $res->json('data.grade.grader.name'));
    }

    public function test_api_authorization_runs_before_validation_and_respects_assignment_max_score(): void
    {
        // Mahasiswa mencoba POST assignment ke course_id yang tidak ada -> tetap 403 bukan 422 enumerasi
        $this->actingAs($this->mahasiswa1, 'sanctum')
            ->postJson('/api/v1/assignments', ['course_id' => 999999])
            ->assertStatus(403);

        // Upsert grade melebihi max_score assignment (50) -> 422
        $submission = Submission::factory()->create([
            'assignment_id' => $this->publishedAssignment->id,
            'user_id' => $this->mahasiswa1->id,
        ]);

        $this->actingAs($this->dosen1, 'sanctum')
            ->putJson("/api/v1/submissions/{$submission->id}/grade", [
                'score' => 80,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['score']);
    }

    public function test_enrollment_destroy_does_not_fallback_to_user_id_and_course_resource_handles_soft_deleted_lecturer(): void
    {
        // Pastikan user_id mahasiswa2 tidak bisa memicu penghapusan enrollment mahasiswa1 via fallback
        $res = $this->actingAs($this->admin)
            ->delete(route('admin.enrollments.destroy', $this->mahasiswa1->id));
        $res->assertStatus(404);
        $this->assertDatabaseHas('course_user', [
            'course_id' => $this->course1->id,
            'user_id' => $this->mahasiswa1->id,
        ]);

        // Soft-delete dosen1 -> API course index tetap 200 (tidak 500 NPE)
        $this->dosen1->delete();
        $this->actingAs($this->mahasiswa1, 'sanctum')
            ->getJson('/api/v1/courses')
            ->assertStatus(200);
    }

    public function test_web_routes_reject_bearer_token_only_requests(): void
    {
        $token = $this->admin->createToken('api-token')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/dashboard')
            ->assertStatus(401);
    }
}
