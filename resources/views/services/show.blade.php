@extends('layouts.app')
@section('title', ($service->localized('seo_title') ?: $service->localized('title')).' — DE')
@section('description', $service->localized('seo_description') ?: $service->localized('summary'))
@section('content')
<section class="px-5 de-section"><div class="mx-auto grid max-w-5xl items-start gap-8 lg:grid-cols-[1fr_.8fr]"><div><a class="text-small font-semibold text-emerald-600" href="{{ route('services.index') }}">← {{ __('site.all_services') }}</a><h1 class="mt-5 font-display font-semibold">{{ $service->localized('title') }}</h1><p class="mt-4 text-slate-600 dark:text-slate-300">{{ $service->localized('summary') }}</p><div class="mt-8 max-w-[65ch]">{!! nl2br(e($service->localized('content'))) !!}</div><a href="{{ route('contact') }}" class="de-primary mt-8">{{ __('site.discuss_project') }}</a></div><img src="{{ asset('images/product-2.svg') }}" alt="{{ $service->localized('title') }}" class="order-first w-full rounded-[18px] border border-[#E6ECE9] bg-[#F4F8F6] p-2 shadow-[0_12px_32px_rgba(6,52,38,.07)] lg:order-none"></div></section>
@endsection
