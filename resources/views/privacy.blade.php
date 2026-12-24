@extends('layouts.app')
@section('title', __('site.privacy_page.title').' — Digital East')
@section('description', __('site.privacy_page.intro'))
@section('content')
@php($privacy = __('site.privacy_page'))
<section class="relative overflow-hidden px-5 pt-section pb-section">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="de-container max-w-4xl">
        <div class="de-reveal">
            <span class="de-eyebrow" lang="en">Digital East</span>
            <h1 class="mt-4 font-display font-semibold text-[#062f2b] dark:text-white">{{ $privacy['title'] }}</h1>
            <p class="mt-2 text-label text-[#6b7f79] dark:text-emerald-50/60">{{ $privacy['updated'] }}</p>
            <p class="de-copy max-w-none">{{ $privacy['intro'] }}</p>
        </div>

        <div class="mt-10 grid gap-4">
            @foreach($privacy['sections'] as $section)
                <article class="de-card de-reveal p-6 sm:p-7">
                    <h2 class="font-display font-semibold">{{ $section['title'] }}</h2>
                    <p class="mt-2 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ $section['text'] }}</p>
                </article>
            @endforeach
        </div>

        <article id="data-commitment" class="de-reveal mt-6 scroll-mt-28 rounded-[24px] bg-[#063f37] p-7 text-white sm:p-9">
            <span class="text-label font-bold tracking-widest text-emerald-200">Digital East</span>
            <h2 class="mt-3 font-display font-semibold">{{ $privacy['commitment_title'] }}</h2>
            <p class="mt-3 text-small leading-8 text-emerald-50/80">{{ $privacy['commitment_text'] }}</p>
            <p class="mt-4 inline-flex min-h-11 items-center gap-2 text-small font-semibold text-emerald-100">
                <x-de-icon name="location" class="size-4" />
                <bdi lang="en" dir="ltr">Konya, Türkiye</bdi>
            </p>
        </article>

        <div class="mt-10 flex flex-wrap gap-3 de-reveal">
            <a href="{{ route('contact') }}" class="de-primary">{{ __('site.contact') }}</a>
            <a href="{{ route('home') }}" class="de-ghost">{{ __('site.home') }}</a>
        </div>
    </div>
</section>
@endsection
