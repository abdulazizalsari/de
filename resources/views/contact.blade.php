@extends('layouts.app')
@section('title', __('site.contact').' — Digital East')
@section('description', __('site.contact_text'))
@section('content')
@php
    $options = \App\Models\Setting::publicOptions();
    $whatsapp = preg_replace('/\D/', '', (string) ($options['whatsapp'] ?? ''));
    $phone = $options['phone'] ?? '';
    $location = $options['location'] ?? 'Konya, Türkiye';
    $email = $options['email'] ?? '';
@endphp
<section class="relative overflow-hidden px-5 pt-section pb-section">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="de-container grid gap-12 lg:grid-cols-[.9fr_1.1fr]">
        <div class="de-reveal">
            <span class="de-eyebrow">{{ __('site.contact_label') }}</span>
            <h1 class="mt-4 font-display font-semibold text-[#062f2b] dark:text-white">{{ __('site.contact_title') }}</h1>
            <p class="de-copy max-w-xl">{{ __('site.contact_text') }}</p>
            <div class="mt-9 grid gap-3 text-small">
                <span class="inline-flex min-h-11 items-center gap-2 font-semibold text-[#123b34] dark:text-white">
                    <x-de-icon name="location" class="size-4 text-emerald-700 dark:text-emerald-300" />
                    <bdi lang="en" dir="ltr">{{ $location }}</bdi>
                </span>
                @if($phone)
                    <a class="inline-flex min-h-11 items-center gap-2 font-semibold text-[#123b34] dark:text-white" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
                        <x-de-icon name="phone" class="size-4 text-emerald-700 dark:text-emerald-300" />
                        <bdi dir="ltr">{{ $phone }}</bdi>
                    </a>
                @endif
                @if($email)
                    <a class="inline-flex min-h-11 items-center gap-2 font-semibold text-[#123b34] dark:text-white" href="mailto:{{ $email }}">
                        <x-de-icon name="mail" class="size-4 text-emerald-700 dark:text-emerald-300" />
                        <bdi dir="ltr">{{ $email }}</bdi>
                    </a>
                @endif
                @if($whatsapp)
                    <a class="inline-flex min-h-11 items-center gap-2 font-semibold text-emerald-700 dark:text-emerald-300" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">
                        <x-de-icon name="whatsapp" class="size-4" />
                        {{ __('site.whatsapp_contact') }}
                    </a>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('contact.store') }}" class="de-card grid gap-4 p-7 sm:p-8">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="grid gap-1.5">
                    <span class="text-label font-semibold">{{ __('site.full_name') }}</span>
                    <input class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" name="name" placeholder="{{ __('site.full_name') }}" value="{{ old('name') }}" required>
                </label>
                <label class="grid gap-1.5">
                    <span class="text-label font-semibold">{{ __('site.phone') }}</span>
                    <input class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" type="tel" dir="ltr" name="phone" placeholder="+90 5XX XXX XX XX" value="{{ old('phone') }}" required>
                </label>
            </div>
            <label class="grid gap-1.5">
                <span class="text-label font-semibold">{{ __('site.business_type') }}</span>
                <input class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" name="business_type" placeholder="{{ __('site.business_type') }}" value="{{ old('business_type') }}" required>
            </label>
            <label class="grid gap-1.5">
                <span class="text-label font-semibold">{{ __('site.improve_question') }}</span>
                <textarea class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" name="message" rows="5" placeholder="{{ __('site.improve_question') }}" required>{{ old('message') }}</textarea>
            </label>
            <label class="flex items-start gap-3 text-small">
                <input class="mt-1 size-4 shrink-0 rounded border-emerald-900/30 accent-emerald-700" type="checkbox" name="consent" value="1" required @checked(old('consent'))>
                <span>{{ __('site.consent') }}</span>
            </label>
            @if($errors->any())
                <div class="rounded-xl bg-red-50 p-4 text-small text-red-700 dark:bg-red-950/40 dark:text-red-200">{{ $errors->first() }}</div>
            @endif
            <div class="flex flex-wrap items-center gap-3">
                <button class="rounded-xl bg-emerald-600 px-6 py-3 font-bold text-white">{{ __('site.send_message') }}</button>
                <span class="text-label text-[#4A5A54] dark:text-emerald-50/70">
                    <a class="underline underline-offset-2" href="{{ route('privacy') }}">{{ __('site.privacy') }}</a>
                </span>
            </div>
        </form>
    </div>
</section>
@php($next = __('site.contact_next'))
<section class="relative px-5 pb-section" aria-labelledby="contact-next-heading">
    <div class="de-container">
        <div class="de-reveal">
            <span class="de-eyebrow">{{ $next['label'] }}</span>
            <h2 id="contact-next-heading" class="de-title">{{ $next['title'] }}</h2>
            <p class="de-copy max-w-2xl">{{ $next['text'] }}</p>
        </div>
        <div class="mt-10 grid gap-5 lg:grid-cols-3">
            @foreach($next['items'] as $item)
                <article class="de-card de-reveal flex flex-col p-6 sm:p-7">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-[#EEF5F1] text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200" aria-hidden="true">
                        <x-de-icon :name="$item['icon']" class="size-5" />
                    </span>
                    <h3 class="mt-5 font-display text-card font-semibold text-[#062f2b] dark:text-white">{{ $item['title'] }}</h3>
                    <p class="mt-2.5 text-small leading-7 text-[#4A5A54] dark:text-emerald-50/75">{{ $item['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
