<?php

namespace App\Livewire\Features\Operator\Session;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.operator.session.index')->layout('layouts.operator', [
            'title' => 'Sesi & Jadwal | Kitajago',
            'headerTitle' => 'Sesi & Jadwal Webinar',
        ]);
    }
}
