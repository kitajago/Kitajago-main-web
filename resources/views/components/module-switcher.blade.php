@props(['user'])

@php
    $roles = $user->availableRoles();
    $modules = [
        'participant' => ['Siswa', 'school', 'Kelas, materi, dan progres belajar.'],
        'teacher' => ['Guru', 'co_present', 'Kelas yang diajar, materi, dan absensi.'],
        'admin' => ['Admin', 'admin_panel_settings', 'Pengguna, hak akses, dan laporan.'],
        'operator' => ['Operator', 'settings_suggest', 'Kelas, batch, dan jadwal belajar.'],
    ];
@endphp

@if (count($roles) > 1)
    <div x-data @if (session('show_modules')) x-init="$nextTick(() => $refs.modules.showModal())" @endif>
        <button type="button" x-on:click="$refs.modules.showModal()" aria-haspopup="dialog"
            class="inline-flex items-center gap-1.5 rounded-xl border border-jk-line px-2.5 py-2 font-semibold text-jk-blue hover:bg-jk-blue-08 sm:px-3.5">
            <span class="material-symbols-outlined text-xl" aria-hidden="true">apps</span>
            Modul
        </button>

        <dialog x-ref="modules" aria-labelledby="switch-module-title"
            class="fixed inset-0 m-auto max-h-[calc(100%-2rem)] w-[calc(100%-2rem)] max-w-3xl overflow-y-auto rounded-2xl border border-jk-line bg-white p-0 text-on-surface shadow-2xl backdrop:bg-slate-950/55 backdrop:backdrop-blur-sm">
            <div class="flex items-center justify-between gap-4 border-b border-jk-line px-5 py-4 sm:px-7">
                <h2 id="switch-module-title" class="font-title-md text-xl font-bold text-jk-navy">Pilih modul</h2>
                <button type="button" x-on:click="$refs.modules.close()" aria-label="Tutup pemilih modul" autofocus
                    class="grid h-9 w-9 place-items-center rounded-full bg-surface-container-low text-jk-navy hover:bg-surface-container-high">
                    <span class="material-symbols-outlined text-xl" aria-hidden="true">close</span>
                </button>
            </div>
            <div class="grid gap-3 p-5 sm:grid-cols-2 sm:gap-4 sm:p-7">
                @foreach ($roles as $role)
                    @php
                        [$label, $icon, $description] = $modules[$role];
                        $isActive = $user->hasRole($role);
                    @endphp

                    <form method="POST" action="{{ route('modules.switch', $role) }}">
                        @csrf
                        <button type="submit" @if ($isActive) aria-current="true" @endif
                            @class([
                                'group flex h-full w-full items-start gap-3 rounded-xl border p-4 text-left transition-colors hover:border-jk-blue focus-visible:outline focus-visible:outline-2 focus-visible:outline-jk-blue',
                                'border-jk-green bg-jk-lime-20' => $isActive,
                                'border-jk-line bg-surface-container-lowest hover:bg-jk-blue-08' => ! $isActive,
                            ])>
                            <span class="material-symbols-outlined grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-jk-blue-08 text-jk-blue" aria-hidden="true">{{ $icon }}</span>
                            <span class="min-w-0">
                                <span class="block font-title-md font-bold text-jk-navy">{{ $label }}</span>
                                <span class="mt-1 block text-sm text-on-surface-variant">{{ $description }}</span>
                                <span class="mt-2 block text-sm font-semibold text-jk-blue">{{ $isActive ? 'Modul aktif' : 'Buka modul' }}</span>
                            </span>
                        </button>
                    </form>
                @endforeach
            </div>
        </dialog>
    </div>
@endif
