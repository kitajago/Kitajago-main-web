<?php

namespace Tests\Feature;

use App\Livewire\Features\Teacher\Batch\Index;
use App\Livewire\Features\Teacher\Batch\Show;
use App\Livewire\Features\Teacher\Material\Create as MaterialCreate;
use App\Livewire\Features\Teacher\Material\Index as MaterialIndex;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TeacherBatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_teacher_batch_pages(): void
    {
        $this->get(route('teacher.batch.index'))
            ->assertRedirect(route('login'));
    }

    public function test_non_teacher_cannot_access_teacher_batch_pages(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($participant)
            ->get(route('teacher.batch.index'))
            ->assertForbidden();

        $this->actingAs($operator)
            ->get(route('teacher.batch.index'))
            ->assertForbidden();
    }

    public function test_teacher_can_access_batch_index_page(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Pak Budi']);

        $this->actingAs($teacher)
            ->get(route('teacher.batch.index'))
            ->assertOk()
            ->assertSee('Batch Saya')
            ->assertSee('Pak Budi');
    }

    public function test_teacher_only_sees_their_own_assigned_batches(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacherA = User::factory()->create(['role' => 'teacher', 'name' => 'Guru A']);
        $teacherB = User::factory()->create(['role' => 'teacher', 'name' => 'Guru B']);

        $courseA = Course::factory()->create(['name' => 'Kursus Milik Guru A', 'teacher_id' => $teacherA->id, 'created_by' => $operator->id]);
        $courseB = Course::factory()->create(['name' => 'Kursus Milik Guru B', 'teacher_id' => $teacherB->id, 'created_by' => $operator->id]);

        $batchA = Batch::factory()->create([
            'course_id' => $courseA->id,
            'teacher_id' => $teacherA->id,
            'name' => 'Batch Khusus Guru A',
            'created_by' => $operator->id,
        ]);

        $batchB = Batch::factory()->create([
            'course_id' => $courseB->id,
            'teacher_id' => $teacherB->id,
            'name' => 'Batch Khusus Guru B',
            'created_by' => $operator->id,
        ]);

        // When Teacher A visits, they should see Batch A, NOT Batch B
        $this->actingAs($teacherA);

        Livewire::test(Index::class)
            ->assertSee('Batch Khusus Guru A')
            ->assertSee('Kursus Milik Guru A')
            ->assertDontSee('Batch Khusus Guru B')
            ->assertDontSee('Kursus Milik Guru B');

        // When Teacher B visits, they should see Batch B, NOT Batch A
        $this->actingAs($teacherB);

        Livewire::test(Index::class)
            ->assertSee('Batch Khusus Guru B')
            ->assertSee('Kursus Milik Guru B')
            ->assertDontSee('Batch Khusus Guru A')
            ->assertDontSee('Kursus Milik Guru A');
    }

    public function test_teacher_can_filter_batches_by_status(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);

        Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'name' => 'Batch Sedang Aktif',
            'status' => 'active',
            'created_by' => $operator->id,
        ]);

        Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'name' => 'Batch Sudah Selesai',
            'status' => 'completed',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher);

        Livewire::test(Index::class)
            ->call('setFilter', 'berjalan')
            ->assertSee('Batch Sedang Aktif')
            ->assertDontSee('Batch Sudah Selesai')
            ->call('setFilter', 'selesai')
            ->assertSee('Batch Sudah Selesai')
            ->assertDontSee('Batch Sedang Aktif')
            ->call('setFilter', 'all')
            ->assertSee('Batch Sedang Aktif')
            ->assertSee('Batch Sudah Selesai');
    }

    public function test_teacher_can_search_batches(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);

        Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'name' => 'Batch React Native Mobile',
            'created_by' => $operator->id,
        ]);

        Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'name' => 'Batch Python Data Analysis',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher);

        Livewire::test(Index::class)
            ->set('search', 'React')
            ->assertSee('Batch React Native Mobile')
            ->assertDontSee('Batch Python Data Analysis');
    }

    public function test_teacher_can_sort_batches(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);

        $batch1 = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'name' => 'Batch Jadwal Jauh',
            'start_date' => '2026-12-01',
            'created_by' => $operator->id,
        ]);

        $batch2 = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'name' => 'Batch Jadwal Dekat',
            'start_date' => '2026-11-20',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher);

        Livewire::test(Index::class)
            ->set('sortBy', 'jadwal')
            ->assertSeeInOrder(['Batch Jadwal Dekat', 'Batch Jadwal Jauh']);
    }

    public function test_teacher_can_view_batch_detail_page_for_assigned_batch(): void
    {
        $operator = User::factory()->create(['role' => 'operator', 'name' => 'Sari Handayani']);
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Budi Santoso']);
        $course = Course::factory()->create([
            'name' => 'Web Development Dasar',
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
        ]);

        $batch = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'name' => 'Batch 3 — Reguler Sore',
            'batch_code' => 'BATCH-WDD-003',
            'quota' => 40,
            'created_by' => $operator->id,
        ]);

        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'title' => 'Sesi 1: Pengenalan HTML & CSS',
            'session_number' => 1,
            'status' => 'scheduled',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher)
            ->get(route('teacher.batch.show', $batch))
            ->assertOk()
            ->assertSee('Batch 3 — Reguler Sore')
            ->assertSee('Web Development Dasar')
            ->assertSee('BATCH-WDD-003')
            ->assertSee('Sari Handayani');

        Livewire::actingAs($teacher)
            ->test(Show::class, ['batch' => $batch])
            ->assertSee('Batch 3 — Reguler Sore')
            ->call('switchTab', 'tab-jadwal')
            ->assertSee('Sesi 1: Pengenalan HTML & CSS');
    }

    public function test_teacher_cannot_view_batch_detail_of_another_teacher(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacherA = User::factory()->create(['role' => 'teacher', 'name' => 'Guru A']);
        $teacherB = User::factory()->create(['role' => 'teacher', 'name' => 'Guru B']);

        $course = Course::factory()->create(['teacher_id' => $teacherB->id, 'created_by' => $operator->id]);
        $batchB = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacherB->id,
            'name' => 'Batch Milik Guru B',
            'created_by' => $operator->id,
        ]);

        // Teacher A tries to view Teacher B's batch
        $this->actingAs($teacherA)
            ->get(route('teacher.batch.show', $batchB))
            ->assertForbidden();
    }

    public function test_teacher_can_create_session_for_their_batch(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Budi Santoso']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);
        $batch = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher);

        Livewire::test(Show::class, ['batch' => $batch])
            ->call('openCreateSessionModal')
            ->assertSet('showSessionModal', true)
            ->set('sessionNumber', 1)
            ->set('sessionTitle', 'Pengenalan HTML Semantik & CSS Modern')
            ->set('sessionDate', '2026-11-25')
            ->set('sessionStartTime', '16:00')
            ->set('sessionEndTime', '17:30')
            ->set('sessionZoomLink', 'https://zoom.us/j/88219204410')
            ->set('sessionMeetingId', '882 1920 4410')
            ->set('sessionDescription', 'Materi fondasi web development.')
            ->call('saveSession')
            ->assertHasNoErrors()
            ->assertSet('showSessionModal', false);

        $this->assertDatabaseHas('course_sessions', [
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'title' => 'Pengenalan HTML Semantik & CSS Modern',
            'session_number' => 1,
            'zoom_meeting_id' => '882 1920 4410',
        ]);
    }

    public function test_teacher_can_edit_session_for_their_batch(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Budi Santoso']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);
        $batch = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
        ]);

        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'title' => 'Judul Awal',
            'session_number' => 1,
            'start_time' => '16:00',
            'end_time' => '17:30',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher);

        Livewire::test(Show::class, ['batch' => $batch])
            ->call('openEditSessionModal', $session->id)
            ->assertSet('showSessionModal', true)
            ->assertSet('editingSessionId', $session->id)
            ->set('sessionTitle', 'Judul Sesi yang Diubah oleh Guru')
            ->set('sessionStartTime', '19:00')
            ->set('sessionEndTime', '20:30')
            ->call('saveSession')
            ->assertHasNoErrors()
            ->assertSet('showSessionModal', false);

        $this->assertDatabaseHas('course_sessions', [
            'id' => $session->id,
            'title' => 'Judul Sesi yang Diubah oleh Guru',
            'start_time' => '19:00',
            'end_time' => '20:30',
        ]);
    }

    public function test_teacher_can_delete_session_for_their_batch(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);
        $batch = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
        ]);

        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher);

        Livewire::test(Show::class, ['batch' => $batch])
            ->call('confirmDeleteSession', $session->id)
            ->assertSet('showDeleteSessionModal', true)
            ->call('deleteSession')
            ->assertSet('showDeleteSessionModal', false);

        $this->assertDatabaseMissing('course_sessions', [
            'id' => $session->id,
        ]);
    }

    public function test_teacher_can_add_and_delete_material_for_their_batch(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);
        $batch = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher);

        // Add material
        $comp = Livewire::test(Show::class, ['batch' => $batch])
            ->call('openCreateMaterialModal')
            ->assertSet('showMaterialModal', true)
            ->set('materialTitle', 'Slide Modul 1: Pengantar HTML & CSS')
            ->set('materialType', 'slide')
            ->set('materialLink', 'https://slides.google.com/sample')
            ->set('materialDescription', 'Slide pengantar materi pertemuan perdana.')
            ->call('saveMaterial')
            ->assertHasNoErrors()
            ->assertSet('showMaterialModal', false);

        $this->assertDatabaseHas('course_materials', [
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'title' => 'Slide Modul 1: Pengantar HTML & CSS',
            'type' => 'slide',
        ]);

        $material = CourseMaterial::where('title', 'Slide Modul 1: Pengantar HTML & CSS')->first();
        $this->assertNotNull($material);

        // Delete material
        $comp->call('confirmDeleteMaterial', $material->id)
            ->assertSet('showDeleteMaterialModal', true)
            ->call('deleteMaterial')
            ->assertSet('showDeleteMaterialModal', false);

        $this->assertDatabaseMissing('course_materials', [
            'id' => $material->id,
        ]);
    }

    public function test_teacher_can_create_material_via_material_create_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);
        $batch = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'name' => 'Batch Web Dev Sore',
            'created_by' => $operator->id,
        ]);

        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'title' => 'Sesi 1: Dasar HTML',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($teacher);

        Livewire::test(MaterialCreate::class)
            ->set('batchId', $batch->id)
            ->set('sessionId', $session->id)
            ->set('title', 'Cheatsheet CSS Flexbox Lengkap')
            ->set('type', 'document')
            ->set('externalLink', 'https://drive.google.com/cheatsheet')
            ->set('description', 'Panduan ringkas sintaks CSS flexbox.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('teacher.material.index'));

        $this->assertDatabaseHas('course_materials', [
            'batch_id' => $batch->id,
            'course_session_id' => $session->id,
            'teacher_id' => $teacher->id,
            'title' => 'Cheatsheet CSS Flexbox Lengkap',
            'type' => 'document',
        ]);
    }

    public function test_teacher_can_view_and_delete_material_on_material_index_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $course = Course::factory()->create(['teacher_id' => $teacher->id, 'created_by' => $operator->id]);
        $batch = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
        ]);

        $material = CourseMaterial::factory()->create([
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'title' => 'Materi Belajar Python Starter',
        ]);

        $this->actingAs($teacher);

        Livewire::test(MaterialIndex::class)
            ->assertSee('Materi Belajar Python Starter')
            ->call('deleteMaterial', $material->id);

        $this->assertDatabaseMissing('course_materials', [
            'id' => $material->id,
        ]);
    }
}
