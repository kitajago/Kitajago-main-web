<?php

namespace App\Livewire\Public;

use App\Models\Course;
use App\Models\LearningProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Landing extends Component
{
    public const Programs = [
        'private' => [
            'name' => 'KitaJago Private',
            'colors' => ['#301068', '#6d28d9', '#f3e8ff'],
            'description' => 'Belajar satu lawan satu bersama mentor. Fokus pada materi yang kamu butuhkan dan pilih sesi online atau tatap muka.',
            'services' => ['online-exclusive', 'offline-exclusive'],
        ],
        'team' => [
            'name' => 'KitaJago Team',
            'colors' => ['#064e3b', '#047857', '#d1fae5'],
            'description' => 'Belajar dalam kelas semi-privat berisi 5–7 siswa. Diskusikan materi dan latihan soal bersama teman dengan bimbingan mentor, secara online atau tatap muka.',
            'services' => ['online-basic', 'offline-basic'],
        ],
        'visit' => [
            'name' => 'KitaJago Visit',
            'colors' => ['#7c2d12', '#c2410c', '#ffedd5'],
            'description' => 'Mentor datang mengajar ke lokasimu. Tanyakan pilihan jadwal dan penawaran berdasarkan lokasi kepada Admin KitaJago.',
            'services' => ['visit'],
        ],
        'flex' => [
            'name' => 'KitaJago Flex',
            'colors' => ['#172554', '#1d4ed8', '#dbeafe'],
            'description' => 'Belajar mandiri sesuai ritmemu. Pilih modul, artikel, dan bank soal lewat Text Based Learning (TBL) atau playlist video lewat Video Based Learning (VBL).',
            'services' => [],
        ],
    ];

    #[Locked]
    public ?string $program = null;

    public string $format = 'online-basic';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $message = '';

    public function mount(?string $program = null): void
    {
        $this->program = $program;
        $this->format = self::Programs[$program]['services'][0] ?? $this->format;
    }

    public function joinList(): void
    {
        $formats = self::Programs[$this->program]['services'] ?? [...array_keys(Course::PrivateServices), 'Offline'];

        $contact = $this->validate([
            'format' => ['required', Rule::in($formats)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?\d[\d ().-]*$/'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Masukkan nomor WhatsApp yang valid.',
        ], [
            'message' => 'pesan',
            'phone' => 'nomor WhatsApp',
        ]);

        $adminNumber = ltrim((string) config('app.whatsapp_number'), '+');
        if (! ctype_digit($adminNumber)) {
            $this->addError('contact', 'Nomor WhatsApp admin belum tersedia.');

            return;
        }

        $key = 'program-interest:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('contact', 'Tunggu sebentar sebelum mengirim kembali.');

            return;
        }

        $programLabel = Course::PrivateServices[$contact['format']]['label'] ?? $contact['format'];
        $name = trim($contact['name']);
        $email = strtolower(trim($contact['email'] ?? ''));
        $phone = trim($contact['phone']);
        $message = trim($contact['message'] ?? '');

        RateLimiter::hit($key);
        DB::table('program_interests')->insertOrIgnore([
            'format' => $contact['format'],
            'name' => $name,
            'email' => $email === '' ? null : $email,
            'phone' => $phone,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $chat = "Halo Admin KitaJago, saya ingin bertanya tentang program berikut.\n\nProgram: {$programLabel}\nNama: {$name}\nWhatsApp: {$phone}";
        if ($email !== '') {
            $chat .= "\nEmail: {$email}";
        }
        if ($message !== '') {
            $chat .= "\n\nPesan:\n{$message}";
        }

        $this->redirect('https://wa.me/'.$adminNumber.'?text='.rawurlencode($chat));
    }

    public function render(): View
    {
        $program = self::Programs[$this->program] ?? null;
        $isFlex = $this->program === 'flex';
        $services = $program === null ? Course::PrivateServices : array_intersect_key(Course::PrivateServices, array_flip($program['services']));

        return view('livewire.public.landing', [
            'programDetails' => $program,
            'isFlex' => $isFlex,
            'services' => $services,
            'courses' => ! $isFlex
                ? Course::whereIn('service_type', array_keys($services))->where('status', 'active')
                    ->orderBy('name')->get(['id', 'service_type', 'name', 'description'])
                : collect(),
            'products' => $program === null || $isFlex ? LearningProduct::whereNotNull('published_at')->latest('published_at')
                ->get(['id', 'title', 'description', 'kind', 'price']) : collect(),
            'testimonials' => DB::table('batch_students')->join('users', 'users.id', '=', 'batch_students.user_id')
                ->whereNotNull('testimonial_published_at')->orderByDesc('testimonial_published_at')->limit(6)->get(['users.name', 'testimonial']),
        ])->layout('layouts.public', [
            'title' => $program['name'] ?? null,
            'description' => $program['description'] ?? null,
        ]);
    }
}
