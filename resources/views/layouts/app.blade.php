@php
    $options = \App\Models\Setting::publicOptions();
    $navigation = [
        'home' => ['home', 'house'], 'services' => ['services.index', 'briefcase'],
        'products' => ['products.index', 'grid'], 'about' => ['about', 'users'], 'contact' => ['contact', 'mail'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" class="scroll-smooth" data-cursor="{{ $options['desktop_cursor'] ? 'on' : 'off' }}" data-touchfx="{{ $options['mobile_touchfx'] ? 'on' : 'off' }}">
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
    <link href="https://fonts.googleapis.com/css2?family=Readex+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(array_filter(['resources/css/app.css', 'resources/js/app.js',
        $options['desktop_cursor'] ? 'resources/js/cursor.js' : null,
        $options['mobile_touchfx'] ? 'resources/js/touchfx.js' : null]))
</head>
<body class="min-h-screen bg-[#f8fbfa] text-[#123b34] antialiased dark:bg-[#041f1c] dark:text-white">
    @include('partials.header')

    @if(session('success'))
        <div class="mx-auto mt-5 max-w-7xl px-5"><div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">{{ session('success') }}</div></div>
    @endif

    <main>@yield('content')</main>

    @include('partials.footer')
    @include('partials.whatsapp-widget')
</body>
</html>
