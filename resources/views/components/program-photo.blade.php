@props(['product'])
@php([$small, $large, $alt] = \App\Support\ProgramPhoto::forCard($product))
<span class="relative block aspect-[3/2] overflow-hidden rounded-t-[inherit]">
    <img class="size-full object-cover" src="{{ $large }}"
         srcset="{{ $small }} 600w, {{ $large }} 1200w"
         sizes="(min-width: 1280px) 400px, (min-width: 1024px) 31vw, calc(100vw - 40px)"
         width="1200" height="800" loading="lazy" decoding="async" alt="{{ $alt }}">
    <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-linear-to-t from-emerald-950/15 via-transparent to-transparent"></span>
</span>
