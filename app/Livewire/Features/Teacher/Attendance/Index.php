<?php

namespace App\Livewire\Features\Teacher\Attendance;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.attendance.index')->layout('layouts.teacher', [
            'title' => 'Absensi Kelas | Kitajago',
            'headerTitle' => 'Absensi Kelas',
        ]);
    }
}
