<?php

namespace Tests\Feature;

use App\Livewire\Features\Operator\Batch\Create;
use App\Livewire\Features\Operator\Batch\Edit;
use App\Livewire\Features\Operator\Batch\Index;
use App\Livewire\Features\Operator\Batch\Show;
use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OperatorBatchCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_operator_batch_pages(): void
    {
        $this->get(route('operator.batch.index'))
            ->assertRedirect(route('login'));

        $this->get(route('operator.batch.create'))
            ->assertRedirect(route('login'));
    }

    public function test_non_operator_user_cannot_access_operator_batch_pages(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);

        $this->actingAs($participant)
            ->get(route('operator.batch.index'))
            ->assertForbidden();

        $this->actingAs($participant)
            ->get(route('operator.batch.create'))
            ->assertForbidden();
    }

    public function test_operator_can_access_batch_index_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator)
            ->get(route('operator.batch.index'))
            ->assertOk()
            ->assertSee('Batch Ditugaskan')
            ->assertSee('Tambah Batch');
    }

    public function test_operator_can_access_batch_create_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator)
            ->get(route('operator.batch.create'))
            ->assertOk()
            ->assertSee('Tambah Batch Baru')
            ->assertSee('Simpan Batch');
    }

    public function test_operator_can_create_batch_via_create_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Budi Santoso']);
        $course = Course::factory()->create(['name' => 'Web Development Dasar', 'created_by' => $operator->id]);

        $this->actingAs($operator);

        Livewire::test(Create::class)
            ->set('courseId', $course->id)
            ->set('name', 'Batch 3 — Reguler Sore')
            ->set('batchCode', 'BATCH-WDD-003')
            ->set('teacherId', $teacher->id)
            ->set('startDate', '2026-12-01')
            ->set('endDate', '2027-01-15')
            ->set('quota', 35)
            ->set('status', 'active')
            ->set('zoomLink', 'https://zoom.us/j/987654321')
            ->set('scheduleInfo', 'Senin & Kamis, 19:00 WIB')
            ->set('description', 'Batch reguler sesi malam.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('operator.batch.index'));

        $this->assertDatabaseHas('batches', [
            'course_id' => $course->id,
            'name' => 'Batch 3 — Reguler Sore',
            'batch_code' => 'BATCH-WDD-003',
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
            'quota' => 35,
            'status' => 'active',
            'zoom_link' => 'https://zoom.us/j/987654321',
            'schedule_info' => 'Senin & Kamis, 19:00 WIB',
        ]);
    }

    public function test_operator_cannot_create_batch_with_invalid_data(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator);

        Livewire::test(Create::class)
            ->set('courseId', null)
            ->set('name', '')
            ->set('quota', 0)
            ->set('startDate', '2026-12-10')
            ->set('endDate', '2026-12-01') // Invalid: endDate before startDate
            ->call('save')
            ->assertHasErrors(['courseId', 'name', 'quota', 'endDate']);

        $this->assertDatabaseCount('batches', 0);
    }

    public function test_operator_can_access_batch_edit_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $batch = Batch::factory()->create(['created_by' => $operator->id]);

        $this->actingAs($operator)
            ->get(route('operator.batch.edit', $batch))
            ->assertOk()
            ->assertSee('Edit Batch: '.$batch->name)
            ->assertSee('Simpan Perubahan');
    }

    public function test_operator_can_update_batch_via_edit_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $batch = Batch::factory()->create([
            'name' => 'Batch Lama',
            'quota' => 20,
            'status' => 'upcoming',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Edit::class, ['batch' => $batch])
            ->assertSet('name', 'Batch Lama')
            ->set('name', 'Batch 1 — Weekend Intensif Update')
            ->set('quota', 45)
            ->set('status', 'active')
            ->call('update')
            ->assertHasNoErrors()
            ->assertRedirect(route('operator.batch.index'));

        $this->assertDatabaseHas('batches', [
            'id' => $batch->id,
            'name' => 'Batch 1 — Weekend Intensif Update',
            'quota' => 45,
            'status' => 'active',
        ]);
    }

    public function test_operator_can_access_batch_show_and_view_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $batch = Batch::factory()->create([
            'name' => 'Batch Testing Detail',
            'created_by' => $operator->id,
            'description' => 'Deskripsi detail batch ini.',
        ]);

        $this->actingAs($operator)
            ->get(route('operator.batch.show', $batch))
            ->assertOk()
            ->assertSee('Detail Batch')
            ->assertSee('Batch Testing Detail')
            ->assertSee('Deskripsi detail batch ini.');

        $this->actingAs($operator)
            ->get(route('operator.batch.view', $batch))
            ->assertOk()
            ->assertSee('Batch Testing Detail');
    }

    public function test_operator_can_delete_batch_from_index(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $batch = Batch::factory()->create(['created_by' => $operator->id]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->call('confirmDelete', $batch->id)
            ->assertSet('showDeleteModal', true)
            ->assertSet('deletingId', $batch->id)
            ->call('delete')
            ->assertSet('showDeleteModal', false);

        $this->assertDatabaseMissing('batches', [
            'id' => $batch->id,
        ]);
    }

    public function test_operator_can_delete_batch_from_show_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $batch = Batch::factory()->create(['created_by' => $operator->id]);

        $this->actingAs($operator);

        Livewire::test(Show::class, ['batch' => $batch])
            ->call('confirmDelete')
            ->assertSet('showDeleteModal', true)
            ->call('delete')
            ->assertRedirect(route('operator.batch.index'));

        $this->assertDatabaseMissing('batches', [
            'id' => $batch->id,
        ]);
    }

    public function test_operator_can_search_and_filter_batches(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course1 = Course::factory()->create(['name' => 'Fullstack Laravel', 'created_by' => $operator->id]);
        $course2 = Course::factory()->create(['name' => 'Data Science Python', 'created_by' => $operator->id]);

        Batch::factory()->create([
            'course_id' => $course1->id,
            'name' => 'Batch Awal Laravel',
            'status' => 'active',
            'created_by' => $operator->id,
        ]);

        Batch::factory()->create([
            'course_id' => $course2->id,
            'name' => 'Batch Data Science',
            'status' => 'upcoming',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->set('search', 'Laravel')
            ->assertSee('Batch Awal Laravel')
            ->assertDontSee('Batch Data Science')
            ->set('search', '')
            ->set('filterStatus', 'upcoming')
            ->assertSee('Batch Data Science')
            ->assertDontSee('Batch Awal Laravel')
            ->set('filterStatus', '')
            ->set('filterCourseId', (string) $course1->id)
            ->assertSee('Batch Awal Laravel')
            ->assertDontSee('Batch Data Science');
    }

    public function test_demo_data_is_only_created_by_the_explicit_demo_seeder(): void
    {
        $this->seed();
        $this->assertDatabaseCount('courses', 0);
        $this->assertDatabaseCount('users', 0);
        $this->seed(DemoSeeder::class);

        $this->assertDatabaseCount('courses', 10);
        $this->assertDatabaseCount('batches', 10);

        // Assert diverse course statuses
        $this->assertTrue(Course::where('status', 'active')->exists());
        $this->assertTrue(Course::where('status', 'draft')->exists());
        $this->assertTrue(Course::where('status', 'completed')->exists());

        // Assert diverse batch statuses
        $this->assertTrue(Batch::where('status', 'active')->exists());
        $this->assertTrue(Batch::where('status', 'upcoming')->exists());
        $this->assertTrue(Batch::where('status', 'completed')->exists());
    }
}
