@extends('layouts.app')
@section('content')
@php($heroImage = \App\Support\Media::generated('home-hero', 'images/de-laptop-hero.webp'))
<section class="relative overflow-hidden px-5 pt-section pb-6">
 <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div><div class="pointer-events-none absolute end-[8%] top-8 -z-10 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="de-container flex flex-col lg:block">
        <div class="mx-auto max-w-3xl text-center de-reveal max-lg:contents">
            <span class="order-1 self-center inline-flex rounded-full border border-emerald-800/10 bg-[#EEF5F1]/80 px-4 py-2 text-label font-bold tracking-wide text-emerald-800 backdrop-blur lg:order-none">{{ __('site.hero_badge') }}</span>
            <div class="order-3 mx-auto w-full max-w-3xl lg:contents lg:order-none">
                <h1 class="lg:mt-6 font-display font-semibold dark:text-white text-[#062f2b]">{{ __('site.hero_title') }} <span class="text-emerald-700">{{ __('site.hero_highlight') }}</span></h1>
                <p class="de-copy mx-auto max-w-2xl">{{ __('site.hero_text') }}</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('contact') }}" class="de-primary">{{ __('site.request_consultation') }}</a>
                    <a href="#solutions" class="de-ghost">{{ __('site.explore_solutions') }}</a>
                </div>
                <ul class="mt-6 flex flex-wrap justify-center gap-x-5 gap-y-2">
                    @foreach(__('site.hero_points') as $point)
                        <li class="inline-flex items-center gap-1.5 text-label font-medium text-[#365c50] dark:text-emerald-50/70">
                            <span class="flex size-4 shrink-0 items-center justify-center rounded-full bg-emerald-700/10 text-emerald-700 dark:bg-emerald-300/15 dark:text-emerald-300" aria-hidden="true"><x-de-icon name="check" class="size-3" /></span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="de-reveal relative order-2 mx-auto w-full max-w-6xl max-lg:my-5 lg:order-none lg:mt-14">
            <div class="absolute -inset-7 -z-10 rounded-full bg-emerald-300/25 blur-3xl"></div>
            <picture>
                <source srcset="{{ $heroImage }}" type="image/webp">
                <img src="{{ $heroImage }}" width="1536" height="1152" alt="{{ __('site.business_intelligence') }}" loading="eager" fetchpriority="high" class="aspect-[4/3] lg:aspect-[16/10] w-full rounded-[22px] border border-emerald-950/10 object-cover shadow-[0_24px_60px_rgba(6,52,38,.16)]">
            </picture>
            <div class="absolute max-w-[calc(100%-2rem)] start-4 top-4 rounded-xl border border-white/30 bg-[#063f37]/75 px-3 py-2 text-white shadow-lg backdrop-blur-xl max-lg:flex max-lg:items-center max-lg:gap-1.5 max-lg:px-2 max-lg:py-0.5">
                <span class="block text-label text-emerald-100">{{ __('site.live') }}</span>
                <strong class="font-display text-label">{{ __('site.business_intelligence') }}</strong>
            </div>
        </div>
    </div>
</section>
@include('partials.solutions')
@include('partials.home.comparison')
@include('partials.home.scenarios')
<section class="de-process relative overflow-hidden px-5">
    <div class="de-container">
        <div class="de-process-panel">
            <div class="relative grid gap-5 lg:grid-cols-[1.05fr_.95fr] lg:items-end lg:gap-12">
                <div class="de-reveal">
                    <span class="de-eyebrow text-emerald-200">{{ __('site.how_we_work') }}</span>
                    <h2 class="de-process-title mt-3 font-display font-semibold">{{ __('site.process_title') }}</h2>
                </div>
                <p class="de-reveal max-w-lg text-body leading-8 text-emerald-50/75 lg:justify-self-end">{{ __('site.process_text') }}</p>
            </div>
            <ol class="de-steps relative mt-10 grid gap-9 md:mt-12 md:grid-cols-3 md:gap-6">
                @foreach(__('site.process_steps') as $number => $step)
                    <li class="de-step group relative de-reveal">
                        <span class="de-step-mark">
                            <span class="de-step-node font-display text-lg font-bold" aria-hidden="true">0{{ $number + 1 }}</span>
                            <span class="de-step-icon" aria-hidden="true"><x-de-icon :name="$step['icon'] ?? 'arrow'" class="size-4" /></span>
                        </span>
                        <h3 class="mt-6 font-display font-semibold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2.5 max-w-sm text-small leading-8 text-emerald-50/75">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
