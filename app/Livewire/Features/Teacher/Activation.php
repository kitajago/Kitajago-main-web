<?php

namespace App\Livewire\Features\Teacher;

use Livewire\Component;

class Activation extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.activation')->layout('layouts.plain', [
            'title' => 'Aktivasi Akun Guru | Kitajago',
        ]);
    }
}
