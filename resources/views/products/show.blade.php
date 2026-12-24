@extends('layouts.app')
@section('title', ($product->localized('seo_title') ?: $product->localized('name')).' — Digital East')
@section('description', $product->localized('seo_description') ?: $product->localized('summary'))
@section('content')
@php
    $options = \App\Models\Setting::publicOptions();
    $whatsapp = preg_replace('/\D/', '', (string) ($options['whatsapp'] ?? ''));
    $features = $product->localized('features') ?? [];
@endphp
<section class="relative overflow-hidden px-5 pt-10 pb-section">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="de-container">
        <a class="inline-flex min-h-11 items-center gap-2 text-small font-semibold text-emerald-700 dark:text-emerald-300" href="{{ route('products.index') }}">
            <span aria-hidden="true">←</span><span aria-hidden="true" class="hidden rtl:inline">→</span>{{ __('site.all_products') }}
        </a>

        <div class="mt-6 grid items-center gap-10 lg:grid-cols-[1.05fr_.95fr]">
            <div class="de-reveal">
                <span class="de-eyebrow">{{ $product->localized('eyebrow') ?: __('site.de_product') }}</span>
                <h1 class="mt-4 font-display font-semibold text-[#062f2b] dark:text-white">{{ $product->localized('name') }}</h1>
                <p class="de-copy max-w-xl">{{ $product->localized('summary') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#demo" class="de-primary">{{ __('site.request_demo') }}</a>
                    @if($whatsapp)
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="de-ghost">{{ __('site.whatsapp_us') }}</a>
                    @endif
                </div>
            </div>
            <div class="de-reveal">
                <div class="overflow-hidden rounded-[26px] border border-emerald-950/10 shadow-[0_24px_60px_-24px_rgba(6,52,38,.3)] dark:border-white/10">
                    <x-program-photo :product="$product" />
                </div>
            </div>
        </div>

        <div class="mt-14 grid gap-5 lg:grid-cols-[1.15fr_.85fr]">
            <article class="de-card de-reveal p-6 sm:p-8">
                <span class="self-start rounded-lg bg-[#EEF5F1] px-2.5 py-1 text-label font-semibold text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200">{{ __('site.'.$product->status) }}</span>
                <p class="mt-5 text-body leading-8 text-[#4A5A54] dark:text-emerald-50/75">{{ $product->localized('description') }}</p>
            </article>
            <aside class="de-reveal rounded-[20px] bg-[#063f37] p-6 text-white shadow-[0_24px_52px_-18px_rgba(6,52,38,.34)] sm:p-8">
                <h2 class="font-display font-semibold">{{ __('site.core_capabilities') }}</h2>
                <ul class="mt-5 grid gap-3">
                    @foreach($features as $feature)
                        <li class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[.06] p-3 text-small">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-emerald-300/15 text-label text-emerald-200" aria-hidden="true">✓</span>
                            <span>{{ is_array($feature) ? ($feature['feature'] ?? '') : $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>

        <div id="demo" class="de-card de-reveal mt-10 grid scroll-mt-28 gap-8 p-7 sm:p-9 lg:grid-cols-[.8fr_1.2fr]">
            <div>
                <span class="de-eyebrow">{{ __('site.private_demo') }}</span>
                <h2 class="mt-3 font-display font-semibold">{{ __('site.demo_title') }}</h2>
                <p class="mt-3 text-body text-[#4A5A54] dark:text-emerald-50/75">{{ __('site.demo_text') }}</p>
                <p class="mt-5 text-label text-[#6b7f79] dark:text-emerald-50/60">{{ __('site.products_cta_text') }}</p>
            </div>

            <form method="POST" action="{{ route('demo.store') }}" class="grid gap-4 sm:grid-cols-2">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <label class="grid gap-1.5">
                    <span class="text-label font-semibold">{{ __('site.full_name') }}</span>
                    <input class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" name="name" placeholder="{{ __('site.full_name') }}" value="{{ old('name') }}" required>
                </label>
                <label class="grid gap-1.5">
                    <span class="text-label font-semibold">{{ __('site.company_name') }}</span>
                    <input class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" name="company" placeholder="{{ __('site.company_name') }}" value="{{ old('company') }}">
                </label>
                <label class="grid gap-1.5">
                    <span class="text-label font-semibold">{{ __('site.business_email') }}</span>
                    <input class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" type="email" dir="ltr" name="email" placeholder="name@company.com" value="{{ old('email') }}" required>
                </label>
                <label class="grid gap-1.5">
                    <span class="text-label font-semibold">{{ __('site.phone') }}</span>
                    <input class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" type="tel" dir="ltr" name="phone" placeholder="+90 5XX XXX XX XX" value="{{ old('phone') }}" required>
                </label>
                <label class="grid gap-1.5 sm:col-span-2">
                    <span class="text-label font-semibold">{{ __('site.improve_question') }}</span>
                    <textarea class="rounded-xl border border-emerald-950/15 bg-white/70 px-4 py-3 text-small outline-none focus:border-emerald-600 dark:border-white/15 dark:bg-white/5" name="message" rows="4" placeholder="{{ __('site.demo_question') }}">{{ old('message') }}</textarea>
                </label>
                <label class="flex items-start gap-3 text-small sm:col-span-2">
                    <input class="mt-1 size-4 shrink-0 rounded border-emerald-900/30 accent-emerald-700" type="checkbox" name="consent" value="1" required @checked(old('consent'))>
                    <span>{{ __('site.consent') }}</span>
                </label>
                @if($errors->any())
                    <div class="rounded-xl bg-red-50 p-4 text-small text-red-700 dark:bg-red-950/40 dark:text-red-200 sm:col-span-2">{{ $errors->first() }}</div>
                @endif
                <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
                    <button class="de-primary">{{ __('site.send_demo') }}</button>
                    <span class="text-label text-[#4A5A54] dark:text-emerald-50/70">
                        <a class="underline underline-offset-2" href="{{ route('privacy') }}">{{ __('site.privacy') }}</a>
                    </span>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
