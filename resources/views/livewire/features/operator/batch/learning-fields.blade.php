<div class="grid items-end gap-4 md:grid-cols-2">
    <label class="block font-semibold">Urutan batch
        <input type="number" min="1" max="1000000" placeholder="Otomatis jika dikosongkan" wire:model="batchNumber" class="mt-1 block w-full rounded-xl border border-jk-line p-2">
        @error('batchNumber') <span class="text-error">{{ $message }}</span> @enderror
    </label>
    <label class="flex items-center gap-2 rounded-xl bg-jk-bg p-3"><input type="checkbox" wire:model="requiresAttendance"> Presensi diwajibkan pada batch ini</label>
</div>
<label class="block font-semibold">Tautan Course Plan
    <input type="url" wire:model="coursePlanUrl" placeholder="https://www.youtube.com/watch?v=..." class="mt-1 block w-full rounded-xl border border-jk-line p-2">
    @error('coursePlanUrl') <span class="text-error">{{ $message }}</span> @enderror
</label>
