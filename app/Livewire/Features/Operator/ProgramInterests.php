<?php

namespace App\Livewire\Features\Operator;

use App\Models\Course;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class ProgramInterests extends Component
{
    use WithPagination;

    public function markContacted(int $id): void
    {
        abort_unless(auth()->user()->hasRole('admin', 'operator'), 403);
        DB::table('program_interests')->where('id', $id)->whereNull('contacted_at')
            ->update(['contacted_at' => now(), 'updated_at' => now()]);
    }

    public function render(): View
    {
        abort_unless(auth()->user()->hasRole('admin', 'operator'), 403);

        return view('livewire.features.operator.program-interests', [
            'leads' => DB::table('program_interests')->orderByRaw('CASE WHEN contacted_at IS NULL THEN 0 ELSE 1 END')->latest()->paginate(20),
            'services' => Course::PrivateServices,
        ])->layout('layouts.'.auth()->user()->activeRole(), ['headerTitle' => 'Permintaan Program']);
    }
}
