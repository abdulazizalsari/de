@extends('layouts.app')
@section('title', __('site.about').' — Digital East')
@section('description', __('site.about_text'))
@section('content')
@php($aboutImage = \App\Support\Media::generated('about-workspace'))
<section class="relative overflow-hidden px-5 pt-section pb-section">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="de-container">
        <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_.95fr]">
            <div class="de-reveal">
                <span class="de-eyebrow">{{ __('site.about_label') }}</span>
                <h1 class="mt-4 font-display font-semibold text-[#062f2b] dark:text-white">{{ __('site.about_title') }}</h1>
                <p class="de-copy max-w-2xl">{{ __('site.about_text') }}</p>
            </div>
            <div class="de-reveal">
                @if($aboutImage)
                    <img src="{{ $aboutImage }}" alt="Digital East — {{ __('site.about_location') }}" width="1536" height="864" class="aspect-[16/9] w-full rounded-[28px] border border-emerald-950/10 object-cover shadow-[0_24px_60px_rgba(6,52,38,.16)]">
                @else
                    <div class="relative grid aspect-[4/3] place-items-center overflow-hidden rounded-[28px] border border-emerald-950/10 bg-gradient-to-br from-[#ecfdf5] via-white to-[#d1fae5] p-8 shadow-[0_24px_60px_-24px_rgba(6,52,38,.25)] dark:border-white/10 dark:from-[#0a3c36] dark:via-[#062f2b] dark:to-[#041f1c]">
                        <span aria-hidden="true" class="absolute -end-16 -top-16 size-56 rounded-full bg-emerald-300/25 blur-3xl"></span>
                        <span aria-hidden="true" class="absolute -bottom-20 -start-12 size-60 rounded-full bg-emerald-200/30 blur-3xl dark:bg-emerald-500/10"></span>
                        <div class="relative text-center">
                            <img src="{{ asset('images/de-logo.png') }}" alt="Digital East" width="1300" height="915" class="mx-auto h-24 w-auto dark:rounded-xl dark:bg-white dark:p-2 sm:h-28">
                            <p lang="en" dir="ltr" class="mt-5 text-label font-bold uppercase tracking-[.22em] text-emerald-800 dark:text-emerald-200">Digital East</p>
                            <p lang="en" dir="ltr" class="mt-2 text-small text-[#4A5A54] dark:text-emerald-50/70">{{ __('site.about_location') }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-16">
            <span class="de-eyebrow">{{ __('site.commitment_title') }}</span>
            <div class="mt-6 grid gap-5 sm:grid-cols-3">
                @foreach([['clear', '01'], ['scalable', '02'], ['useful', '03']] as [$key, $number])
                    <div class="de-card de-reveal p-6 sm:p-7">
                        <span class="flex size-10 items-center justify-center rounded-full bg-[#EEF5F1] font-display text-label font-bold text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200">{{ $number }}</span>
                        <h2 class="mt-5 font-display font-semibold">{{ __('site.'.$key) }}</h2>
                        <p class="mt-2 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ __('site.'.$key.'_text') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
