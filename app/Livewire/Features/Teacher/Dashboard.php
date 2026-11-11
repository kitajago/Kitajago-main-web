<?php

namespace App\Livewire\Features\Teacher;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.dashboard')->layout('layouts.teacher', [
            'title' => 'Dashboard Guru | Kitajago',
            'headerTitle' => 'Dashboard Guru',
        ]);
    }
}
