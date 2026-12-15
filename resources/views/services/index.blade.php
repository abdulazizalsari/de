@extends('layouts.app')
@section('title', 'Services — DE')
@section('content')
<section class="px-5 py-20"><div class="mx-auto max-w-7xl"><h1 class="font-display text-5xl font-bold">Services built for measurable progress.</h1><p class="mt-5 max-w-2xl text-lg text-slate-600 dark:text-slate-300">From AI sales assistants to custom business software, DE builds systems that remove friction and create momentum.</p><div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">@foreach($services as $service)<a href="{{ route('services.show', $service) }}" class="rounded-2xl border border-emerald-950/10 bg-white p-7 hover:shadow-xl dark:border-white/10 dark:bg-white/5"><h2 class="font-display text-2xl font-bold">{{ $service->title }}</h2><p class="mt-3 text-slate-600 dark:text-slate-300">{{ $service->summary }}</p></a>@endforeach</div></div></section>
@endsection
