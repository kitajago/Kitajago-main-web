<?php

namespace Tests\Feature;

use App\Livewire\Features\Operator\Session\Form;
use App\Livewire\Features\Operator\Session\Index;
use App\Livewire\Features\Operator\Session\StatusModal;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OperatorSessionCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_operator_session_pages(): void
    {
        $this->get(route('operator.session.index'))
            ->assertRedirect(route('login'));

        $this->get(route('operator.session.create'))
            ->assertRedirect(route('login'));
    }

    public function test_non_operator_user_cannot_access_operator_session_pages(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);

        $this->actingAs($participant)
            ->get(route('operator.session.index'))
            ->assertForbidden();

        $this->actingAs($participant)
            ->get(route('operator.session.create'))
            ->assertForbidden();
    }

    public function test_operator_can_access_session_index_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator)
            ->get(route('operator.session.index'))
            ->assertOk()
            ->assertSee('Sesi & Jadwal Pembelajaran')
            ->assertSee('+ Tambah Sesi');
    }

    public function test_operator_can_access_session_create_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator)
            ->get(route('operator.session.create'))
            ->assertOk()
            ->assertSee('Tambah Sesi Pembelajaran Baru')
            ->assertSee('Simpan Jadwal Sesi');
    }

    public function test_operator_can_access_session_edit_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch = Batch::factory()->create(['course_id' => $course->id, 'created_by' => $operator->id]);
        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'title' => 'Sesi Pengenalan Algoritma',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator)
            ->get(route('operator.session.edit', $session))
            ->assertOk()
            ->assertSee('Edit Jadwal & Detail Sesi')
            ->assertSee('Sesi Pengenalan Algoritma');
    }

    public function test_operator_can_create_session_via_form(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Budi Santoso']);
        $course = Course::factory()->create(['name' => 'Web Development Dasar', 'created_by' => $operator->id]);
        $batch = Batch::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Form::class)
            ->set('batchId', $batch->id)
            ->set('teacherId', $teacher->id)
            ->set('title', 'Sesi 5: Responsive Web Layout dengan CSS Grid')
            ->set('sessionNumber', 5)
            ->set('date', '2026-11-20')
            ->set('startTime', '16:00')
            ->set('endTime', '17:30')
            ->set('zoomLink', 'https://zoom.us/j/88219204410')
            ->set('zoomMeetingId', '882 1920 4410')
            ->set('zoomPasscode', 'jago2026')
            ->set('status', 'scheduled')
            ->set('description', 'Materi komponen web responsif.')
            ->set('internalNotes', 'Briefing 15 menit sebelum sesi.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('operator.session.index'));

        $this->assertDatabaseHas('course_sessions', [
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'title' => 'Sesi 5: Responsive Web Layout dengan CSS Grid',
            'session_number' => 5,
            'zoom_meeting_id' => '882 1920 4410',
            'status' => 'scheduled',
            'created_by' => $operator->id,
        ]);

        $createdSession = CourseSession::where('title', 'Sesi 5: Responsive Web Layout dengan CSS Grid')->first();
        $this->assertNotNull($createdSession);
        $this->assertEquals('2026-11-20', $createdSession->date->format('Y-m-d'));
    }

    public function test_operator_can_edit_session_via_form(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch = Batch::factory()->create(['course_id' => $course->id, 'created_by' => $operator->id]);
        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'title' => 'Judul Lama',
            'session_number' => 1,
            'status' => 'scheduled',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Form::class, ['session' => $session])
            ->set('title', 'Judul Baru yang Diperbarui')
            ->set('status', 'ongoing')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('operator.session.index'));

        $this->assertDatabaseHas('course_sessions', [
            'id' => $session->id,
            'title' => 'Judul Baru yang Diperbarui',
            'status' => 'ongoing',
        ]);
    }

    public function test_operator_can_quick_update_status_via_index_modal(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch = Batch::factory()->create(['course_id' => $course->id, 'created_by' => $operator->id]);
        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'status' => 'scheduled',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->call('openStatusModal', $session->id)
            ->assertSet('selectedSessionId', $session->id)
            ->assertSet('showStatusModal', true)
            ->set('targetStatus', 'ongoing')
            ->set('statusNote', 'Sesi telah dibuka di Zoom room utama')
            ->call('updateSessionStatus')
            ->assertSet('showStatusModal', false);

        $this->assertDatabaseHas('course_sessions', [
            'id' => $session->id,
            'status' => 'ongoing',
        ]);
    }

    public function test_operator_can_delete_session(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch = Batch::factory()->create(['course_id' => $course->id, 'created_by' => $operator->id]);
        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'title' => 'Sesi yang Akan Dihapus',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->call('confirmDelete', $session->id)
            ->assertSet('deletingSessionId', $session->id)
            ->assertSet('showDeleteModal', true)
            ->call('deleteSession')
            ->assertSet('showDeleteModal', false);

        $this->assertDatabaseMissing('course_sessions', [
            'id' => $session->id,
        ]);
    }

    public function test_operator_can_filter_sessions_by_batch_and_status(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch1 = Batch::factory()->create(['course_id' => $course->id, 'name' => 'Batch Alpha', 'created_by' => $operator->id]);
        $batch2 = Batch::factory()->create(['course_id' => $course->id, 'name' => 'Batch Beta', 'created_by' => $operator->id]);

        $session1 = CourseSession::factory()->create([
            'batch_id' => $batch1->id,
            'title' => 'Sesi Alpha 1',
            'status' => 'scheduled',
            'created_by' => $operator->id,
        ]);
        $session2 = CourseSession::factory()->create([
            'batch_id' => $batch2->id,
            'title' => 'Sesi Beta 1',
            'status' => 'completed',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->set('batchFilter', (string) $batch1->id)
            ->assertSee('Sesi Alpha 1')
            ->assertDontSee('Sesi Beta 1')
            ->set('batchFilter', 'all')
            ->set('statusFilter', 'completed')
            ->assertSee('Sesi Beta 1')
            ->assertDontSee('Sesi Alpha 1');
    }

    public function test_operator_can_search_sessions(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch = Batch::factory()->create(['course_id' => $course->id, 'created_by' => $operator->id]);

        CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'title' => 'Belajar Flutter State Management',
            'created_by' => $operator->id,
        ]);
        CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'title' => 'Materi Database Relasional',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->set('search', 'Flutter')
            ->assertSee('Belajar Flutter State Management')
            ->assertDontSee('Materi Database Relasional');
    }

    public function test_operator_can_generate_zoom_link(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch = Batch::factory()->create(['course_id' => $course->id, 'created_by' => $operator->id]);
        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'zoom_link' => null,
            'zoom_meeting_id' => null,
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->call('generateZoomLink', $session->id);

        $session->refresh();
        $this->assertNotNull($session->zoom_link);
        $this->assertNotNull($session->zoom_meeting_id);
    }

    public function test_conflict_warning_is_detected_when_teacher_has_overlapping_session(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Budi Santoso']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch = Batch::factory()->create(['course_id' => $course->id, 'teacher_id' => $teacher->id, 'created_by' => $operator->id]);

        // Existing session for this teacher: 16:00 - 17:30
        CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'teacher_id' => $teacher->id,
            'title' => 'Sesi Web Dev Existing',
            'date' => '2026-11-25',
            'start_time' => '16:00:00',
            'end_time' => '17:30:00',
            'status' => 'scheduled',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        // Try creating another session for same teacher on same date with overlapping time: 16:30 - 18:00
        $component = Livewire::test(Form::class)
            ->set('batchId', $batch->id)
            ->set('teacherId', $teacher->id)
            ->set('date', '2026-11-25')
            ->set('startTime', '16:30')
            ->set('endTime', '18:00');

        $this->assertNotNull($component->get('conflictWarning'));
        $this->assertStringContainsString('Peringatan Bentrok', $component->get('conflictWarning'));

        // Apply recommended time (19:30 - 21:00) which has no conflict
        $component->call('applyRecommendationTime', '19:30', '21:00');
        $this->assertNull($component->get('conflictWarning'));
    }

    public function test_status_modal_page_can_update_status(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);
        $batch = Batch::factory()->create(['course_id' => $course->id, 'created_by' => $operator->id]);
        $session = CourseSession::factory()->create([
            'batch_id' => $batch->id,
            'status' => 'ongoing',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::withQueryParams(['session_id' => $session->id])
            ->test(StatusModal::class)
            ->assertSee($session->title)
            ->call('selectTargetStatus', 'completed')
            ->set('statusNote', 'Selesai tanpa kendala')
            ->call('confirmUpdate')
            ->assertRedirect(route('operator.session.index'));

        $this->assertDatabaseHas('course_sessions', [
            'id' => $session->id,
            'status' => 'completed',
        ]);
    }
}
