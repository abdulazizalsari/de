@php
    $whatsapp = preg_replace('/\D/', '', $options['whatsapp'] ?? '');
    $phone = $options['phone'] ?? '';
    $social = ['whatsapp' => $whatsapp ? 'https://wa.me/'.$whatsapp : null];
    foreach (['instagram', 'facebook', 'linkedin', 'youtube'] as $network) {
        $social[$network] = $options[$network] ?? null;
    }
    $validLink = static fn ($url) => is_string($url) && str_starts_with($url, 'https://') && filter_var($url, FILTER_VALIDATE_URL);
    $footerPrograms = $products ?? \App\Models\Product::where('is_published', true)->orderBy('sort_order')->limit(3)->get();
@endphp
<footer class="de-footer" data-deep>
    <div class="de-container">
        <div class="de-footer-band">
            <h2 class="font-semibold">{{ __('site.growth_heading') }}</h2>
            <a href="{{ route('contact') }}" class="de-ghost">{{ __('site.request_consultation') }} <x-de-icon name="arrow" class="ms-3"/></a>
        </div>
        <div class="de-footer-grid">
            <div>
                <img src="{{ asset('images/de-logo.png') }}" alt="DE" class="h-16 mb-4 brightness-0 invert">
                <p>{{ __('site.footer_text') }}</p>
                <div class="flex gap-2 mt-5 flex-wrap">
                    @foreach($social as $name => $url)
                        @if($validLink($url))
                            <a class="de-social" href="{{ $url }}" aria-label="{{ $name === 'whatsapp' ? 'WhatsApp' : ucfirst($name) }}" rel="noopener" target="_blank"><x-de-icon :name="$name"/></a>
                        @endif
                    @endforeach
                </div>
            </div>
            <div>
                <h3>{{ __('site.company') }}</h3>
                @foreach($navigation as $label => [$route,$icon])
                    <a class="de-foot-link" href="{{ route($route) }}"><x-de-icon :name="$icon" />{{ __('site.'.$label) }}<x-de-icon name="arrow"/></a>
                @endforeach
            </div>
            <div>
                <h3>{{ __('site.products') }}</h3>
                @foreach($footerPrograms->take(3) as $item)
                    <a class="de-foot-link" href="{{ route('products.show', $item) }}">
                        <x-de-icon :name="match($item->slug){'accounting-crm'=>'ledger','store-chat'=>'chat',default=>'quote'}"/>{{ $item->localized('name') }}<x-de-icon name="arrow"/>
                    </a>
                @endforeach
            </div>
            <div>
                <h3>{{ __('site.contact') }}</h3>
                @if(!empty($options['location']))
                    <span class="de-foot-link"><x-de-icon name="location"/><bdi lang="en" dir="ltr">{{ $options['location'] }}</bdi></span>
                @endif
                @if($phone)
                    <a class="de-foot-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-de-icon name="phone"/><bdi dir="ltr">{{ $phone }}</bdi><x-de-icon name="arrow"/></a>
                @endif
                @if(!empty($options['email']))
                    <a class="de-foot-link" href="mailto:{{ $options['email'] }}"><x-de-icon name="mail"/>{{ $options['email'] }}<x-de-icon name="arrow"/></a>
                @endif
                @if($whatsapp)
                    <a class="de-foot-link" href="{{ $social['whatsapp'] }}"><x-de-icon name="whatsapp"/>WhatsApp<x-de-icon name="arrow"/></a>
                @endif
            </div>
        </div>
        <div class="de-legal">
            <span dir="ltr" lang="en">© {{ date('Y') }} Digital East — AI Sales &amp; Automation Solutions. All rights reserved.</span>
            @php
                $privacyUrl = $options['privacy_url_'.app()->getLocale()] ?? $options['privacy_url'] ?? null;
                $termsUrl = $options['terms_url_'.app()->getLocale()] ?? $options['terms_url'] ?? null;
            @endphp
            <a class="de-foot-link" href="{{ $validLink($privacyUrl) ? $privacyUrl : route('privacy') }}"><x-de-icon name="privacy"/>{{ __('site.privacy') }}<x-de-icon name="arrow"/></a>
            @if($validLink($termsUrl))
                <a class="de-foot-link" href="{{ $termsUrl }}"><x-de-icon name="terms"/>{{ __('site.terms') }}<x-de-icon name="arrow"/></a>
            @endif
        </div>
    </div>
</footer>
<button id="back-top" class="de-tool" aria-label="{{ __('site.up') }}" title="{{ __('site.up') }}" hidden><x-de-icon name="up"/></button>
