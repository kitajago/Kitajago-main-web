<?php

namespace App\Livewire\Public;

use Livewire\Component;

class Landing extends Component
{
    public function render()
    {
        return view('livewire.public.landing')->layout('layouts.public');
    }
}
