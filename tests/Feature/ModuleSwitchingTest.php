<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Features\Admin\User\Index;
use App\Livewire\Features\Operator\Batch\Create;
use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ModuleSwitchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_only_the_requested_accounts_and_preserves_existing_credentials(): void
    {
        $rapip = User::factory()->create(['email' => 'rapipna19@gmail.com', 'role' => 'admin']);
        $password = 'unique-test-password';

        $this->artisan('db:seed')
            ->expectsQuestion('Kata sandi untuk zakyzahran96@gmail.com (minimal 12 karakter)', $password)
            ->expectsQuestion('Kata sandi untuk kelvinmaulana0123@gmail.com (minimal 12 karakter)', $password)
            ->expectsQuestion('Kata sandi untuk achmadrochman29@gmail.com (minimal 12 karakter)', $password)
            ->assertSuccessful();

        $this->artisan('db:seed')->assertSuccessful();

        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('courses', 0);
        $this->assertDatabaseCount('batches', 0);
        $this->assertSame($rapip->password, $rapip->fresh()->password);
        $this->assertSame('admin', $rapip->fresh()->role);
        $this->assertSame(['participant', 'teacher', 'admin', 'operator'], $rapip->fresh()->availableRoles());

        $zaky = User::where('email', 'zakyzahran96@gmail.com')->sole();
        $this->assertSame(['participant', 'teacher', 'admin', 'operator'], $zaky->availableRoles());
        $this->assertTrue(Hash::check($password, $zaky->password));

        foreach (['kelvinmaulana0123@gmail.com', 'achmadrochman29@gmail.com'] as $email) {
            $this->assertSame(['participant', 'teacher', 'admin'], User::where('email', $email)->sole()->availableRoles());
        }
    }

    public function test_multi_role_user_can_switch_between_assigned_dashboards_with_one_login(): void
    {
        $user = User::factory()->create(['role' => 'participant', 'additional_roles' => ['admin', 'operator']]);

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('participant.dashboard'));

        $this->get(route('participant.dashboard'))
            ->assertOk()
            ->assertSee('Pilih modul')
            ->assertSee('x-init="$nextTick(() => $refs.modules.showModal())"', false)
            ->assertSee(route('modules.switch', 'admin'))
            ->assertSee(route('modules.switch', 'operator'))
            ->assertDontSee(route('modules.switch', 'teacher'));

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('modules.switch', 'teacher'))->assertForbidden();
        $this->post(route('modules.switch', 'admin'))->assertRedirectToRoute('admin.dashboard');
        $this->get(route('admin.user.index'))->assertOk()->assertSee('Admin Kitajago');
        $this->get(route('participant.dashboard'))->assertForbidden();
        $this->post(route('modules.switch', 'operator'))->assertRedirectToRoute('operator.dashboard');
        $this->get(route('operator.class.create'))->assertOk()->assertSee('Operator Operasional');
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('modules.switch', 'participant'))->assertRedirectToRoute('participant.dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertSame('participant', $user->fresh()->role);
    }

    public function test_guests_and_disabled_accounts_cannot_switch_modules(): void
    {
        $this->post(route('modules.switch', 'admin'))->assertRedirectToRoute('login');

        $disabled = User::factory()->create(['role' => 'participant', 'additional_roles' => ['admin'], 'disabled_at' => now()]);

        $this->actingAs($disabled)->post(route('modules.switch', 'admin'))->assertForbidden();
    }

    public function test_single_role_accounts_cannot_open_an_unassigned_module(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'participant']));

        $this->get(route('participant.dashboard'))->assertOk()->assertDontSee('Pilih modul');
        $this->post(route('modules.switch', 'admin'))->assertForbidden();
    }

    public function test_admin_access_can_be_revoked_without_removing_student_enrollment(): void
    {
        $user = User::factory()->create(['role' => 'participant', 'additional_roles' => ['admin']]);
        $batch = Batch::factory()->create();
        $user->enrolledBatches()->attach($batch);
        $this->actingAs($user)->post(route('modules.switch', 'admin'))->assertRedirectToRoute('admin.dashboard');

        Livewire::actingAs(User::factory()->create(['role' => 'admin']))->test(Index::class)
            ->call('selectUser', $user->id)
            ->set('additionalRoles', [])
            ->call('updateAccess')
            ->assertHasNoErrors();

        $this->actingAs($user->fresh());
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('participant.dashboard'))->assertOk();
        $this->assertDatabaseHas('batch_students', ['batch_id' => $batch->id, 'user_id' => $user->id]);
    }

    public function test_admin_can_grant_the_teacher_module_to_another_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'participant']);

        Livewire::actingAs($admin)->test(Index::class)
            ->call('selectUser', $student->id)
            ->set('additionalRoles', ['teacher'])
            ->call('updateAccess')
            ->assertHasNoErrors()
            ->set('role', 'teacher')
            ->assertSee($student->email);

        $this->actingAs($student->fresh())
            ->post(route('modules.switch', 'teacher'))
            ->assertRedirectToRoute('teacher.dashboard');
        $this->get(route('teacher.dashboard'))->assertOk()->assertSee('Guru / Pengajar');
    }

    public function test_batch_can_assign_staff_through_their_additional_modules(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $staff = User::factory()->create(['role' => 'participant', 'additional_roles' => ['teacher', 'operator']]);
        $course = Course::factory()->create();

        Livewire::actingAs($operator)->test(Create::class)
            ->set('courseId', $course->id)
            ->set('name', 'Batch Modul')
            ->set('teacherId', $staff->id)
            ->set('operatorId', $staff->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('operator.batch.index'));

        $this->assertDatabaseHas('batches', ['name' => 'Batch Modul', 'teacher_id' => $staff->id, 'operator_id' => $staff->id]);
    }
}
