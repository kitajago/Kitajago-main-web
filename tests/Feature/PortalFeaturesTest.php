<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\BatchNews;
use App\Livewire\Features\Admin\User\Index as ManageUsers;
use App\Livewire\Features\Operator\Attendance\Index as MonitorAttendance;
use App\Livewire\Features\Operator\Material\Show as Review;
use App\Livewire\Features\Participant\ClassDetail\Index;
use App\Livewire\Features\Participant\Profile\Index as Profile;
use App\Livewire\Features\Teacher\Attendance\Create as TeacherAttendance;
use App\Livewire\Features\Teacher\Batch\Show;
use App\Livewire\Features\Teacher\Material\Create as Upload;
use App\Livewire\Public\Landing;
use App\Models\Batch;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PortalFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_upload_is_private_until_review_and_uses_a_session_in_its_batch(): void
    {
        Storage::fake('local');
        $teacher = User::factory()->create(['role' => 'teacher']);
        $batch = Batch::factory()->create(['teacher_id' => $teacher->id]);
        $session = CourseSession::factory()->for($batch)->create();
        $otherSession = CourseSession::factory()->create(['batch_id' => Batch::factory()->create()->id]);
        $student = User::factory()->create(['role' => 'participant']);
        $batch->students()->attach($student);
        Livewire::actingAs($teacher)->test(Upload::class)->set('batchId', $batch->id)
            ->set('title', 'Modul pecahan')->set('sessionId', $otherSession->id)->set('file', UploadedFile::fake()->create('pecahan.pdf', 20, 'application/pdf'))
            ->call('save')->assertHasErrors('sessionId')->set('sessionId', $session->id)->call('save')->assertHasNoErrors();
        $material = CourseMaterial::sole();
        Storage::disk('local')->assertExists($material->file_path);
        $this->assertSame('pending', $material->status);
        $this->app['session']->flush();
        $this->actingAs($student)->get(route('learning.material', $material))->assertForbidden();
        $this->get(route('participant.class-detail.index', $batch))->assertOk()->assertDontSee('Modul pecahan');
        Livewire::actingAs(User::factory()->create(['role' => 'admin']))->test(Review::class, ['material' => $material])
            ->assertDontSee('Setujui dan publikasikan')->call('review', 'approved')->assertForbidden();
        Livewire::actingAs(User::factory()->create(['role' => 'operator']))->test(Review::class, ['material' => $material])
            ->call('review', 'revision')->assertHasErrors('notes')->call('review', 'approved')->assertHasNoErrors();
        $this->actingAs($student)->get(route('learning.material', $material))->assertDownload('pecahan.pdf');
        $archive = $this->get(route('learning.archive', $batch))->assertDownload('materi-batch-'.$batch->id.'.zip');
        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($archive->baseResponse->getFile()->getPathname()));
        $this->assertNotFalse($zip->locateName($material->id.'-pecahan.pdf'));
        $zip->close();
        unlink($archive->baseResponse->getFile()->getPathname());
        $this->get(route('participant.class-detail.index', $batch))->assertOk()->assertSee('Modul pecahan');
        $this->actingAs(User::factory()->create())->get(route('learning.material', $material))->assertForbidden();
    }

    public function test_opening_attendance_does_not_enroll_anyone_and_outsiders_cannot_be_recorded(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $outsider = User::factory()->create(['role' => 'participant']);
        $session = CourseSession::factory()->create(['batch_id' => Batch::factory()->create(['teacher_id' => $teacher->id])->id]);
        Livewire::actingAs($teacher)->test(TeacherAttendance::class, ['session' => $session])->assertSet('attendances', [])
            ->set('attendances', [$outsider->id => ['status' => 'hadir']])->call('saveAttendance')->assertHasErrors('attendance');
        Livewire::actingAs(User::factory()->create(['role' => 'operator']))->test(MonitorAttendance::class)->call('openEditModal', $session->id)
            ->assertSet('modalAttendances', [])->call('saveModalAttendance')->assertHasErrors('attendance');
        $this->assertDatabaseCount('batch_students', 0);
        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_invitation_link_activates_the_teacher_only_once(): void
    {
        Notification::fake();
        Livewire::actingAs(User::factory()->create(['role' => 'admin']))->test(ManageUsers::class)
            ->set('name', 'Guru Baru')->set('email', 'guru@example.test')->call('invite')->assertHasNoErrors();
        $teacher = User::where('email', 'guru@example.test')->sole();
        $notification = Notification::sent($teacher, ResetPassword::class)->sole();
        auth()->logout();
        $this->get(route('password.reset', ['token' => $notification->token, 'email' => $teacher->email]))->assertOk()->assertSee('Aktivasi akun guru');
        $data = ['token' => $notification->token, 'email' => $teacher->email, 'password' => 'password-baru', 'password_confirmation' => 'password-baru', 'name' => 'Nama Guru'];
        $this->post(route('password.update'), $data)->assertRedirect(route('login'));
        $this->assertNotNull($teacher->fresh()->activated_at);
        $this->assertTrue(Hash::check('password-baru', $teacher->fresh()->password));
        $this->post(route('password.update'), $data)->assertSessionHasErrors('email');
    }

    public function test_profile_persists_and_password_changes_require_current_password(): void
    {
        $student = User::factory()->create(['role' => 'participant', 'password' => 'current-password']);
        Livewire::actingAs($student)->test(Profile::class)->set('name', 'Nama Profil')->set('guardian_name', 'Nama Wali')
            ->call('save')->assertHasNoErrors()->set('password', 'password-baru')->set('password_confirmation', 'password-baru')
            ->set('current_password', 'salah')->call('changePassword')->assertHasErrors('current_password')
            ->set('current_password', 'current-password')->call('changePassword')->assertHasNoErrors();
        $this->assertSame('Nama Wali', $student->fresh()->guardian_name);
        $this->assertTrue(Hash::check('password-baru', $student->fresh()->password));
    }

    public function test_announcements_and_calendar_are_limited_to_the_enrolled_batch(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $batch = Batch::factory()->create(['teacher_id' => $teacher->id]);
        $session = CourseSession::factory()->for($batch)->create(['status' => 'scheduled', 'title' => 'Latihan Pecahan']);
        $student = User::factory()->create(['role' => 'participant']);
        $batch->students()->attach($student);
        Livewire::actingAs($teacher)->test(BatchNews::class, ['batch' => $batch])->set('body', 'Siapkan buku latihan')->call('publish')->assertHasNoErrors();
        Livewire::actingAs($student)->test(BatchNews::class)->assertSee('Siapkan buku latihan')->call('markRead', 1)->assertDontSee('Tandai dibaca');
        $this->get(route('learning.calendar'))->assertOk()->assertSee('SUMMARY:Latihan Pecahan');
        Livewire::actingAs(User::factory()->create(['role' => 'participant']))->test(BatchNews::class)->assertDontSee('Siapkan buku latihan')->call('markRead', 1)->assertForbidden();
        $this->get(route('learning.calendar'))->assertDontSee($session->title);
    }

    public function test_admin_can_follow_management_routes_and_other_roles_cannot(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $batch = Batch::factory()->create();
        foreach (['admin.dashboard', 'admin.course.index', 'admin.course.create', 'admin.batch.index', 'admin.batch.create', 'admin.order.index', 'admin.report.index', 'admin.user.index'] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
        $this->get(route('admin.course.show', $batch->course))->assertSee(route('admin.course.edit', $batch->course));
        $this->get(route('admin.batch.edit', $batch))->assertOk()->assertSee($batch->name);
        $this->actingAs(User::factory()->create(['role' => 'participant']))->get(route('admin.order.index'))->assertForbidden();
    }

    public function test_public_interest_teacher_grade_and_opt_in_testimonial_persist(): void
    {
        config(['app.whatsapp_number' => '6281234567890']);

        Livewire::test(Landing::class)->set('name', 'Peminat Program')->set('email', 'peminat@example.test')
            ->set('phone', '081234567891')->set('format', 'Offline')->call('joinList')->assertHasNoErrors();
        $this->assertDatabaseHas('program_interests', ['format' => 'Offline', 'email' => 'peminat@example.test']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'participant']);
        $batch = Batch::factory()->completed()->create(['teacher_id' => $teacher->id]);
        $batch->students()->attach($student);
        Livewire::actingAs($teacher)->test(Show::class, ['batch' => $batch])
            ->set('scores.'.$student->id, 108)->call('saveScore', $student->id)->assertHasErrors()
            ->set('scores.'.$student->id, 93)->call('saveScore', $student->id)->assertHasNoErrors();
        $this->actingAs($student)->get(route('learning.transcript'))->assertOk()->assertSee('nilai akhir: 93');
        $class = Livewire::test(Index::class, ['batch' => $batch])
            ->set('testimonial', 'Saya bisa berhitung lebih cepat.')->call('saveTestimonial');
        $this->get(route('landing'))->assertDontSee('Saya bisa berhitung lebih cepat.');
        $class->set('publish', true)->call('saveTestimonial')->assertHasNoErrors();
        $this->get(route('landing'))->assertSee('Saya bisa berhitung lebih cepat.');
        $class->set('publish', false)->call('saveTestimonial');
        $this->get(route('landing'))->assertDontSee('Saya bisa berhitung lebih cepat.');
    }

    public function test_email_challenge_is_required_before_two_factor_login_completes(): void
    {
        $student = User::factory()->create(['role' => 'participant', 'password' => 'current-password', 'phone_number' => '081234560000']);
        Livewire::actingAs($student)->test(Profile::class)->set('current_password', 'current-password')->call('toggleTwoFactor')->assertHasNoErrors();
        $this->assertTrue((bool) $student->fresh()->two_factor_enabled);
        auth()->logout();
        $code = null;
        Event::listen(MessageSent::class, function ($event) use (&$code) {
            preg_match('/Kode masuk Kitajago: (\d{6})/', $event->message->getTextBody(), $matches);
            $code = $matches[1] ?? null;
        });
        $login = Livewire::test(Login::class)->set('email', $student->phone_number)->set('password', 'current-password')->call('login')->assertSee('Kode verifikasi');
        $this->assertGuest();
        $this->assertNotNull($code);
        $login->set('code', '000000')->call('verifyCode')->assertHasErrors('code')->set('code', $code)->call('verifyCode')->assertRedirect(route('participant.dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_suspended_accounts_lose_access_and_an_admin_cannot_suspend_their_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'participant']);
        Livewire::actingAs($admin)->test(ManageUsers::class)->call('selectUser', $student->id)->call('toggleAccess');
        $this->actingAs($student->fresh())->get(route('participant.dashboard'))->assertForbidden();
        Livewire::actingAs($admin)->test(ManageUsers::class)->call('selectUser', $admin->id)->call('toggleAccess')->assertForbidden();
    }

    public function test_google_login_checks_state_and_only_links_existing_accounts_from_an_authenticated_session(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);
        $this->get(route('login'))->assertDontSee('Lanjutkan dengan Akun Google');
        $this->get(route('google.start'))->assertNotFound();
        config(['services.google.client_id' => 'client', 'services.google.client_secret' => 'secret']);
        $teacher = User::factory()->create(['role' => 'teacher', 'email' => 'guru@example.test']);
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'provider-token']),
            'openidconnect.googleapis.com/*' => Http::response(['email' => $teacher->email, 'sub' => 'google-user', 'email_verified' => true]),
        ]);
        $this->get(route('google.start'))->assertRedirectContains('accounts.google.com');
        $this->get(route('google.callback', ['code' => 'code', 'state' => 'invalid']))->assertForbidden();
        Http::assertNothingSent();

        $this->get(route('google.start'));
        $this->get(route('google.callback', ['code' => 'code', 'state' => session('google_login.state')]))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNull($teacher->fresh()->google_id);

        $this->actingAs($teacher)->get(route('google.start'));
        $this->get(route('google.callback', ['code' => 'code', 'state' => session('google_login.state')]))->assertRedirect(route('teacher.dashboard'));
        $this->assertSame('google-user', $teacher->fresh()->google_id);
        auth()->logout();
        $this->get(route('google.start'));
        $this->get(route('google.callback', ['code' => 'code', 'state' => session('google_login.state')]))->assertRedirect(route('teacher.dashboard'));
        $this->assertAuthenticatedAs($teacher);
    }
}
