<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Features\Admin\User\Index as Users;
use App\Livewire\Features\Admin\User\Students;
use App\Livewire\Features\Assessment\Runner;
use App\Livewire\Features\Participant\ClassDetail\Index as ClassDetail;
use App\Livewire\Features\Teacher\Batch\Show as TeacherBatch;
use App\Models\Assessment;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PrivateClassAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_student_who_learns_from_the_private_class_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $batch = Batch::factory()->for(Course::factory()->create(['service_type' => 'online-exclusive']))->create([
            'status' => 'active',
            'quota' => 1,
            'teacher_id' => $teacher->id,
        ]);
        $session = CourseSession::factory()->for($batch)->create();
        Livewire::actingAs($teacher)->test(TeacherBatch::class, ['batch' => $batch])
            ->set('coursePlanUrl', 'https://www.youtube.com/watch?v=abcdefghijk')->call('saveCoursePlan')
            ->set('recordingLinks.'.$session->id, 'https://youtu.be/lmnopqrstuv')->call('saveRecording', $session->id)
            ->assertHasNoErrors();
        CourseMaterial::factory()->for($batch)->create([
            'status' => 'approved',
            'external_link' => 'https://www.youtube.com/shorts/01234567890',
        ]);
        $practice = Assessment::factory()->released()->create();
        $practice->batches()->attach($batch);
        $question = Question::factory()->approved()->create();
        $practice->questions()->attach($question, ['position' => 1]);

        $this->actingAs($admin)->get(route('admin.user.students'))->assertOk()->assertSee('Tambah akun siswa');
        Livewire::test(Students::class)->set('email', 'salsabila@example.test')->call('save')->assertHasNoErrors();
        $student = User::whereEmail('salsabila@example.test')->sole();
        $this->assertFalse($student->enrolledBatches()->exists());

        $this->get(route('admin.user.index', ['student' => $student->id]))->assertOk()->assertSee('Beri akses Kitajago Private');
        Livewire::test(Users::class)->call('selectUser', $student->id)
            ->set('privateBatchId', $batch->id)->call('grantPrivateAccess')->assertHasNoErrors()->assertSee('Akses aktif');
        Livewire::test(Students::class)->call('delete', $student->id)->assertHasErrors('delete');
        $this->assertDatabaseCount('orders', 0);
        $this->assertTrue($student->enrolledBatches()->whereKey($batch->id)->exists());

        auth()->logout();
        Livewire::test(Login::class)->set('email', $student->email)->set('password', 'Kitajago01')
            ->call('login')->assertHasNoErrors()->assertRedirect(route('participant.dashboard'));
        $this->assertAuthenticatedAs($student);

        $this->get(route('participant.class-detail.index', $batch))->assertOk()
            ->assertSee('youtube-nocookie.com/embed/abcdefghijk')
            ->assertSee('youtube-nocookie.com/embed/lmnopqrstuv')
            ->assertSee('youtube-nocookie.com/embed/01234567890')
            ->assertSee($practice->title);
        Livewire::test(ClassDetail::class, ['batch' => $batch])->call('selectPractice', $practice->id)
            ->assertHasNoErrors()->assertSee('Mulai latihan');
        Livewire::test(Runner::class, ['batch' => $batch, 'assessment' => $practice, 'embedded' => true])
            ->call('start')->set('selections.'.$question->id, '1')->call('submit')
            ->assertHasNoErrors()->assertSee('1/1 benar');

        $this->flushSession();
        $this->actingAs(User::factory()->create(['role' => 'participant']))
            ->get(route('participant.class-detail.index', $batch))->assertNotFound();
    }

    public function test_non_private_batch_cannot_be_granted_as_private_access(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'participant']);
        $batch = Batch::factory()->for(Course::factory()->create(['service_type' => 'online-basic']))->create();

        Livewire::actingAs($admin)->test(Users::class)->call('selectUser', $student->id)
            ->set('privateBatchId', $batch->id)->call('grantPrivateAccess')->assertHasErrors('privateBatchId');

        $this->assertFalse($student->enrolledBatches()->exists());
    }

    public function test_admin_can_edit_and_delete_a_student_account_without_learning_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'participant']);

        Livewire::actingAs($admin)->test(Students::class)->call('edit', $student->id)
            ->set('name', 'Salsabila')->set('email', 'salsabila@example.test')->call('save')->assertHasNoErrors();
        $this->assertDatabaseHas('users', ['id' => $student->id, 'name' => 'Salsabila', 'email' => 'salsabila@example.test']);
        Livewire::test(Students::class)->call('delete', $student->id)->assertHasNoErrors();
        $this->assertModelMissing($student);
    }
}
