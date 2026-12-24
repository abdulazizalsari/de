@props(['href', 'featured' => false])
<a href="{{ $href }}" {{ $attributes->class([
    'de-solution de-crystal-card de-reveal group relative flex min-w-0 items-center rounded-2xl border backdrop-blur-xl',
    'de-solution-featured' => $featured,
]) }}>
    {{ $slot }}
</a>
