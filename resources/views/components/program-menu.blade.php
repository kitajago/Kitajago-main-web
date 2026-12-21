@props(['mobile' => false])

<details @class(['group', 'h-[78px] py-[15px]' => ! $mobile])
    x-data
    @unless ($mobile)
        x-on:pointerenter="if ($event.pointerType === 'mouse') $el.open = true"
        x-on:pointerleave="if ($event.pointerType === 'mouse') $el.open = false"
    @endunless
    x-on:click.outside="$el.open = false"
    x-on:keydown.escape="if ($el.open) { $event.stopPropagation(); $el.open = false; $refs.trigger.focus() }">
    <summary x-ref="trigger"
        @class([
            'flex cursor-pointer list-none items-center gap-2 rounded-xl px-3 py-2.5 font-semibold text-primary hover:bg-primary/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary group-open:bg-primary/5 [&::-webkit-details-marker]:hidden',
            'justify-between' => $mobile,
            'text-[15px]' => ! $mobile,
        ])>
        KitaJago Program
        <span aria-hidden="true" class="material-symbols-outlined text-xl transition-transform group-open:rotate-180">expand_more</span>
    </summary>

    <x-program-links :class="$mobile
        ? 'mt-2 grid-cols-2'
        : 'absolute left-1/2 top-full w-[calc(100%-2rem)] max-w-[64rem] -translate-x-1/2 grid-cols-4 rounded-b-3xl border border-primary/10 bg-white p-4 shadow-custom-lg'" />
</details>