<section class="de-section px-5"><div class="de-container"><div class="flex flex-wrap items-end justify-between gap-5 de-reveal"><div><span class="de-eyebrow">{{ __('site.de_products') }}</span><h2 class="de-title">{{ __('site.products_title') }}</h2></div><a href="{{ route('products.index') }}" class="inline-flex min-h-11 items-center text-small font-semibold text-emerald-700">{{ __('site.view_all_products') }} <x-de-icon name="arrow" class="inline-block ms-1" /></a></div><div class="mt-10 grid gap-5 lg:grid-cols-3">@foreach($products as $product)<a href="{{ route('products.show', $product) }}" class="de-card de-reveal group flex flex-col overflow-hidden"><x-program-photo :product="$product" /><div class="flex flex-1 flex-col p-6 sm:p-7"><span class="self-start rounded-lg bg-[#EEF5F1] px-2.5 py-1 text-label font-semibold text-emerald-800">{{ __('site.'.$product->status) }}</span><h3 class="mt-5 font-display font-semibold">{{ $product->localized('name') }}</h3><p class="mt-3 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ $product->localized('summary') }}</p><span class="mt-auto pt-7 inline-block text-small font-semibold text-emerald-700">{{ __('site.explore_product') }} <x-de-icon name="arrow" class="inline-block ms-1" /></span></div></a>@endforeach</div></div></section>
@include('partials.home.integrations')
<section data-deep class="bg-[#063f37] px-5 de-section text-white">
    <div class="de-container grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:items-start">
        <div class="de-reveal">
            <span class="de-eyebrow text-emerald-200">{{ __('site.why_de') }}</span>
            <h2 class="mt-3 font-display font-semibold">{{ __('site.why_title') }}</h2>
            <p class="mt-5 max-w-lg text-emerald-50/75">{{ __('site.why_text') }}</p>
        </div>
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach(__('site.why_items') as $item)
                <div class="de-reveal flex items-start gap-3 rounded-xl border border-white/10 bg-white/[.04] p-4">
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-300/15 text-emerald-200" aria-hidden="true"><x-de-icon name="check" class="size-4" /></span>
                    <span>
                        <strong class="block font-display text-small font-semibold">{{ $item['title'] }}</strong>
                        <span class="mt-1 block text-label leading-6 text-emerald-50/70">{{ $item['text'] }}</span>
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>
@include('partials.home.industries')
@include('partials.home.engagement')
@include('partials.home.commitments')
@include('partials.home.security')
<section class="px-5">
    <div class="de-container">
        <div class="de-home-cta de-reveal flex flex-col items-start gap-6 rounded-[28px] p-7 sm:p-10 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-xl">
                <h2 class="font-display text-[clamp(1.5rem,1.1rem+1.3vw,2.1rem)] font-semibold leading-tight text-[#062f2b] dark:text-white">{{ __('site.cta_title') }}</h2>
                <p class="mt-3 text-body leading-8 text-[#4A5A54] dark:text-emerald-50/75">{{ __('site.cta_text') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="de-primary shrink-0">{{ __('site.request_consultation') }} <x-de-icon name="arrow" class="ms-2 size-4" /></a>
        </div>
    </div>
</section>
<section class="px-5 de-section"><div class="de-container max-w-4xl"><div class="de-reveal text-center"><h2 class="de-title !mt-0">{{ __('site.faq_title') }}</h2></div><div class="mt-9 grid gap-3">@foreach(__('site.faq_items') as $faq)<details class="de-faq de-card p-5 sm:p-6"><summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-semibold"><span>{{ $faq['q'] }}</span><span class="de-faq-icon flex size-8 shrink-0 items-center justify-center rounded-full bg-[#EEF5F1] text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200" aria-hidden="true">+</span></summary><p class="mt-3 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ $faq['a'] }}</p></details>@endforeach</div></div></section>
@endsection
