<?php

namespace Tests\Feature;

use App\Livewire\Features\Operator\Class\Create;
use App\Livewire\Features\Operator\Class\Edit;
use App\Livewire\Features\Operator\Class\Index;
use App\Livewire\Features\Operator\Class\Show;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OperatorCourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_operator_class_pages(): void
    {
        $this->get(route('operator.class.index'))
            ->assertRedirect(route('login'));

        $this->get(route('operator.class.create'))
            ->assertRedirect(route('login'));
    }

    public function test_non_operator_user_cannot_access_operator_class_pages(): void
    {
        $participant = User::factory()->create(['role' => 'participant']);

        $this->actingAs($participant)
            ->get(route('operator.class.index'))
            ->assertForbidden();

        $this->actingAs($participant)
            ->get(route('operator.class.create'))
            ->assertForbidden();
    }

    public function test_operator_can_access_class_index_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator)
            ->get(route('operator.class.index'))
            ->assertOk()
            ->assertSee('Kelola Kelas')
            ->assertSee('Tambah Kelas');
    }

    public function test_operator_can_access_class_create_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator)
            ->get(route('operator.class.create'))
            ->assertOk()
            ->assertSee('Tambah Kelas Baru')
            ->assertSee('Simpan Kelas');
    }

    public function test_operator_can_create_class_via_create_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $teacher = User::factory()->create(['role' => 'teacher', 'name' => 'Budi Mentor']);

        $this->actingAs($operator);

        Livewire::test(Create::class)
            ->set('name', 'Laravel Fullstack Pro')
            ->set('category', 'Teknologi')
            ->set('description', 'Kurikulum komprehensif Laravel dan Livewire')
            ->set('teacherId', $teacher->id)
            ->set('quota', 35)
            ->set('price', 650000)
            ->set('status', 'active')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('operator.class.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Fullstack Pro',
            'category' => 'Teknologi',
            'description' => 'Kurikulum komprehensif Laravel dan Livewire',
            'teacher_id' => $teacher->id,
            'created_by' => $operator->id,
            'quota' => 35,
            'price' => 650000,
            'status' => 'active',
        ]);
    }

    public function test_operator_cannot_create_class_with_invalid_data(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        $this->actingAs($operator);

        Livewire::test(Create::class)
            ->set('name', '')
            ->set('category', '')
            ->set('quota', 0)
            ->set('price', -100)
            ->call('save')
            ->assertHasErrors(['name', 'category', 'quota', 'price']);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_operator_can_access_class_edit_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);

        $this->actingAs($operator)
            ->get(route('operator.class.edit', $course))
            ->assertOk()
            ->assertSee('Edit Kelas: '.$course->name)
            ->assertSee('Simpan Perubahan');
    }

    public function test_operator_can_update_class_via_edit_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create([
            'name' => 'Kelas Python Awal',
            'quota' => 20,
            'status' => 'draft',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Edit::class, ['course' => $course])
            ->assertSet('name', 'Kelas Python Awal')
            ->set('name', 'Python Data Science Master')
            ->set('quota', 45)
            ->set('status', 'active')
            ->call('update')
            ->assertHasNoErrors()
            ->assertRedirect(route('operator.class.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Python Data Science Master',
            'quota' => 45,
            'status' => 'active',
        ]);
    }

    public function test_operator_can_access_class_show_and_view_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create([
            'name' => 'Detail Test Kelas',
            'created_by' => $operator->id,
            'description' => 'Ini deskripsi lengkap kelas detail.',
        ]);

        $this->actingAs($operator)
            ->get(route('operator.class.show', $course))
            ->assertOk()
            ->assertSee('Detail Kelas')
            ->assertSee('Detail Test Kelas')
            ->assertSee('Ini deskripsi lengkap kelas detail.');

        $this->actingAs($operator)
            ->get(route('operator.class.view', $course))
            ->assertOk()
            ->assertSee('Detail Test Kelas');
    }

    public function test_operator_can_delete_class_from_index(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->call('confirmDelete', $course->id)
            ->assertSet('showDeleteModal', true)
            ->assertSet('deletingId', $course->id)
            ->call('delete')
            ->assertSet('showDeleteModal', false);

        $this->assertDatabaseMissing('courses', [
            'id' => $course->id,
        ]);
    }

    public function test_operator_can_delete_class_from_show_page(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['created_by' => $operator->id]);

        $this->actingAs($operator);

        Livewire::test(Show::class, ['course' => $course])
            ->call('confirmDelete')
            ->assertSet('showDeleteModal', true)
            ->call('delete')
            ->assertRedirect(route('operator.class.index'));

        $this->assertDatabaseMissing('courses', [
            'id' => $course->id,
        ]);
    }

    public function test_operator_can_search_and_filter_classes(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);

        Course::factory()->create([
            'name' => 'React Native Mobile',
            'category' => 'Teknologi',
            'status' => 'active',
            'created_by' => $operator->id,
        ]);

        Course::factory()->create([
            'name' => 'Graphic Design Mastery',
            'category' => 'Desain',
            'status' => 'draft',
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator);

        Livewire::test(Index::class)
            ->set('search', 'React')
            ->assertSee('React Native Mobile')
            ->assertDontSee('Graphic Design Mastery')
            ->set('search', '')
            ->set('filterStatus', 'draft')
            ->assertSee('Graphic Design Mastery')
            ->assertDontSee('React Native Mobile');
    }
}
