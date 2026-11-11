<?php

namespace App\Livewire\Features\Operator\Attendance;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.operator.attendance.index')->layout('layouts.operator', [
            'title' => 'Kehadiran Siswa | Kitajago',
            'headerTitle' => 'Kehadiran Siswa',
        ]);
    }
}
