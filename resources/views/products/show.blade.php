@extends('layouts.app')
@section('title', ($product->localized('seo_title') ?: $product->localized('name')).' — Digital East')
@section('description', $product->localized('seo_description') ?: $product->localized('summary'))
@section('content')
@php
    $options = \App\Models\Setting::publicOptions();
    $whatsapp = preg_replace('/\D/', '', (string) ($options['whatsapp'] ?? ''));
    $features = $product->localized('features') ?? [];
    $isStoreChat = $product->slug === 'store-chat';
    $sc = __('site.store_chat_landing');
    $po = __('site.product_offer');
    $waText = rawurlencode(($isStoreChat ? $sc['whatsapp_prefill'] : $po['whatsapp_prefill'].$product->localized('name')));
    $waUrl = $whatsapp ? "https://wa.me/{$whatsapp}?text={$waText}" : null;
@endphp
<section class="relative overflow-hidden px-5 pt-10 pb-section">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="pointer-events-none absolute end-[6%] top-12 -z-10 size-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="de-container">
        <a class="inline-flex min-h-11 items-center gap-2 text-small font-semibold text-emerald-700 dark:text-emerald-300" href="{{ route('products.index') }}">
            <span aria-hidden="true">←</span><span aria-hidden="true" class="hidden rtl:inline">→</span>{{ __('site.all_products') }}
        </a>

        <div class="mt-6 grid items-center gap-10 lg:grid-cols-[1.08fr_.92fr]">
            <div class="de-reveal">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-800/15 bg-[#EEF5F1]/90 px-4 py-1.5 text-label font-bold text-emerald-800 dark:border-emerald-300/20 dark:bg-emerald-300/10 dark:text-emerald-200">
                    {{ $isStoreChat ? $sc['promo_badge'] : ($product->localized('eyebrow') ?: __('site.de_product')).' · '.__('site.'.$product->status) }}
                </span>
                <h1 class="mt-5 font-display font-semibold text-[#062f2b] dark:text-white">
                    {{ $isStoreChat ? $sc['headline'] : $product->localized('name') }}
                </h1>
                <p class="de-copy max-w-xl">
                    {{ $isStoreChat ? $sc['subheadline'] : $product->localized('summary') }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#demo" class="de-primary">
                        {{ $isStoreChat ? $sc['cta_primary'] : __('site.request_demo') }}
                        <x-de-icon name="arrow" class="ms-2 size-4" />
                    </a>
                    @if($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="de-ghost">
                            <x-de-icon name="whatsapp" class="me-2 size-4 text-emerald-700 dark:text-emerald-300" />
                            {{ $isStoreChat ? $sc['cta_whatsapp'] : __('site.whatsapp_us') }}
                        </a>
                    @endif
                </div>
                <ul class="mt-6 flex flex-wrap gap-x-5 gap-y-2.5">
                    @foreach(($isStoreChat ? $sc['trust_points'] : $po['trust_points']) as $point)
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
                <div class="overflow-hidden rounded-[26px] border border-emerald-950/10 shadow-[0_24px_60px_-24px_rgba(6,52,38,.3)] dark:border-white/10">
                    <x-program-photo :product="$product" />
                </div>
            </div>
        </div>

        <div class="mt-14 grid gap-5 lg:grid-cols-[1.15fr_.85fr]">
            <article class="de-card de-reveal p-6 sm:p-8">
                <span class="self-start rounded-lg bg-[#EEF5F1] px-2.5 py-1 text-label font-semibold text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200">{{ __('site.'.$product->status) }}</span>
                <h2 class="mt-4 font-display text-card font-semibold text-[#062f2b] dark:text-white">{{ $product->localized('name') }}</h2>
                <p class="mt-3 text-body leading-8 text-[#4A5A54] dark:text-emerald-50/75">{{ $product->localized('description') }}</p>
            </article>
            <aside class="de-reveal rounded-[20px] bg-[#063f37] p-6 text-white shadow-[0_24px_52px_-18px_rgba(6,52,38,.34)] sm:p-8">
                <h2 class="font-display font-semibold text-white">{{ __('site.core_capabilities') }}</h2>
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

        @if($isStoreChat)
            <div class="mt-14 grid items-center gap-8 lg:grid-cols-[.95fr_1.05fr]">
                <div class="de-reveal">
                    <span class="de-eyebrow">{{ $sc['benefits_label'] }}</span>
                    <h2 class="de-title">{{ $sc['benefits_title'] }}</h2>
                    <p class="de-copy">{{ $sc['benefits_text'] }}</p>
                    <div class="mt-7 grid gap-4 sm:grid-cols-2">
                        @foreach($sc['benefits'] as $benefit)
                            <article class="de-card p-5">
                                <span class="flex size-10 items-center justify-center rounded-xl bg-[#EEF5F1] text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200" aria-hidden="true">
                                    <x-de-icon :name="$benefit['icon']" class="size-5" />
                                </span>
                                <h3 class="mt-4 font-display text-small font-semibold text-[#062f2b] dark:text-white">{{ $benefit['title'] }}</h3>
                                <p class="mt-1.5 text-label leading-6 text-[#4A5A54] dark:text-emerald-50/75">{{ $benefit['text'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>

                <aside class="de-reveal overflow-hidden rounded-[26px] border border-emerald-950/15 bg-[#063f37] p-5 text-white shadow-[0_26px_60px_-24px_rgba(6,52,38,.45)] sm:p-7">
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <div>
                            <span class="block text-label font-bold text-emerald-200">{{ $sc['preview_label'] }}</span>
                            <strong class="mt-0.5 block font-display text-small text-white">{{ $product->localized('name') }}</strong>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-300/15 px-3 py-1 text-label font-semibold text-emerald-200">
                            <span class="size-2 rounded-full bg-emerald-300" aria-hidden="true"></span>
                            {{ $sc['preview_status'] }}
                        </span>
                    </div>
                    <div class="mt-5 grid gap-3">
                        @foreach($sc['preview_messages'] as $msg)
                            @php($isCustomer = $msg['from'] === 'customer')
                            <div class="flex {{ $isCustomer ? 'justify-start' : 'justify-end' }}">
                                <div class="max-w-[85%] rounded-2xl px-4 py-3 text-small leading-7 {{ $isCustomer ? 'bg-white/10 text-emerald-50' : 'bg-white text-[#062f2b] shadow-sm' }}">
                                    {{ $msg['text'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-5 flex items-center gap-2 border-t border-white/10 pt-4 text-label text-emerald-200">
                        <x-de-icon name="check" class="size-4 shrink-0" />
                        <span>{{ $sc['preview_footer'] }}</span>
                    </p>
                </aside>
            </div>

            <div class="mt-14 de-reveal">
                <span class="de-eyebrow">{{ $sc['steps_label'] }}</span>
                <h2 class="de-title">{{ $sc['steps_title'] }}</h2>
                <div class="mt-8 grid gap-5 lg:grid-cols-3">
                    @foreach($sc['steps'] as $stepIdx => $step)
                        <article class="de-card p-6 sm:p-7">
                            <span class="inline-flex size-10 items-center justify-center rounded-full bg-[#EEF5F1] font-display text-label font-bold text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200">0{{ $stepIdx + 1 }}</span>
                            <h3 class="mt-5 font-display text-card font-semibold text-[#062f2b] dark:text-white">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-small leading-7 text-[#4A5A54] dark:text-emerald-50/75">{{ $step['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="de-reveal relative mt-14 overflow-hidden rounded-[28px] bg-[#063f37] p-7 text-white shadow-[0_26px_58px_-22px_rgba(6,52,38,.45)] sm:p-10">
            <span class="pointer-events-none absolute -end-16 -top-16 size-56 rounded-full bg-emerald-300/15 blur-3xl" aria-hidden="true"></span>
            <div class="relative grid items-center gap-8 lg:grid-cols-[1.15fr_.85fr]">
                <div>
                    <span class="de-eyebrow text-emerald-200">{{ $isStoreChat ? $sc['offer_badge'] : $po['badge'] }}</span>
                    <h2 class="de-title !text-white">{{ $isStoreChat ? $sc['offer_title'] : $po['title'] }}</h2>
                    <div class="mt-4 flex items-center gap-2" aria-hidden="true">
                        <span class="h-1 w-24 rounded-full bg-gradient-to-l from-emerald-300 via-teal-200 to-emerald-500/30 ltr:bg-gradient-to-r"></span>
                        <span class="size-1.5 rounded-full bg-emerald-300"></span>
                    </div>
                    <p class="de-copy !text-emerald-50/80">{{ $isStoreChat ? $sc['offer_text'] : $po['text'] }}</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="#demo" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-white px-6 text-small font-semibold text-[#064e3b] transition-transform hover:-translate-y-0.5">
                            {{ $isStoreChat ? $sc['offer_cta'] : $po['cta'] }}
                            <x-de-icon name="arrow" class="ms-2 size-4" />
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
                    @foreach(($isStoreChat ? $sc['offer_items'] : $po['items']) as $offerItem)
                        <li class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/[.06] p-3.5 text-small text-emerald-50/90">
                            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-emerald-300/15 text-emerald-200" aria-hidden="true">
                                <x-de-icon name="check" class="size-3.5" />
                            </span>
                            <span>{{ $offerItem }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        @if($isStoreChat)
            <div class="mx-auto mt-14 max-w-4xl de-reveal">
                <div class="text-center">
                    <span class="de-eyebrow">{{ $sc['faq_label'] }}</span>
                    <h2 class="de-title">{{ $sc['faq_title'] }}</h2>
                </div>
                <div class="mt-8 grid gap-3">
                    @foreach($sc['faqs'] as $faq)
                        <details class="de-faq de-card p-5 sm:p-6">
                            <summary class="flex cursor-pointer items-center justify-between gap-4 font-display font-semibold">
                                <span>{{ $faq['q'] }}</span>
                                <span class="de-faq-icon flex size-8 shrink-0 items-center justify-center rounded-full bg-[#EEF5F1] text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200" aria-hidden="true">+</span>
                            </summary>
                            <p class="mt-3 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        @endif

        <div id="demo" class="de-card de-reveal mt-12 grid scroll-mt-28 gap-8 p-7 sm:p-9 lg:grid-cols-[.8fr_1.2fr]">
            <div>
                <span class="de-eyebrow">{{ $isStoreChat ? $sc['form_eyebrow'] : __('site.private_demo') }}</span>
                <h2 class="mt-3 font-display font-semibold">{{ $isStoreChat ? $sc['form_title'] : __('site.demo_title') }}</h2>
                <p class="mt-3 text-body text-[#4A5A54] dark:text-emerald-50/75">{{ $isStoreChat ? $sc['form_text'] : __('site.demo_text') }}</p>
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
