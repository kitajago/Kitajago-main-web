<?php

namespace App\Livewire\Features\Operator\Session;

use Livewire\Component;

class Form extends Component
{
    public function render()
    {
        return view('livewire.features.operator.session.form')->layout('layouts.operator', [
            'title' => 'Tambah / Edit Sesi | Kitajago',
            'headerTitle' => 'Tambah / Edit Sesi Webinar',
        ]);
    }
}
