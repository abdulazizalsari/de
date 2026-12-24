@extends('layouts.app')
@section('title', __('site.products').' — DE')
@section('description', __('site.products_page_text'))
@section('content')
<section class="relative overflow-hidden px-5 pt-section pb-section">
    <div class="hero-grid pointer-events-none absolute inset-0 -z-10"></div>
    <div class="de-container">
        <div class="max-w-3xl de-reveal">
            <span class="de-eyebrow">{{ __('site.de_products') }}</span>
            <h1 class="mt-4 font-display font-semibold text-[#062f2b] dark:text-white">{{ __('site.products_page_title') }}</h1>
            <p class="de-copy max-w-2xl">{{ __('site.products_page_text') }}</p>
        </div>
        <div class="mt-12 grid gap-5 lg:grid-cols-3">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product) }}" class="de-card de-reveal group flex flex-col overflow-hidden">
                    <x-program-photo :product="$product" />
                    <div class="flex flex-1 flex-col p-7">
                        <span class="self-start rounded-lg bg-[#EEF5F1] px-2.5 py-1 text-label font-semibold text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200">{{ __('site.'.$product->status) }}</span>
                        <h2 class="mt-4 text-card font-display font-semibold">{{ $product->localized('name') }}</h2>
                        <p class="mt-3 text-small text-[#4A5A54] dark:text-emerald-50/75">{{ $product->localized('summary') }}</p>
                        <span class="mt-auto inline-flex items-center gap-2 pt-7 text-small font-semibold text-emerald-700 dark:text-emerald-300">{{ __('site.explore_product') }} <x-de-icon name="arrow" class="size-4" /></span>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-12 flex flex-wrap items-center justify-between gap-6 rounded-[26px] bg-[#063f37] p-7 text-white sm:p-9">
            <div class="max-w-xl">
                <h2 class="font-display font-semibold">{{ __('site.products_cta_title') }}</h2>
                <p class="mt-2 text-emerald-50/75">{{ __('site.products_cta_text') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="de-primary bg-white !text-[#064e3b]">{{ __('site.request_demo') }}</a>
        </div>
    </div>
</section>
@include('partials.home.engagement')
@include('partials.home.security')
@endsection
