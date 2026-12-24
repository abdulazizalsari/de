@extends('layouts.app')
@section('title', ($service->localized('seo_title') ?: $service->localized('title')).' — Digital East')
@section('description', $service->localized('seo_description') ?: $service->localized('summary'))
@section('content')
@php
    $image = \App\Support\Media::generated('service-'.$service->slug) ?? $service->imageUrl();
    $options = \App\Models\Setting::publicOptions();
    $whatsapp = preg_replace('/\D/', '', (string) ($options['whatsapp'] ?? ''));
@endphp
<section class="relative overflow-hidden px-5 pt-10 pb-section">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="de-container">
        <a class="inline-flex min-h-11 items-center gap-2 text-small font-semibold text-emerald-700 dark:text-emerald-300" href="{{ route('services.index') }}">
            <span aria-hidden="true">←</span><span aria-hidden="true" class="hidden rtl:inline">→</span>{{ __('site.all_services') }}
        </a>
        <div class="mt-6 grid items-center gap-10 lg:grid-cols-[1.05fr_.95fr]">
            <div class="de-reveal">
                <span class="de-eyebrow">{{ __('site.services') }} · DE</span>
                <h1 class="mt-4 font-display font-semibold text-[#062f2b] dark:text-white">{{ $service->localized('title') }}</h1>
                <p class="de-copy max-w-xl">{{ $service->localized('summary') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="de-primary">{{ __('site.request_consultation') }}</a>
                    @if($whatsapp)
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="de-ghost">{{ __('site.whatsapp_us') }}</a>
                    @endif
                </div>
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

        <div class="mt-14 flex flex-wrap items-center justify-between gap-6 rounded-[26px] bg-[#063f37] p-7 text-white sm:p-9">
            <div class="max-w-xl">
                <h2 class="font-display font-semibold">{{ __('site.service_cta_title') }}</h2>
                <p class="mt-2 text-emerald-50/75">{{ __('site.service_cta_text') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="de-primary bg-white !text-[#064e3b]">{{ __('site.request_consultation') }}</a>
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
