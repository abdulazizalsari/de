@extends('layouts.app')
@section('title', __('site.services').' — DE')
@section('description', __('site.services_page_text'))
@section('content')
<section class="relative overflow-hidden px-5 pt-section pb-10">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="de-container">
        <div class="max-w-3xl de-reveal">
            <span class="de-eyebrow">{{ __('site.what_we_do') }}</span>
            <h1 class="mt-4 font-display font-semibold text-[#062f2b] dark:text-white">{{ __('site.services_page_title') }}</h1>
            <p class="de-copy max-w-2xl">{{ __('site.services_page_text') }}</p>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($services as $service)
                <a href="{{ route('services.show', $service) }}" class="de-card de-crystal-card de-reveal group flex flex-col p-6 sm:p-7">
                    <span class="de-service-art" aria-hidden="true">
                        <x-solution-icon :name="$service->slug" />
                    </span>
                    <h2 class="mt-5 text-card font-display font-semibold">{{ $service->localized('title') }}</h2>
                    <p class="mt-3 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ $service->localized('summary') }}</p>
                    <span class="mt-auto inline-flex items-center gap-2 pt-6 text-small font-semibold text-emerald-700 dark:text-emerald-300">{{ __('site.learn_more') }} <x-de-icon name="arrow" class="size-4" /></span>
                </a>
            @endforeach
        </div>
        <p class="mt-10 max-w-3xl text-small text-[#6b7f79] dark:text-emerald-50/60">{{ __('site.illustrative_note') }}</p>
        <div class="mt-10 flex flex-wrap items-center justify-between gap-5 rounded-[24px] border border-emerald-950/10 bg-white/70 p-6 shadow-[0_18px_44px_-24px_rgba(6,52,38,.25)] backdrop-blur dark:border-white/10 dark:bg-white/5 sm:p-8">
            <div>
                <h2 class="font-display font-semibold">{{ __('site.service_cta_title') }}</h2>
                <p class="mt-2 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ __('site.service_cta_text') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="de-primary">{{ __('site.request_consultation') }}</a>
        </div>
    </div>
</section>
@include('partials.home.scenarios')
@include('partials.home.integrations')
@endsection
