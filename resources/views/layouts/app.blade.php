<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('site.meta_title'))</title>
    <meta name="description" content="@yield('description', __('site.meta_description'))">
    <meta property="og:title" content="@yield('title', __('site.meta_title'))">
    <meta property="og:description" content="@yield('description', __('site.meta_description'))">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&family=Noto+Kufi+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8fbfa] text-[#123b34] antialiased dark:bg-[#041f1c] dark:text-white">
    <header class="sticky top-0 z-50 border-b border-emerald-950/10 bg-white/90 backdrop-blur-xl dark:border-white/10 dark:bg-[#041f1c]/90">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center" aria-label="{{ __('site.home') }}">
                <img src="{{ asset('images/de-logo.png') }}" alt="DE — AI Sales & Automation Solutions" class="h-14 w-auto">
            </a>
            <nav class="hidden items-center gap-7 text-sm font-semibold lg:flex" aria-label="{{ __('site.open_menu') }}">
                <a class="hover:text-emerald-600" href="{{ route('home') }}">{{ __('site.home') }}</a>
                <a class="hover:text-emerald-600" href="{{ route('services.index') }}">{{ __('site.services') }}</a>
                <a class="hover:text-emerald-600" href="{{ route('products.index') }}">{{ __('site.products') }}</a>
                <a class="hover:text-emerald-600" href="{{ route('about') }}">{{ __('site.about') }}</a>
                <a class="hover:text-emerald-600" href="{{ route('contact') }}">{{ __('site.contact') }}</a>
            </nav>
            <div class="flex items-center gap-2">
                <a href="{{ route('language.switch', app()->isLocale('ar') ? 'en' : 'ar') }}" class="rounded-xl border border-emerald-950/10 px-3 py-2 text-sm font-bold dark:border-white/10">{{ __('site.language') }}</a>
                <button data-theme-toggle type="button" class="rounded-xl border border-emerald-950/10 p-2.5 hover:bg-emerald-50 dark:border-white/10 dark:hover:bg-white/10" aria-label="{{ __('site.theme') }}">◐</button>
                <a href="{{ route('contact') }}" class="hidden rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700 sm:inline-flex">{{ __('site.request_demo') }}</a>
                <button data-menu-toggle type="button" class="rounded-xl border border-emerald-950/10 p-2.5 lg:hidden dark:border-white/10" aria-label="{{ __('site.open_menu') }}">☰</button>
            </div>
        </div>
        <nav data-mobile-menu class="hidden border-t border-emerald-950/10 px-5 py-4 lg:hidden dark:border-white/10">
            <div class="grid gap-3 font-semibold">
                <a href="{{ route('home') }}">{{ __('site.home') }}</a><a href="{{ route('services.index') }}">{{ __('site.services') }}</a><a href="{{ route('products.index') }}">{{ __('site.products') }}</a><a href="{{ route('about') }}">{{ __('site.about') }}</a><a href="{{ route('contact') }}">{{ __('site.contact') }}</a>
            </div>
        </nav>
    </header>

    @if(session('success'))
        <div class="mx-auto mt-5 max-w-7xl px-5"><div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">{{ session('success') }}</div></div>
    @endif

    <main>@yield('content')</main>

    <footer class="mt-20 border-t border-white/10 bg-[#062f2b] text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-4 lg:px-8">
            <div class="md:col-span-2">
                <img src="{{ asset('images/de-logo.png') }}" alt="DE" class="mb-5 h-20 w-auto brightness-0 invert">
                <p class="max-w-md text-emerald-100">{{ __('site.footer_text') }}</p>
            </div>
            <div><h2 class="mb-4 font-display font-bold">{{ __('site.company') }}</h2><div class="grid gap-2 text-sm text-emerald-100"><a href="{{ route('about') }}">{{ __('site.about') }}</a><a href="{{ route('services.index') }}">{{ __('site.services') }}</a><a href="{{ route('products.index') }}">{{ __('site.products') }}</a></div></div>
            <div><h2 class="mb-4 font-display font-bold">{{ __('site.contact') }}</h2><div class="grid gap-2 text-sm text-emerald-100"><span>Konya, Türkiye</span><a href="tel:+905528999908" dir="ltr">+90 552 899 99 08</a><a href="https://wa.me/905528999908" target="_blank" rel="noopener">WhatsApp</a></div></div>
        </div>
        <div class="border-t border-white/10 px-5 py-5 text-center text-sm text-emerald-200">© {{ date('Y') }} DE. {{ __('site.all_rights') }}</div>
    </footer>
</body>
</html>
