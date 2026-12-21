<?php

namespace Tests\Feature;

use App\Livewire\Features\Assessment\Manage;
use App\Livewire\Features\Assessment\QuestionBank;
use App\Livewire\Features\Assessment\Runner;
use App\Livewire\Features\Operator\Batch\Create;
use App\Livewire\Features\Operator\Batch\Edit as BatchEdit;
use App\Livewire\Features\Operator\Batch\Show as BatchShow;
use App\Livewire\Features\Operator\Class\Edit as ClassEdit;
use App\Livewire\Features\Operator\ProgramInterests;
use App\Livewire\Features\Operator\Session\Form as SessionForm;
use App\Livewire\Features\Operator\Session\Index as SessionIndex;
use App\Livewire\Features\Product\Manage as ProductManage;
use App\Livewire\Features\Product\Show;
use App\Livewire\Public\Landing;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\LearningProduct;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LmsV2Test extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_shows_only_active_classes_in_their_program(): void
    {
        $privateOnline = Course::factory()->active()->create(['service_type' => 'online-exclusive', 'name' => 'Privat Matematika']);
        $privateOffline = Course::factory()->active()->create(['service_type' => 'offline-exclusive', 'name' => 'Privat Bahasa']);
        $team = Course::factory()->active()->create(['service_type' => 'offline-basic', 'name' => 'Team Fisika']);
        $visit = Course::factory()->active()->create(['service_type' => 'visit', 'name' => 'Kunjungan Kimia', 'price' => 319999]);
        $draft = Course::factory()->draft()->create(['service_type' => 'online-exclusive', 'name' => 'Privat Persiapan']);
        $legacy = Course::factory()->active()->create(['service_type' => null, 'name' => 'Program Arsip Lama']);

        $this->get(route('program.show', 'private'))->assertOk()
            ->assertSee('Belajar satu lawan satu')->assertSee($privateOnline->name)->assertSee($privateOffline->name)
            ->assertDontSee($team->name)->assertDontSee($visit->name)->assertDontSee($draft->name)->assertDontSee($legacy->name);
        $this->get(route('program.show', 'team'))->assertOk()
            ->assertSee('5–7 siswa')->assertSee($team->name)->assertDontSee($privateOffline->name);
        $this->get(route('program.show', 'visit'))->assertOk()
            ->assertSee('Mentor datang mengajar ke lokasimu')->assertSee($visit->name)->assertDontSee($team->name)
            ->assertDontSee('319999')->assertDontSee('319.999');
    }

    public function test_guest_can_send_a_visit_enquiry_from_its_program_page(): void
    {
        config(['app.whatsapp_number' => '+6281234567890']);
        $chat = "Halo Admin KitaJago, saya ingin bertanya tentang program berikut.\n\nProgram: KitaJago Visit / Panggilan\nNama: Calon siswa\nWhatsApp: 081234567891\n\nPesan:\nBisa datang Sabtu & Minggu?\nLokasi: Bandung.";

        Livewire::test(Landing::class, ['program' => 'visit'])->assertSet('format', 'visit')->set('name', 'Calon siswa')
            ->set('phone', '081234567891')->set('message', "Bisa datang Sabtu & Minggu?\nLokasi: Bandung.")
            ->call('joinList')->assertHasNoErrors()->assertRedirect('https://wa.me/6281234567890?text='.rawurlencode($chat));

        $this->assertDatabaseHas('program_interests', ['format' => 'visit', 'email' => null, 'phone' => '081234567891']);

        $operator = User::factory()->create(['role' => 'operator']);
        Livewire::actingAs($operator)->test(ProgramInterests::class)->assertSee('081234567891')->assertSee('Visit / Panggilan');
    }

    public function test_guest_must_provide_a_name_and_whatsapp_number(): void
    {
        Livewire::test(Landing::class)->call('joinList')
            ->assertHasErrors(['name' => 'required', 'phone' => 'required'])
            ->assertNoRedirect();

        $this->assertDatabaseCount('program_interests', 0);
    }

    public function test_landing_links_each_program_logo_to_its_public_page(): void
    {
        $landing = $this->get(route('landing'))->assertOk()->assertDontSee('Lihat layanan');
        foreach (['private' => 'Private', 'team' => 'Team', 'visit' => 'Visit', 'flex' => 'Flex'] as $slug => $name) {
            $landing->assertSee('href="'.route('program.show', $slug).'"', false)
                ->assertSee('alt="KitaJago '.$name.'"', false);
        }

        $this->get('/program/offline-exclusive')->assertRedirect(route('program.show', 'private'));
        $this->get('/program/tbl')->assertRedirect(route('program.show', 'flex'));
        $this->get('/program/tidak-ada')->assertNotFound();
    }

    public function test_flex_catalog_shows_published_packages(): void
    {
        $text = LearningProduct::factory()->create(['title' => 'Paket literasi', 'published_at' => now()]);
        $video = LearningProduct::factory()->create(['title' => 'Video geometri', 'kind' => 'vbl', 'published_at' => now()]);
        $draft = LearningProduct::factory()->create(['title' => 'Modul draf']);

        $this->get(route('program.show', 'flex'))->assertOk()
            ->assertSee('Text Based Learning')->assertSee('Video Based Learning')
            ->assertSee($text->title)->assertSee($video->title)->assertDontSee($draft->title)
            ->assertSee(route('lms.product.show', $text));
    }

    public function test_private_capacity_is_enforced_in_batch_setup_and_manual_enrollment(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $exclusive = Course::factory()->create(['service_type' => 'offline-exclusive', 'quota' => 1]);
        $team = Course::factory()->create(['service_type' => 'online-basic', 'quota' => 7]);

        Livewire::actingAs($operator)->test(Create::class)->set('courseId', $team->id)
            ->set('name', 'Team pagi')->set('quota', 4)->call('save')->assertHasErrors('quota')
            ->set('quota', 8)->call('save')->assertHasErrors('quota')
            ->set('quota', 5)->call('save')->assertHasNoErrors();
        Livewire::actingAs($operator)->test(Create::class)->set('courseId', $exclusive->id)
            ->set('name', 'Privat sore')->set('quota', 2)->call('save')->assertHasErrors('quota')
            ->set('quota', 1)->call('save')->assertHasNoErrors();

        $batch = Batch::where('name', 'Privat sore')->firstOrFail();
        $first = User::factory()->create(['role' => 'participant']);
        $second = User::factory()->create(['role' => 'participant']);
        Livewire::actingAs($operator)->test(BatchShow::class, ['batch' => $batch])->set('studentId', $first->id)
            ->call('enroll')->assertHasNoErrors()->set('studentId', $second->id)->call('enroll')->assertHasErrors('studentId');

        $this->assertSame(1, $batch->batch_number);
        $this->assertSame([$first->id], $batch->students()->pluck('users.id')->all());
    }

    public function test_existing_team_course_and_batch_can_be_edited_without_reducing_their_old_quota(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $course = Course::factory()->create(['service_type' => 'offline-basic', 'quota' => 9]);
        $batch = Batch::factory()->for($course)->create(['quota' => 9]);

        Livewire::actingAs($operator)->test(ClassEdit::class, ['course' => $course])
            ->set('name', 'Team lama')->call('update')->assertHasNoErrors();
        Livewire::test(BatchEdit::class, ['batch' => $batch])
            ->set('name', 'Batch Team lama')->call('update')->assertHasNoErrors();

        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Team lama', 'quota' => 9]);
        $this->assertDatabaseHas('batches', ['id' => $batch->id, 'name' => 'Batch Team lama', 'quota' => 9]);
    }

    public function test_session_schedule_supports_flexible_sequence_and_preserves_completed_session_history(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $student = User::factory()->create(['role' => 'participant']);
        $batch = Batch::factory()->create(['requires_attendance' => false]);
        $batch->students()->attach($student);

        Livewire::actingAs($operator)->test(SessionForm::class)
            ->set('batchId', $batch->id)->set('title', 'Pengayaan tatap muka')->set('sessionNumber', 120)
            ->set('location', 'Ruang kelas lantai 2')->set('status', 'completed')->call('save')->assertHasNoErrors();

        $session = CourseSession::where('batch_id', $batch->id)->sole();
        $this->assertSame(120, $session->session_number);
        $this->actingAs($student)->get(route('participant.class-detail.index', $batch))
            ->assertSee('Ruang kelas lantai 2')->assertDontSee('Presensi belum tercatat');

        Livewire::actingAs($operator)->test(SessionIndex::class)->call('confirmDelete', $session->id)->call('deleteSession')
            ->assertSee('Riwayat sesi tetap tersedia');
        $this->assertDatabaseHas('course_sessions', ['id' => $session->id, 'status' => 'cancelled']);
    }

    public function test_teacher_questions_and_packages_require_verification_before_student_access(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $otherTeacher = User::factory()->create(['role' => 'teacher']);
        $operator = User::factory()->create(['role' => 'operator']);
        $student = User::factory()->create(['role' => 'participant']);
        $batch = Batch::factory()->create(['teacher_id' => $teacher->id]);
        $batch->students()->attach($student);

        Livewire::actingAs($teacher)->test(QuestionBank::class)->set('prompt', 'Berapa dua tambah dua?')
            ->set('options', ['2', '4', '', ''])->set('correct', ['0', '1'])->set('explanation', 'Dua ditambah dua sama dengan empat.')
            ->call('save')->assertHasErrors('correct')->set('correct', ['1'])->call('save')->assertHasNoErrors();

        $question = Question::firstOrFail();
        Livewire::actingAs($otherTeacher)->test(QuestionBank::class)->assertDontSee($question->prompt);
        Livewire::actingAs($teacher)->test(Manage::class)->set('title', 'Latihan aritmetika')->set('batchIds', [$batch->id])
            ->set('questionIds', [$question->id])->call('save')->assertHasErrors('questionIds');
        Livewire::actingAs($operator)->test(QuestionBank::class)->call('review', $question->id, true)->assertHasNoErrors();
        Livewire::actingAs($otherTeacher)->test(QuestionBank::class)->assertSee($question->prompt);

        Livewire::actingAs($teacher)->test(Manage::class)->set('title', 'Latihan aritmetika')->set('batchIds', [$batch->id])
            ->set('questionIds', [$question->id])->call('save')->assertHasNoErrors();
        $practice = Assessment::firstOrFail();

        $this->actingAs($student)->get(route('lms.runner', [$batch, $practice]))->assertForbidden();
        Livewire::actingAs($operator)->test(Manage::class)->call('review', $practice->id, true)->assertHasNoErrors();
        $this->actingAs($student)->get(route('lms.discussion', [$batch, $practice]))->assertOk()->assertSee($question->explanation);
        Livewire::actingAs($student)->test(Runner::class, ['batch' => $batch, 'assessment' => $practice->fresh()])
            ->call('start')->set("selections.{$question->id}", '1')->call('submit')->assertSee('1/1 benar')
            ->call('start')->set("selections.{$question->id}", '0')->call('submit')->assertSee('0/1 benar');
        $this->assertDatabaseCount('assessment_attempts', 2);
    }

    public function test_exam_uses_selected_participants_and_protects_live_answers_and_results(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $otherTeacher = User::factory()->create(['role' => 'teacher']);
        $included = User::factory()->create(['role' => 'participant']);
        $excluded = User::factory()->create(['role' => 'participant']);
        $batch = Batch::factory()->create(['teacher_id' => $teacher->id]);
        $batch->students()->attach([$included->id, $excluded->id]);
        $question = Question::factory()->approved()->create(['type' => 'pgk', 'answer_key' => [0, 2]]);

        $this->actingAs($admin)->get(route('lms.exams'))->assertOk()->assertSee('Durasi pengerjaan');
        Livewire::actingAs($admin)->test(Manage::class, ['kind' => 'exam'])->set('title', 'Tryout Desember')
            ->set('deadline', now('Asia/Jakarta')->addHour()->format('Y-m-d\TH:i'))->set('duration', 20)
            ->set('examBatch', $batch->id)->set('participantMode', 'manual')->set('studentIds', [$included->id])
            ->set('questionIds', [$question->id])->call('save')->assertHasNoErrors();

        $exam = Assessment::where('kind', 'exam')->firstOrFail();
        $this->actingAs($excluded)->get(route('lms.student', $batch))->assertOk()->assertDontSee('Tryout Desember');
        $this->get(route('lms.runner', [$batch, $exam]))->assertForbidden();
        $this->actingAs($otherTeacher)->get(route('lms.monitor', $exam))->assertForbidden();
        $this->actingAs($included)->get(route('lms.discussion', [$batch, $exam]))->assertForbidden();

        Livewire::actingAs($included)->test(Runner::class, ['batch' => $batch, 'assessment' => $exam])
            ->call('start')->call('start')->assertSee($question->prompt)->assertDontSee($question->explanation)->assertDontSee('answer_key')
            ->set("selections.{$question->id}", ['4'])->assertHasErrors('answer.0')
            ->set("selections.{$question->id}", ['2', '0'])->assertHasNoErrors();
        $this->actingAs($teacher)->get(route('lms.monitor', $exam))->assertOk()->assertSee('1/1')->assertSee('Mengerjakan');

        Livewire::actingAs($included)->test(Runner::class, ['batch' => $batch, 'assessment' => $exam])
            ->assertSet("selections.{$question->id}", ['0', '2'])->call('submit')->call('submit')->call('start')
            ->assertSee('1/1 benar')->assertSee($question->explanation);
        $this->assertDatabaseCount('assessment_attempts', 1);
        $this->actingAs($excluded)->get(route('lms.runner', [$batch, $exam]))->assertForbidden();
    }

    #[DataProvider('complexAnswers')]
    public function test_complex_answers_require_the_exact_set(array $choice, int $expected): void
    {
        $student = User::factory()->create(['role' => 'participant']);
        $batch = Batch::factory()->create();
        $batch->students()->attach($student);
        $exam = Assessment::factory()->exam()->released()->create();
        $exam->batches()->attach($batch);
        $exam->participants()->attach($student);
        $question = Question::factory()->approved()->create(['type' => 'pgk', 'answer_key' => [0, 2]]);
        $exam->questions()->attach($question, ['position' => 1]);

        $attempt = $exam->startAttempt($student, $batch);
        $attempt->saveSelection($student, $question->id, $choice);
        $attempt->finish($student);
        $this->assertSame($expected, $attempt->fresh()->correct_count);
    }

    public static function complexAnswers(): array
    {
        return [
            'partial' => [[0], 0],
            'extra' => [[0, 1, 2], 0],
            'blank' => [[], 0],
            'correct in another order' => [[2, 0], 1],
        ];
    }

    public function test_deadline_caps_personal_timer_and_expiry_finalizes_only_saved_answers(): void
    {
        $this->freezeTime();
        $student = User::factory()->create(['role' => 'participant']);
        $batch = Batch::factory()->create();
        $batch->students()->attach($student);
        $exam = Assessment::factory()->exam()->released()->create(['deadline' => now()->addMinutes(2), 'duration_minutes' => 30]);
        $exam->batches()->attach($batch);
        $exam->participants()->attach($student);
        $question = Question::factory()->approved()->create();
        $exam->questions()->attach($question, ['position' => 1]);

        $attempt = $exam->startAttempt($student, $batch);
        $this->assertTrue($exam->deadline->equalTo($attempt->expires_at));
        $attempt->saveSelection($student, $question->id, 0);
        $this->travel(3)->minutes();
        $attempt->saveSelection($student, $question->id, 1);
        $this->artisan('kitajago:finalize-tryouts')->assertSuccessful();

        $attempt->refresh();
        $this->assertTrue($attempt->timed_out);
        $this->assertSame(0, $attempt->correct_count);
        $this->assertSame(1, AssessmentAttempt::count());
    }

    public function test_product_content_is_available_only_after_staff_activation_and_until_revocation(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('learning-products/modul.pdf', 'private module');
        $operator = User::factory()->create(['role' => 'operator']);
        $student = User::factory()->create(['role' => 'participant']);
        $product = LearningProduct::factory()->create();
        $asset = $product->assets()->insertGetId([
            'learning_product_id' => $product->id, 'title' => 'Modul pertama', 'kind' => 'module', 'file_path' => 'learning-products/modul.pdf',
        ]);

        $this->get(route('lms.product.show', $product))->assertNotFound();
        Livewire::actingAs($operator)->test(ProductManage::class)->call('selectProduct', $product->id)->call('publish')->assertHasNoErrors();
        $product->refresh();

        $this->actingAs($student)->get(route('lms.product.show', $product))->assertOk()->assertSee('Modul pertama')->assertDontSee('Buka modul');
        $this->get(route('lms.product.media', [$product, $asset]))->assertForbidden();
        Livewire::actingAs($student)->test(Show::class, ['learningProduct' => $product])->call('requestAccess')->assertSee('Permintaan tercatat');
        $staff = Livewire::actingAs($operator)->test(ProductManage::class)->call('selectProduct', $product->id)
            ->set('studentId', $student->id)->set('accessDays', 14)->call('grant')->assertHasNoErrors();
        $this->actingAs($student)->get(route('lms.product.media', [$product, $asset]))->assertOk();
        $this->actingAs($operator);
        $staff->call('revoke', $student->id)->assertHasNoErrors();
        $this->actingAs($student)->get(route('lms.product.media', [$product, $asset]))->assertForbidden();
    }
}
