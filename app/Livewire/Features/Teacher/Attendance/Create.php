<?php

namespace App\Livewire\Features\Teacher\Attendance;

use Livewire\Component;

class Create extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.attendance.create')->layout('layouts.teacher', [
            'title' => 'Isi Absensi Sesi 4 | Kitajago',
            'headerTitle' => 'Isi Absensi Sesi 4',
        ]);
    }
}
