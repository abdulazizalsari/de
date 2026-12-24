@extends('layouts.app')
@section('title', ($service->localized('seo_title') ?: $service->localized('title')).' — Digital East')
@section('description', $service->localized('seo_description') ?: $service->localized('summary'))
@section('content')
@php
    $image = \App\Support\Media::generated('service-'.$service->slug) ?? $service->imageUrl();
    $options = \App\Models\Setting::publicOptions();
    $whatsapp = preg_replace('/\D/', '', (string) ($options['whatsapp'] ?? ''));
    $sl = __('site.service_landing');
    $waUrl = $whatsapp ? 'https://wa.me/'.$whatsapp.'?text='.rawurlencode($sl['whatsapp_prefill'].$service->localized('title')) : null;
@endphp
<section class="relative overflow-hidden px-5 pt-10 pb-section">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="pointer-events-none absolute end-[6%] top-12 -z-10 size-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="de-container">
        <a class="inline-flex min-h-11 items-center gap-2 text-small font-semibold text-emerald-700 dark:text-emerald-300" href="{{ route('services.index') }}">
            <span aria-hidden="true">←</span><span aria-hidden="true" class="hidden rtl:inline">→</span>{{ __('site.all_services') }}
        </a>
        <div class="mt-6 grid items-center gap-10 lg:grid-cols-[1.05fr_.95fr]">
            <div class="de-reveal">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-800/15 bg-[#EEF5F1]/90 px-4 py-1.5 text-label font-bold text-emerald-800 dark:border-emerald-300/20 dark:bg-emerald-300/10 dark:text-emerald-200">{{ __('site.services') }} · DE</span>
                <h1 class="mt-5 font-display font-semibold text-[#062f2b] dark:text-white">{{ $service->localized('title') }}</h1>
                <p class="de-copy max-w-xl">{{ $service->localized('summary') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="de-primary">{{ __('site.request_consultation') }} <x-de-icon name="arrow" class="ms-2 size-4" /></a>
                    @if($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="de-ghost">
                            <x-de-icon name="whatsapp" class="me-2 size-4 text-emerald-700 dark:text-emerald-300" />
                            {{ __('site.whatsapp_us') }}
                        </a>
                    @endif
                </div>
                <ul class="mt-6 flex flex-wrap gap-x-5 gap-y-2.5">
                    @foreach($sl['trust_points'] as $point)
                        <li class="inline-flex items-center gap-2 text-label font-medium text-[#365c50] dark:text-emerald-50/75">
                            <span class="flex size-4 shrink-0 items-center justify-center rounded-full bg-emerald-700/10 text-emerald-700 dark:bg-emerald-300/15 dark:text-emerald-300" aria-hidden="true">
                                <x-de-icon name="check" class="size-3" />
                            </span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="de-reveal">
                @if($image)
                    <img src="{{ $image }}" alt="{{ $service->localized('title') }}" width="1200" height="900" class="aspect-[4/3] w-full rounded-[26px] border border-emerald-950/10 object-cover shadow-[0_24px_60px_rgba(6,52,38,.16)]">
                @else
                    <div class="de-service-hero-art" aria-hidden="true">
                        <x-solution-icon :name="$service->slug" />
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-14 grid gap-5 md:grid-cols-2">
            <article class="de-card de-reveal p-6 sm:p-8">
                <span class="de-eyebrow">{{ __('site.service_problem') }}</span>
                <p class="mt-4 text-body text-[#4A5A54] dark:text-emerald-50/75">{{ $service->localized('problem') }}</p>
            </article>
            <article class="de-reveal rounded-[20px] border border-emerald-300/20 bg-[#064e45] p-6 text-white shadow-[0_24px_52px_-18px_rgba(6,52,38,.34)] sm:p-8">
                <span class="text-label font-bold text-emerald-200">{{ __('site.service_solution') }}</span>
                <p class="mt-4 text-body text-emerald-50/85">{{ $service->localized('solution') }}</p>
            </article>
        </div>

        <div class="mt-5 grid gap-5 lg:grid-cols-[1.25fr_.75fr]">
            <article id="service-example" class="de-card de-reveal p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full bg-[#EEF5F1] px-3 py-1 text-label font-semibold text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200">{{ __('site.example_label') }}</span>
                    <span class="text-label text-[#6b7f79] dark:text-emerald-50/60">{{ __('site.illustrative_note') }}</span>
                </div>
                <p class="mt-4 text-body text-[#4A5A54] dark:text-emerald-50/75">{{ $service->localized('example') }}</p>
            </article>
            <aside class="de-reveal rounded-[20px] border border-emerald-950/10 bg-white/70 p-6 backdrop-blur dark:border-white/10 dark:bg-white/5 sm:p-8">
                <span class="de-eyebrow">{{ __('site.service_audience') }}</span>
                <p class="mt-4 text-body text-[#4A5A54] dark:text-emerald-50/75">{{ $service->localized('audience') }}</p>
            </aside>
        </div>

        <div class="de-reveal relative mt-14 overflow-hidden rounded-[28px] bg-[#063f37] p-7 text-white shadow-[0_26px_58px_-22px_rgba(6,52,38,.45)] sm:p-10">
            <span class="pointer-events-none absolute -end-16 -top-16 size-56 rounded-full bg-emerald-300/15 blur-3xl" aria-hidden="true"></span>
            <div class="relative grid items-center gap-8 lg:grid-cols-[1.15fr_.85fr]">
                <div>
                    <h2 class="de-title !mt-0 !text-white">{{ __('site.service_cta_title') }}</h2>
                    <div class="mt-4 flex items-center gap-2" aria-hidden="true">
                        <span class="h-1 w-24 rounded-full bg-gradient-to-l from-emerald-300 via-teal-200 to-emerald-500/30 ltr:bg-gradient-to-r"></span>
                        <span class="size-1.5 rounded-full bg-emerald-300"></span>
                    </div>
                    <p class="de-copy !text-emerald-50/80">{{ __('site.service_cta_text') }}</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-white px-6 text-small font-semibold text-[#064e3b] transition-transform hover:-translate-y-0.5">
                            {{ __('site.request_consultation') }} <x-de-icon name="arrow" class="ms-2 size-4" />
                        </a>
                        @if($waUrl)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/25 px-5 text-small font-semibold text-white transition-colors hover:bg-white/10">
                                <x-de-icon name="whatsapp" class="me-2 size-4" />
                                {{ __('site.whatsapp_us') }}
                            </a>
                        @endif
                    </div>
                </div>
                <ul class="grid gap-3">
                    @foreach($sl['deliverables'] as $item)
                        <li class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/[.06] p-3.5 text-small text-emerald-50/90">
                            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-emerald-300/15 text-emerald-200" aria-hidden="true">
                                <x-de-icon name="check" class="size-3.5" />
                            </span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        @if($others->isNotEmpty())
            <div class="mt-14">
                <h2 class="font-display font-semibold">{{ __('site.other_services') }}</h2>
                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($others as $other)
                        <a href="{{ route('services.show', $other) }}" class="de-card group flex items-center justify-between gap-4 p-5">
                            <span>
                                <strong class="block font-display font-semibold">{{ $other->localized('title') }}</strong>
                                <span class="mt-1 block text-small text-[#4A5A54] dark:text-emerald-50/75">{{ $other->localized('summary') }}</span>
                            </span>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#EEF5F1] text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200"><x-de-icon name="arrow" class="size-4" /></span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
