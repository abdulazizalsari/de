@extends('layouts.app')
@section('title', 'Products — DE')
@section('content')
<section class="px-5 py-20"><div class="mx-auto max-w-7xl"><h1 class="font-display text-5xl font-bold">DE software products.</h1><p class="mt-5 max-w-2xl text-lg text-slate-600 dark:text-slate-300">Focused business applications for sales, finance, communication, and operations.</p><div class="mt-12 grid gap-5 lg:grid-cols-3">@foreach($products as $product)<a href="{{ route('products.show', $product) }}" class="rounded-2xl border border-emerald-950/10 bg-white p-7 hover:shadow-xl dark:border-white/10 dark:bg-white/5"><span class="text-xs font-bold uppercase tracking-widest text-emerald-600">{{ str_replace('_', ' ', $product->status) }}</span><h2 class="mt-4 font-display text-2xl font-bold">{{ $product->name }}</h2><p class="mt-3 text-slate-600 dark:text-slate-300">{{ $product->summary }}</p></a>@endforeach</div></div></section>
@endsection
