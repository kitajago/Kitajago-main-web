<?php

namespace App\Livewire\Features\Operator\Material;

use App\Models\CourseMaterial;
use Illuminate\View\View;
use Livewire\Component;

class Show extends Component
{
    public ?CourseMaterial $material = null;

    public string $notes = '';

    public function mount(?CourseMaterial $material = null): void
    {
        if (! $material?->exists) {
            $this->redirectRoute(auth()->user()->managementRoute('material.index'));

            return;
        }
        $this->material = $material;
        $this->notes = (string) $material->curator_notes;
    }

    public function review(string $status): void
    {
        abort_unless(auth()->user()->hasRole('admin', 'operator') && $this->material, 403);
        abort_unless(in_array($status, ['approved', 'revision'], true), 422);
        $this->validate(['notes' => [$status === 'revision' ? 'required' : 'nullable', 'string', 'max:2000']]);
        $this->material->update(['status' => $status, 'curator_notes' => trim($this->notes) ?: null]);
        session()->flash('message', 'Keputusan kurasi tersimpan.');
    }

    public function render(): View
    {
        return view('livewire.features.operator.material.show')->layout('layouts.'.auth()->user()->activeRole(), ['headerTitle' => 'Detail materi']);
    }
}
