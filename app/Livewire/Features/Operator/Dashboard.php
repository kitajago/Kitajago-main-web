<?php

namespace App\Livewire\Features\Operator;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.features.operator.dashboard')->layout('layouts.operator', [
            'title' => 'Dashboard Operator | Kitajago',
            'headerTitle' => 'Dashboard Operator',
        ]);
    }
}
