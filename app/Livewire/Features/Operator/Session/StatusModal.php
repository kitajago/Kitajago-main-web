<?php

namespace App\Livewire\Features\Operator\Session;

use Livewire\Component;

class StatusModal extends Component
{
    public function render()
    {
        return view('livewire.features.operator.session.status-modal')->layout('layouts.operator', [
            'title' => 'Update Status Sesi | Kitajago',
            'headerTitle' => 'Update Status Sesi',
        ]);
    }
}
