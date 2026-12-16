@extends('layouts.app')
@section('content')
<section class="relative overflow-hidden px-5 pt-section pb-6">
 <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div><div class="pointer-events-none absolute end-[8%] top-8 -z-10 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="de-container flex flex-col lg:block">
        <div class="mx-auto max-w-3xl text-center de-reveal max-lg:contents">
            <span class="order-1 self-center inline-flex rounded-full border border-emerald-800/10 bg-[#EEF5F1]/80 px-4 py-2 text-label font-bold tracking-wide text-emerald-800 backdrop-blur lg:order-none">{{ __('site.hero_badge') }}</span>
            <div class="order-3 mx-auto w-full max-w-3xl lg:contents lg:order-none">
                <h1 class="lg:mt-6 font-display font-semibold dark:text-white text-[#062f2b]">{{ __('site.hero_title') }} <span class="text-emerald-700">{{ __('site.hero_highlight') }}</span></h1>
                <p class="de-copy mx-auto max-w-2xl">{{ __('site.hero_text') }}</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('contact') }}" class="de-primary">{{ __('site.request_demo') }}</a>
                    <a href="#solutions" class="de-ghost">{{ __('site.explore_solutions') }}</a>
                </div>
            </div>
        </div>
        <div class="de-reveal relative order-2 mx-auto w-full max-w-6xl max-lg:my-5 lg:order-none lg:mt-14">
            <div class="absolute -inset-7 -z-10 rounded-full bg-emerald-300/25 blur-3xl"></div>
            <picture>
                <source srcset="{{ asset('images/de-laptop-hero.webp') }}?v=363e0bf3" type="image/webp">
                <img src="{{ asset('images/de-laptop-hero.webp') }}?v=363e0bf3" width="1536" height="1152" alt="{{ __('site.business_intelligence') }}" loading="eager" fetchpriority="high" class="aspect-[4/3] lg:aspect-[16/10] w-full rounded-[22px] border border-emerald-950/10 object-cover shadow-[0_24px_60px_rgba(6,52,38,.16)]">
            </picture>
            <div class="absolute max-w-[calc(100%-2rem)] start-4 top-4 rounded-xl border border-white/30 bg-[#063f37]/75 px-3 py-2 text-white shadow-lg backdrop-blur-xl max-lg:flex max-lg:items-center max-lg:gap-1.5 max-lg:px-2 max-lg:py-0.5">
                <span class="block text-label text-emerald-100">{{ __('site.live') }}</span>
                <strong class="font-display text-label">{{ __('site.business_intelligence') }}</strong>
            </div>
        </div>
    </div>
</section>
@include('partials.solutions')
<section class="border-y border-[#E6ECE9] bg-white px-5 dark:border-white/10 dark:bg-white/[.03]"><div class="de-container de-section"><div class="max-w-2xl de-reveal"><span class="de-eyebrow">{{ __('site.how_we_work') }}</span><h2 class="de-title">{{ __('site.process_title') }}</h2><p class="de-copy">{{ __('site.process_text') }}</p></div><div class="relative mt-12 grid gap-8 md:grid-cols-3 md:gap-6"><div class="absolute start-[16.7%] end-[16.7%] top-8 hidden h-px bg-[#D8E2DD] md:block"></div>@foreach(__('site.process_steps') as $number => $step)<article class="de-reveal relative"><span class="relative flex h-16 w-16 items-center justify-center rounded-full border border-emerald-800/10 bg-[#EEF5F1] font-display text-emerald-800">0{{ $number + 1 }}</span><h3 class="mt-6 font-display font-semibold">{{ $step['title'] }}</h3><p class="mt-2 text-small max-w-sm text-[#4A5A54] dark:text-emerald-50/75">{{ $step['text'] }}</p></article>@endforeach</div></div></section>
<section class="de-section px-5"><div class="de-container"><div class="flex flex-wrap items-end justify-between gap-5 de-reveal"><div><span class="de-eyebrow">{{ __('site.de_products') }}</span><h2 class="de-title">{{ __('site.products_title') }}</h2></div><a href="{{ route('products.index') }}" class="inline-flex min-h-11 items-center text-small font-semibold text-emerald-700">{{ __('site.view_all_products') }} <x-de-icon name="arrow" class="inline-block ms-1" /></a></div><div class="mt-10 grid gap-5 lg:grid-cols-3">@foreach($products as $product)<a href="{{ route('products.show', $product) }}" class="de-card de-reveal group overflow-hidden"><x-program-photo :product="$product" /><div class="p-6 sm:p-7"><span class="rounded-lg bg-[#EEF5F1] px-2.5 py-1 text-label font-semibold text-emerald-800">{{ __('site.'.$product->status) }}</span><h3 class="mt-5 font-display font-semibold">{{ $product->localized('name') }}</h3><p class="mt-3 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ $product->localized('summary') }}</p><span class="mt-7 inline-block text-small font-semibold text-emerald-700">{{ __('site.explore_product') }} <x-de-icon name="arrow" class="inline-block ms-1" /></span></div></a>@endforeach</div></div></section>
<section data-deep class="bg-[#063f37] px-5 de-section text-white"><div class="de-container grid gap-10 lg:grid-cols-[.8fr_1.2fr]"><div class="de-reveal"><span class="de-eyebrow text-emerald-200">{{ __('site.why_de') }}</span><h2 class="mt-3 font-display font-semibold">{{ __('site.why_title') }}</h2><p class="mt-5 max-w-lg text-emerald-50/75">{{ __('site.why_text') }}</p></div><div class="grid gap-3 sm:grid-cols-2">@foreach(__('site.why_items') as $item)<div class="de-reveal flex items-center gap-3 rounded-xl border border-white/10 bg-white/[.04] p-4"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-300/15 text-small text-emerald-200">✓</span><span class="text-small font-medium">{{ $item }}</span></div>@endforeach</div></div></section>
@endsection
