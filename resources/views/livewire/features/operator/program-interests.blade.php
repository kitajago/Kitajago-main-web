<div wire:poll.10s class="mx-auto max-w-6xl space-y-5">
    <h1 class="font-headline-md text-3xl font-bold text-jk-navy">Permintaan Program</h1>
    <div class="overflow-auto rounded-2xl border border-jk-line bg-white">
        <table class="w-full min-w-[620px] text-left">
            <thead class="bg-jk-bg text-jk-navy"><tr><th class="p-4">Nama</th><th class="p-4">Layanan</th><th class="p-4">Kontak</th><th class="p-4">Tindak lanjut</th></tr></thead>
            <tbody>
                @forelse ($leads as $lead)
                    <tr wire:key="program-lead-{{ $lead->id }}" class="border-t border-jk-line">
                        <th scope="row" class="p-4 font-semibold">{{ $lead->name }}</th>
                        <td class="p-4">{{ $services[$lead->format]['label'] ?? $lead->format }}</td>
                        <td class="p-4"><a class="text-jk-blue hover:underline" href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>@if ($lead->phone)<p>{{ $lead->phone }}</p>@endif</td>
                        <td class="p-4">@if ($lead->contacted_at) Sudah dihubungi @else <button type="button" wire:click="markContacted({{ $lead->id }})" wire:loading.attr="disabled" class="rounded-xl bg-jk-blue px-3 py-2 font-semibold text-white">Tandai dihubungi</button> @endif</td>
                    </tr>
                @empty <tr><td colspan="4" class="p-4">Belum ada permintaan program.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
    {{ $leads->links() }}
</div>
