<?php

namespace Tests\Feature;

use App\Livewire\Features\Operator\Attendance\Index as OperatorAttendanceIndex;
use App\Livewire\Features\Teacher\Attendance\Create as TeacherAttendanceCreate;
use App\Livewire\Features\Teacher\Attendance\History as TeacherAttendanceHistory;
use App\Livewire\Features\Teacher\Attendance\Index as TeacherAttendanceIndex;
use App\Models\Attendance;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AttendanceFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;

    private User $otherTeacher;

    private User $operator;

    private User $participant;

    private Course $course;

    private Batch $teacherBatch;

    private Batch $otherBatch;

    private CourseSession $teacherSession;

    private CourseSession $otherSession;

    protected function setUp(): void
    {
        parent::setUp();

        $this->teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Guru A']);
        $this->otherTeacher = User::factory()->create(['role' => 'teacher', 'name' => 'Guru B']);
        $this->operator = User::factory()->create(['role' => 'operator', 'name' => 'Operator 1']);
        $this->participant = User::factory()->create(['role' => 'participant', 'name' => 'Siswa 1']);

        $this->course = Course::factory()->create(['created_by' => $this->operator->id]);

        $this->teacherBatch = Batch::factory()->create([
            'course_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'created_by' => $this->operator->id,
            'name' => 'Batch Guru A',
            'status' => 'active',
        ]);

        $this->otherBatch = Batch::factory()->create([
            'course_id' => $this->course->id,
            'teacher_id' => $this->otherTeacher->id,
            'created_by' => $this->operator->id,
            'name' => 'Batch Guru B',
            'status' => 'active',
        ]);

        $this->teacherSession = CourseSession::factory()->create([
            'batch_id' => $this->teacherBatch->id,
            'teacher_id' => $this->teacher->id,
            'created_by' => $this->teacher->id,
            'title' => 'Sesi Pengenalan Guru A',
            'session_number' => 1,
            'date' => now()->toDateString(),
            'status' => 'completed',
            'attendance_status' => 'unfilled',
        ]);

        $this->otherSession = CourseSession::factory()->create([
            'batch_id' => $this->otherBatch->id,
            'teacher_id' => $this->otherTeacher->id,
            'created_by' => $this->otherTeacher->id,
            'title' => 'Sesi Pengenalan Guru B',
            'session_number' => 1,
            'date' => now()->toDateString(),
            'status' => 'completed',
            'attendance_status' => 'unfilled',
        ]);

        // Enroll students in teacherBatch
        $this->teacherBatch->students()->attach([
            $this->participant->id => ['student_id_number' => 'JK-2025-001', 'status' => 'active'],
        ]);
    }

    public function test_unauthenticated_user_cannot_access_teacher_or_operator_attendance(): void
    {
        $this->get(route('teacher.attendance.index'))->assertRedirect(route('login'));
        $this->get(route('operator.attendance.index'))->assertRedirect(route('login'));
    }

    public function test_participant_cannot_access_teacher_or_operator_attendance(): void
    {
        $this->actingAs($this->participant);

        $this->get(route('teacher.attendance.index'))->assertForbidden();
        $this->get(route('operator.attendance.index'))->assertForbidden();
    }

    public function test_teacher_can_view_attendance_index_scoped_to_their_batches(): void
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('teacher.attendance.index'));
        $response->assertOk();
        $response->assertSee('Sesi Pengenalan Guru A');
        $response->assertDontSee('Sesi Pengenalan Guru B');

        Livewire::test(TeacherAttendanceIndex::class)
            ->assertSee('Sesi Pengenalan Guru A')
            ->assertDontSee('Sesi Pengenalan Guru B')
            ->assertSee('Batch Guru A');
    }

    public function test_teacher_cannot_access_attendance_create_for_another_teachers_session(): void
    {
        $this->actingAs($this->teacher);

        $this->get(route('teacher.attendance.create', $this->otherSession))
            ->assertForbidden();
    }

    public function test_teacher_can_access_attendance_create_for_their_session(): void
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('teacher.attendance.create', $this->teacherSession));
        $response->assertOk();
        $response->assertSee('Sesi 1: Sesi Pengenalan Guru A');
        $response->assertSee('Siswa 1');
    }

    public function test_teacher_can_mark_and_save_attendance(): void
    {
        $this->actingAs($this->teacher);

        $student2 = User::factory()->create(['role' => 'participant', 'name' => 'Siswa 2']);
        $this->teacherBatch->students()->attach([
            $student2->id => ['student_id_number' => 'JK-2025-002', 'status' => 'active'],
        ]);

        Livewire::test(TeacherAttendanceCreate::class, ['session' => $this->teacherSession])
            ->call('setStatus', $this->participant->id, 'hadir')
            ->call('setStatus', $student2->id, 'izin')
            ->set("attendances.{$student2->id}.notes", 'Ada acara keluarga')
            ->call('saveAttendance')
            ->assertSet('showToast', true);

        $this->assertDatabaseHas('attendances', [
            'course_session_id' => $this->teacherSession->id,
            'user_id' => $this->participant->id,
            'status' => 'hadir',
        ]);

        $this->assertDatabaseHas('attendances', [
            'course_session_id' => $this->teacherSession->id,
            'user_id' => $student2->id,
            'status' => 'izin',
            'notes' => 'Ada acara keluarga',
        ]);

        $this->assertDatabaseHas('course_sessions', [
            'id' => $this->teacherSession->id,
            'attendance_status' => 'filled',
        ]);
    }

    public function test_teacher_can_mark_all_present(): void
    {
        $this->actingAs($this->teacher);

        $student2 = User::factory()->create(['role' => 'participant', 'name' => 'Siswa 2']);
        $this->teacherBatch->students()->attach([
            $student2->id => ['student_id_number' => 'JK-2025-002', 'status' => 'active'],
        ]);

        Livewire::test(TeacherAttendanceCreate::class, ['session' => $this->teacherSession])
            ->call('markAllPresent')
            ->call('saveAttendance');

        $this->assertDatabaseHas('attendances', [
            'course_session_id' => $this->teacherSession->id,
            'user_id' => $this->participant->id,
            'status' => 'hadir',
        ]);

        $this->assertDatabaseHas('attendances', [
            'course_session_id' => $this->teacherSession->id,
            'user_id' => $student2->id,
            'status' => 'hadir',
        ]);
    }

    public function test_teacher_can_save_and_lock_attendance(): void
    {
        $this->actingAs($this->teacher);

        Livewire::test(TeacherAttendanceCreate::class, ['session' => $this->teacherSession])
            ->call('saveAndLockAttendance')
            ->assertSet('mode', 'locked');

        $this->assertDatabaseHas('course_sessions', [
            'id' => $this->teacherSession->id,
            'attendance_status' => 'locked',
        ]);
    }

    public function test_teacher_can_view_attendance_history_matrix(): void
    {
        $this->actingAs($this->teacher);

        Attendance::create([
            'course_session_id' => $this->teacherSession->id,
            'batch_id' => $this->teacherBatch->id,
            'user_id' => $this->participant->id,
            'status' => 'hadir',
            'recorded_by' => $this->teacher->id,
            'recorded_at' => now(),
        ]);

        Livewire::test(TeacherAttendanceHistory::class)
            ->assertOk()
            ->assertSee('Batch Guru A')
            ->assertSee('Siswa 1')
            ->assertSee('100%');
    }

    public function test_operator_can_view_attendance_monitoring_index(): void
    {
        $this->actingAs($this->operator);

        $response = $this->get(route('operator.attendance.index'));
        $response->assertOk();
        $response->assertSee('Monitoring &amp; Kelola Kehadiran Siswa', false);

        Livewire::test(OperatorAttendanceIndex::class)
            ->assertOk()
            ->assertSee('Batch Guru A')
            ->assertSee('Guru A');
    }

    public function test_operator_can_open_modal_and_update_attendance_for_any_session(): void
    {
        $this->actingAs($this->operator);

        Livewire::test(OperatorAttendanceIndex::class)
            ->call('openEditModal', $this->teacherSession->id)
            ->assertSet('showEditModal', true)
            ->call('setModalStatus', $this->participant->id, 'sakit')
            ->set("modalAttendances.{$this->participant->id}.notes", 'Sakit demam')
            ->call('saveModalAttendance')
            ->assertSet('showEditModal', false);

        $this->assertDatabaseHas('attendances', [
            'course_session_id' => $this->teacherSession->id,
            'user_id' => $this->participant->id,
            'status' => 'sakit',
            'notes' => 'Sakit demam',
            'recorded_by' => $this->operator->id,
        ]);

        $this->assertDatabaseHas('course_sessions', [
            'id' => $this->teacherSession->id,
            'attendance_status' => 'filled',
        ]);
    }

    public function test_operator_can_lock_and_unlock_session_attendance(): void
    {
        $this->actingAs($this->operator);

        Livewire::test(OperatorAttendanceIndex::class)
            ->call('toggleLockSession', $this->teacherSession->id);

        $this->assertDatabaseHas('course_sessions', [
            'id' => $this->teacherSession->id,
            'attendance_status' => 'locked',
        ]);

        Livewire::test(OperatorAttendanceIndex::class)
            ->call('toggleLockSession', $this->teacherSession->id);

        $this->assertDatabaseHas('course_sessions', [
            'id' => $this->teacherSession->id,
            'attendance_status' => 'filled',
        ]);
    }

    public function test_operator_can_send_whatsapp_reminder(): void
    {
        $this->actingAs($this->operator);

        Livewire::test(OperatorAttendanceIndex::class)
            ->call('sendWhatsappReminder', $this->teacherSession->id)
            ->assertSet('showToast', true);
    }
}
