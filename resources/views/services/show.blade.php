@extends('layouts.app')
@section('title', ($service->localized('seo_title') ?: $service->localized('title')).' — DE')
@section('description', $service->localized('seo_description') ?: $service->localized('summary'))
@section('content')
<section class="px-5 py-20"><div class="mx-auto max-w-4xl"><a class="font-bold text-emerald-600" href="{{ route('services.index') }}">← {{ __('site.all_services') }}</a><h1 class="mt-6 font-display text-5xl font-bold">{{ $service->localized('title') }}</h1><p class="mt-5 text-xl leading-8 text-slate-600 dark:text-slate-300">{{ $service->localized('summary') }}</p><div class="prose prose-emerald mt-10 max-w-none dark:prose-invert">{!! nl2br(e($service->localized('content'))) !!}</div><a href="{{ route('contact') }}" class="mt-10 inline-flex rounded-xl bg-emerald-600 px-6 py-3 font-bold text-white">{{ __('site.discuss_project') }}</a></div></section>
@endsection
