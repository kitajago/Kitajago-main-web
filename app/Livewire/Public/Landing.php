<?php

namespace App\Livewire\Public;

use App\Models\Batch;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Component;

class Landing extends Component
{
    public string $format = 'Webinar';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public function joinList(): void
    {
        $this->validate(['format' => ['required', 'in:Webinar,Private,Offline'], 'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'], 'phone' => ['nullable', 'string', 'max:20']]);
        $key = 'program-interest:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Tunggu sebentar sebelum mengirim kembali.');

            return;
        }
        RateLimiter::hit($key);
        DB::table('program_interests')->insertOrIgnore([
            'format' => $this->format, 'name' => trim($this->name), 'email' => strtolower(trim($this->email)),
            'phone' => $this->phone ?: null, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->reset('name', 'email', 'phone');
        session()->flash('interest', 'Terima kasih. Minat programmu sudah tercatat.');
    }

    public function render(): View
    {
        return view('livewire.public.landing', [
            'batches' => Batch::openForEnrollment()->with(['course', 'teacher'])->withCount([
                'students', 'orders as reserved_count' => fn ($orders) => $orders->pending(),
            ])->orderBy('start_date')->get(),
            'testimonials' => DB::table('batch_students')->join('users', 'users.id', '=', 'batch_students.user_id')
                ->join('batches', 'batches.id', '=', 'batch_students.batch_id')->join('courses', 'courses.id', '=', 'batches.course_id')
                ->whereNotNull('testimonial_published_at')->orderByDesc('testimonial_published_at')->limit(6)->get(['users.name', 'courses.name as program', 'testimonial']),
            'participants' => User::where('role', 'participant')->count(),
        ])->layout('layouts.public');
    }
}
