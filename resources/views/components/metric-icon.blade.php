@props(['name'])
<svg viewBox="0 0 24 24" class="size-6 sm:size-7" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('clock')
            <circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>
            @break
        @case('layers')
            <path d="m2 7 10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5"/>
            @break
        @case('spark')
            <path d="m12 2 3 6.5 7 1-5 5 1 7-6-3.5L6 21.5l1-7-5-5 7-1Z" fill="#059669"/>
            @break
        @default
            <path d="M4 21v-6m6 6V11m6 10v-8m5 8V8M3 10l6-6 5 3 7-5m-5 0h5v5"/>
    @endswitch
</svg>
