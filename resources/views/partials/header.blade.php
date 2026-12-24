<header class="de-header" id="top">
    <div class="de-progress" aria-hidden="true"></div>
    <div class="de-container">
        <div class="de-bar">
            <a class="de-logo" href="{{ route('home') }}" aria-label="{{ __('site.home') }}">
                <img src="{{ asset('images/de-logo.png') }}" alt="DE — AI Sales & Automation Solutions">
            </a>
            <nav class="de-nav" aria-label="{{ __('site.open_menu') }}">
                @foreach($navigation as $label => [$route, $icon])
                    <a href="{{ route($route) }}" @if(request()->routeIs($route, $label.'.*')) aria-current="page" @endif>
                        <x-de-icon :name="$icon" class="de-nav-icon" />{{ __('site.'.$label) }}
                    </a>
                @endforeach
            </nav>
            <div class="de-actions">
                @php($isArabic = app()->isLocale('ar'))
                <a class="de-lang" href="{{ route('language.switch', $isArabic ? 'en' : 'ar') }}" hreflang="{{ $isArabic ? 'en' : 'ar' }}" lang="{{ $isArabic ? 'en' : 'ar' }}" aria-label="{{ __('site.language') }}" title="{{ __('site.language') }}">
                    <span class="de-lang-chip {{ $isArabic ? 'is-active' : '' }}" aria-hidden="true">AR</span>
                    <span class="de-lang-chip {{ $isArabic ? '' : 'is-active' }}" aria-hidden="true">EN</span>
                </a>
                <button data-theme-toggle class="de-tool" aria-label="{{ __('site.theme') }}" title="{{ __('site.theme') }}">
                    <x-de-icon name="moon" class="dark:hidden" /><x-de-icon name="sun" class="hidden dark:block" />
                </button>
                <a href="{{ route('contact') }}" class="de-primary de-demo">{{ __('site.request_demo') }}<x-de-icon name="arrow" class="size-4" /></a>
                <button data-menu-toggle class="de-tool de-menu-button" aria-label="{{ __('site.open_menu') }}" aria-expanded="false" aria-controls="mobile-menu">
                    <x-de-icon name="menu" />
                </button>
            </div>
        </div>
    </div>
</header>
<dialog id="mobile-menu" aria-label="{{ __('site.open_menu') }}">
    <div class="de-drawer">
        <div class="flex items-center justify-between">
            <img class="h-12" src="{{ asset('images/de-logo.png') }}" alt="DE">
            <button class="de-tool" autofocus data-close aria-label="{{ __('site.close') }}"><x-de-icon name="close" /></button>
        </div>
        <nav>
            @foreach($navigation as $label => [$route, $icon])
                <a href="{{ route($route) }}" style="--i:{{ $loop->index }}" @if(request()->routeIs($route, $label.'.*')) aria-current="page" @endif>
                    <span><x-de-icon :name="$icon" class="size-6" /></span>{{ __('site.'.$label) }}
                </a>
            @endforeach
        </nav>
        <a href="{{ route('contact') }}" class="de-primary mt-auto">{{ __('site.request_demo') }} <x-de-icon name="arrow" class="ms-2"/></a>
    </div>
</dialog>
