<?php

namespace App\Livewire\Features\Admin\Report;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.admin.report.index')->layout('layouts.admin', [
            'title' => 'Laporan | Kitajago Admin',
        ]);
    }
}
