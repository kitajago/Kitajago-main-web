<?php

namespace App\Livewire\Features\Admin\Course;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.admin.course.index')->layout('layouts.admin', [
            'title' => 'Kelola Course | Kitajago Admin',
        ]);
    }
}
