<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\SubmissionGradedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_notifications(): void
    {
        $response = $this->get('/notifications');
        $response->assertRedirect('/login');
    }

    public function test_user_can_view_notifications_page(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($user)->get('/notifications');

        $response->assertStatus(200);
        $response->assertSee('Pusat Notifikasi');
    }

    public function test_user_can_mark_their_own_notification_as_read(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $notification = $user->notifications()->create([
            'id' => Str::uuid()->toString(),
            'type' => 'App\Notifications\AssignmentPublishedNotification',
            'data' => [
                'course_name' => 'Web Dev',
                'message' => 'Tugas baru telah dibuat',
                'action_url' => '/mahasiswa/courses/1/assignments',
            ],
            'read_at' => null,
        ]);

        $this->assertNull($notification->fresh()->read_at);

        $response = $this->actingAs($user)->patch("/notifications/{$notification->id}");

        $response->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_mark_other_users_notification_as_read_idor_prevention(): void
    {
        $alice = User::factory()->create(['role' => 'mahasiswa']);
        $bob = User::factory()->create(['role' => 'mahasiswa']);

        $aliceNotification = $alice->notifications()->create([
            'id' => Str::uuid()->toString(),
            'type' => 'App\Notifications\AssignmentPublishedNotification',
            'data' => [
                'course_name' => 'Web Dev',
                'message' => 'Tugas rahasia Alice',
            ],
            'read_at' => null,
        ]);

        // Bob tries to mark Alice's notification as read
        $response = $this->actingAs($bob)->patch("/notifications/{$aliceNotification->id}");

        $response->assertStatus(403);
        $this->assertNull($aliceNotification->fresh()->read_at);
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        for ($i = 0; $i < 3; $i++) {
            $user->notifications()->create([
                'id' => Str::uuid()->toString(),
                'type' => 'App\Notifications\AssignmentPublishedNotification',
                'data' => [
                    'course_name' => 'Web Dev',
                    'message' => "Tugas ke-{$i}",
                ],
                'read_at' => null,
            ]);
        }

        $this->assertEquals(3, $user->unreadNotifications()->count());

        $response = $this->actingAs($user)->post('/notifications/mark-all-read');

        $response->assertRedirect();
        $this->assertEquals(0, $user->fresh()->unreadNotifications()->count());
    }

    public function test_submission_graded_notification_payload_does_not_contain_score_or_feedback(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $course = Course::factory()->create(['lecturer_id' => $dosen->id]);
        $assignment = Assignment::factory()->create(['course_id' => $course->id, 'max_score' => 100]);
        $submission = Submission::factory()->create(['assignment_id' => $assignment->id, 'user_id' => $mahasiswa->id]);
        $grade = Grade::factory()->create([
            'submission_id' => $submission->id,
            'graded_by' => $dosen->id,
            'score' => 95.5,
            'feedback' => 'Sangat rapi dan memuaskan',
        ]);

        $notification = new SubmissionGradedNotification($grade);
        $payload = $notification->toArray($mahasiswa);

        // Assert sensitive data is NOT stored in payload
        $this->assertArrayNotHasKey('score', $payload, 'Payload must not contain score');
        $this->assertArrayNotHasKey('feedback', $payload, 'Payload must not contain feedback');
        $this->assertArrayHasKey('assignment_title', $payload);
        $this->assertArrayHasKey('course_name', $payload);
        $this->assertSame("/mahasiswa/submissions/{$submission->id}", $payload['action_url']);
    }

    public function test_notifications_page_normalizes_submission_and_schemeless_action_url(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $mahasiswa->notifications()->create([
            'id' => Str::uuid()->toString(),
            'type' => SubmissionGradedNotification::class,
            'data' => [
                'course_name' => 'Basis Sistem',
                'submission_id' => 7,
                'message' => 'Hasil pengumpulan telah diperiksa oleh dosen.',
                'action_url' => 'kampuslms-kelompok-01-production.up.railway.app/mahasiswa/submissions/7',
            ],
            'read_at' => null,
        ]);

        $mahasiswa->notifications()->create([
            'id' => Str::uuid()->toString(),
            'type' => SubmissionGradedNotification::class,
            'data' => [
                'course_name' => 'INSOS',
                'message' => 'Notifikasi lama tanpa submission_id.',
                'action_url' => 'kampuslms-kelompok-01-production.up.railway.app/mahasiswa/submissions/9',
            ],
            'read_at' => null,
        ]);

        $response = $this->actingAs($mahasiswa)->get('/notifications');

        $response->assertOk();
        $response->assertSee('href="/mahasiswa/submissions/7"', false);
        $response->assertSee('href="/mahasiswa/submissions/9"', false);
        $response->assertDontSee('href="kampuslms-kelompok-01-production.up.railway.app/', false);
    }

    public function test_late_submission_receives_graded_notification_and_detail_link_works(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $course = Course::factory()->create(['lecturer_id' => $dosen->id, 'status' => 'active']);
        $course->students()->attach($mahasiswa->id, ['enrolled_at' => now()]);

        $assignment = Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $dosen->id,
            'status' => 'published',
            'due_at' => now()->subHour(),
            'allow_late' => true,
            'max_score' => 100,
        ]);

        $submission = Submission::factory()->create([
            'assignment_id' => $assignment->id,
            'user_id' => $mahasiswa->id,
            'submitted_at' => now(),
            'is_late' => true,
        ]);

        // Dosen menilai submission yang terlambat lewat web controller
        $gradeResponse = $this->actingAs($dosen)->post(
            route('dosen.submissions.grades.store', $submission),
            [
                'score' => 85,
                'feedback' => 'Sudah baik meskipun terlambat.',
            ]
        );

        $gradeResponse->assertRedirect();

        // Mahasiswa menerima notifikasi di database
        $notification = $mahasiswa->fresh()->notifications()->latest()->first();
        $this->assertNotNull($notification, 'Mahasiswa harus menerima notifikasi setelah submission terlambat dinilai.');
        $this->assertSame(SubmissionGradedNotification::class, $notification->type);
        $this->assertSame("/mahasiswa/submissions/{$submission->id}", $notification->data['action_url']);

        // Halaman pusat notifikasi menampilkan tombol Lihat Rincian yang mengarah ke detail submission
        $notifPage = $this->actingAs($mahasiswa)->get('/notifications');
        $notifPage->assertOk();
        $notifPage->assertSee("href=\"/mahasiswa/submissions/{$submission->id}\"", false);
        $notifPage->assertSee('Lihat Rincian');

        // Mengikuti tautan Lihat Rincian berhasil menampilkan nilai dan status terlambat
        $detailPage = $this->actingAs($mahasiswa)->get($notification->data['action_url']);
        $detailPage->assertOk();
        $detailPage->assertSee('85');
        $detailPage->assertSee('Sudah baik meskipun terlambat.');
        $detailPage->assertSee('Terlambat');
    }

    public function test_api_grading_late_submission_dispatches_notification(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $course = Course::factory()->create(['lecturer_id' => $dosen->id, 'status' => 'active']);
        $course->students()->attach($mahasiswa->id, ['enrolled_at' => now()]);

        $assignment = Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $dosen->id,
            'status' => 'published',
            'due_at' => now()->subDay(),
            'allow_late' => true,
            'max_score' => 100,
        ]);

        $submission = Submission::factory()->create([
            'assignment_id' => $assignment->id,
            'user_id' => $mahasiswa->id,
            'submitted_at' => now(),
            'is_late' => true,
        ]);

        $apiResponse = $this->actingAs($dosen, 'sanctum')->putJson(
            "/api/v1/submissions/{$submission->id}/grade",
            [
                'score' => 78,
                'feedback' => 'Dinilai via API.',
            ]
        );

        $apiResponse->assertStatus(201);

        $notification = $mahasiswa->fresh()->notifications()->latest()->first();
        $this->assertNotNull($notification);
        $this->assertSame(SubmissionGradedNotification::class, $notification->type);
        $this->assertSame("/mahasiswa/submissions/{$submission->id}", $notification->data['action_url']);
    }

    public function test_late_submission_graded_notification_succeeds_through_database_queue_worker(): void
    {
        config(['queue.default' => 'database']);

        $dosen = User::factory()->create(['role' => 'dosen']);
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $course = Course::factory()->create(['lecturer_id' => $dosen->id, 'status' => 'active']);
        $course->students()->attach($mahasiswa->id, ['enrolled_at' => now()]);

        $assignment = Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $dosen->id,
            'status' => 'published',
            'due_at' => now()->subHours(2),
            'allow_late' => true,
            'max_score' => 100,
        ]);

        $submission = Submission::factory()->create([
            'assignment_id' => $assignment->id,
            'user_id' => $mahasiswa->id,
            'submitted_at' => now(),
            'is_late' => true,
        ]);

        $this->actingAs($dosen)->post(
            route('dosen.submissions.grades.store', $submission),
            ['score' => 90, 'feedback' => 'Lolos antrean database.']
        )->assertRedirect();

        // Jalankan queue worker untuk listener dan notification database channel
        Artisan::call('queue:work', ['--once' => true, '--queue' => 'default']);
        Artisan::call('queue:work', ['--once' => true, '--queue' => 'default']);

        $notification = $mahasiswa->fresh()->notifications()->latest()->first();
        $this->assertNotNull($notification, 'Notifikasi database harus tersimpan setelah queue worker berjalan.');
        $this->assertSame("/mahasiswa/submissions/{$submission->id}", $notification->data['action_url']);

        $this->actingAs($mahasiswa)
            ->get($notification->data['action_url'])
            ->assertOk()
            ->assertSee('90')
            ->assertSee('Lolos antrean database.');
    }
}
