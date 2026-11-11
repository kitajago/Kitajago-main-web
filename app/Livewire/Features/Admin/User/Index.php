<?php

namespace App\Livewire\Features\Admin\User;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.admin.user.index')->layout('layouts.admin', [
            'title' => 'Kelola User | Kitajago Admin',
        ]);
    }
}
