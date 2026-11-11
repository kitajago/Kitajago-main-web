<?php

namespace App\Livewire\Features\Admin\Batch;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.admin.batch.index')->layout('layouts.admin', [
            'title' => 'Kelola Batch | Kitajago Admin',
        ]);
    }
}
