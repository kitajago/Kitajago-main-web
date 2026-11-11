<?php

namespace App\Livewire\Features\Admin;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.features.admin.dashboard')->layout('layouts.admin');
    }
}
