<?php

namespace App\Livewire\Features\Teacher;

use App\Models\CourseSession;
use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $batches = $user->batches()->with(['course', 'sessions'])->withCount('students')->orderBy('start_date')->get();
        $sessions = CourseSession::with('batch')->whereIn('batch_id', $batches->modelKeys())
            ->whereIn('status', ['scheduled', 'ongoing'])->whereDate('date', '>=', today())->orderBy('date')->orderBy('start_time')->limit(10)->get();
        $unfilled = CourseSession::with('batch')->whereIn('batch_id', $batches->where('requires_attendance', true)->modelKeys())
            ->where('status', 'completed')->where('attendance_status', 'unfilled')->latest('date')->limit(5)->get();

        return view('livewire.features.teacher.dashboard', [
            'sessions' => $sessions, 'batches' => $batches, 'unfilled' => $unfilled,
            'materials' => $user->courseMaterials()->with('batch')->latest('updated_at')->take(8)->get(),
        ])->layout('layouts.teacher', ['title' => 'Dashboard Guru | Kitajago', 'headerTitle' => 'Dashboard Guru']);
    }
}
