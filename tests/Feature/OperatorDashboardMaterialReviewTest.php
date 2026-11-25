<?php

namespace Tests\Feature;

use App\Livewire\Features\Operator\Attendance\Index as OperatorAttendanceIndex;
use App\Livewire\Features\Operator\Dashboard as OperatorDashboard;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OperatorDashboardMaterialReviewTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;

    private User $teacher;

    private Course $course;

    private Batch $batch;

    private CourseMaterial $material;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => 'operator', 'name' => 'Operator Sari']);
        $this->teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Pak Budi']);
        $this->course = Course::factory()->create(['created_by' => $this->operator->id]);

        $this->batch = Batch::factory()->create([
            'course_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'created_by' => $this->operator->id,
            'name' => 'Web Dev Dasar Batch 3',
            'status' => 'active',
        ]);

        $session = CourseSession::factory()->create([
            'batch_id' => $this->batch->id,
            'teacher_id' => $this->teacher->id,
            'created_by' => $this->teacher->id,
            'title' => 'Sesi 1: HTML Dasar',
            'session_number' => 1,
            'date' => now()->toDateString(),
            'status' => 'completed',
        ]);

        $this->material = CourseMaterial::create([
            'batch_id' => $this->batch->id,
            'course_session_id' => $session->id,
            'teacher_id' => $this->teacher->id,
            'title' => 'Slide Sesi 1: Struktur Web Semantik',
            'type' => 'slide',
            'description' => 'Materi presentasi dasar HTML5 dan struktur semantik.',
            'file_path' => 'materials/slide-1.pdf',
            'file_name' => 'Slide-HTML-Semantik.pdf',
            'file_size' => '4.2 MB',
            'external_link' => 'https://drive.google.com/file/sample',
            'status' => 'pending',
            'curator_notes' => null,
        ]);
    }

    public function test_operator_dashboard_renders_real_pending_materials(): void
    {
        $this->actingAs($this->operator);

        $response = $this->get(route('operator.dashboard'));
        $response->assertOk();
        $response->assertSee('Slide Sesi 1: Struktur Web Semantik');
        $response->assertSee('Pak Budi');
        $response->assertSee('Web Dev Dasar Batch 3');
        $response->assertSee('1 Menunggu Review');

        Livewire::test(OperatorDashboard::class)
            ->assertSee('Slide Sesi 1: Struktur Web Semantik')
            ->assertSee('Pak Budi')
            ->assertSee('1 Modul');
    }

    public function test_operator_can_open_review_modal_on_dashboard(): void
    {
        $this->actingAs($this->operator);

        Livewire::test(OperatorDashboard::class)
            ->call('openReviewModal', $this->material->id)
            ->assertSet('showReviewModal', true)
            ->assertSet('reviewingMaterial.id', $this->material->id);
    }

    public function test_operator_can_approve_material_from_dashboard(): void
    {
        $this->actingAs($this->operator);

        Livewire::test(OperatorDashboard::class)
            ->call('openReviewModal', $this->material->id)
            ->set('curatorNotes', 'Materi sudah sangat lengkap dan terstruktur.')
            ->call('approveMaterial')
            ->assertSet('showReviewModal', false)
            ->assertSet('showToast', true);

        $this->assertDatabaseHas('course_materials', [
            'id' => $this->material->id,
            'status' => 'approved',
            'curator_notes' => 'Materi sudah sangat lengkap dan terstruktur.',
        ]);
    }

    public function test_operator_can_request_revision_from_dashboard(): void
    {
        $this->actingAs($this->operator);

        Livewire::test(OperatorDashboard::class)
            ->call('openReviewModal', $this->material->id)
            ->set('curatorNotes', 'Mohon lengkapi contoh kode di halaman 5.')
            ->call('rejectMaterialWithRevision')
            ->assertSet('showReviewModal', false)
            ->assertSet('showToast', true);

        $this->assertDatabaseHas('course_materials', [
            'id' => $this->material->id,
            'status' => 'revision',
            'curator_notes' => 'Mohon lengkapi contoh kode di halaman 5.',
        ]);
    }

    public function test_operator_can_select_batch_via_cards_in_attendance(): void
    {
        $this->actingAs($this->operator);

        $batchBeta = Batch::factory()->create([
            'course_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'created_by' => $this->operator->id,
            'name' => 'Robotika IoT Cohort 2',
            'status' => 'active',
        ]);

        Livewire::test(OperatorAttendanceIndex::class)
            ->assertSee('Web Dev Dasar Batch 3')
            ->assertSee('Robotika IoT Cohort 2')
            ->call('selectBatch', $batchBeta->id)
            ->assertSet('selectedBatchId', $batchBeta->id);
    }

    public function test_operator_can_search_batch_cards_in_attendance(): void
    {
        $this->actingAs($this->operator);

        $batchBeta = Batch::factory()->create([
            'course_id' => $this->course->id,
            'teacher_id' => $this->teacher->id,
            'created_by' => $this->operator->id,
            'name' => 'Robotika IoT Cohort 2',
            'batch_code' => 'ROBO-002',
            'status' => 'active',
        ]);

        Livewire::test(OperatorAttendanceIndex::class)
            ->set('searchBatch', 'Robotika')
            ->assertSee('Robotika IoT Cohort 2')
            ->assertSee('ROBO-002')
            ->assertDontSee($this->batch->batch_code);
    }
}
