<?php

namespace App\Livewire\Features\Teacher\Attendance;

use Livewire\Component;

class History extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.attendance.history')->layout('layouts.teacher', [
            'title' => 'Riwayat Absensi | Kitajago',
            'headerTitle' => 'Riwayat Absensi',
        ]);
    }
}
