@php
    $wa = config('whatsapp', []);
    $locale = app()->isLocale('ar') ? 'ar' : 'en';
    $localize = static function ($value) use ($locale): string {
        if (is_array($value)) {
            $value = $value[$locale] ?? $value[array_key_first($value)] ?? '';
        }

        return trim((string) $value);
    };

    $defaultNumber = preg_replace('/\D/', '', (string) ($options['whatsapp'] ?? ''));
    $showAvailability = (bool) ($wa['show_availability'] ?? true);
    $agents = [];

    foreach (($wa['agents'] ?? []) as $index => $agent) {
        $number = preg_replace('/\D/', '', (string) ($agent['number'] ?? ''));
        if ($number === '') {
            $number = $defaultNumber;
        }
        if ($number === '') {
            continue;
        }

        $name = $localize($agent['name'] ?? '') ?: 'WhatsApp';
        $greeting = $localize($agent['greeting'] ?? '');
        $agents[] = [
            'id' => preg_replace('/[^a-z0-9-_]/i', '', (string) ($agent['id'] ?? 'agent-'.$index)) ?: 'agent-'.$index,
            'name' => $name,
            'role' => $localize($agent['role'] ?? ''),
            'region' => $localize($agent['region'] ?? ''),
            'avatar' => !empty($agent['avatar']) ? (string) $agent['avatar'] : null,
            'initials' => mb_substr($localize($agent['initials'] ?? '') ?: $name, 0, 2),
            'availability' => $showAvailability ? $localize($agent['availability'] ?? '') : '',
            'url' => 'https://wa.me/'.$number.($greeting !== '' ? '?text='.rawurlencode($greeting) : ''),
        ];
    }

    $waLogo = 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z';
@endphp
@if(($wa['enabled'] ?? true) && count($agents))
<div class="de-wa" data-de-whatsapp data-position="{{ ($wa['position'] ?? 'end') === 'start' ? 'start' : 'end' }}" data-animations="{{ ($wa['animations'] ?? true) ? 'on' : 'off' }}" style="--wa-brand:{{ $wa['brand_color'] ?? '#059669' }};--wa-brand-dark:{{ $wa['brand_color_dark'] ?? '#047857' }}">
    <div id="de-wa-panel" class="de-wa-panel" role="dialog" aria-modal="false" aria-labelledby="de-wa-title" aria-describedby="de-wa-desc" aria-hidden="true" inert>
        <div class="de-wa-head">
            <span class="de-wa-head-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" focusable="false"><path d="{{ $waLogo }}"/></svg>
            </span>
            <div class="de-wa-head-text">
                <h2 id="de-wa-title" class="de-wa-title">{{ __('site.whatsapp_widget.title') }}</h2>
                <p id="de-wa-desc" class="de-wa-subtitle">{{ __('site.whatsapp_widget.subtitle') }}</p>
            </div>
            <button type="button" class="de-wa-close" data-wa-close aria-label="{{ __('site.whatsapp_widget.close') }}" title="{{ __('site.whatsapp_widget.close') }}">
                <x-de-icon name="close" class="size-4" />
            </button>
        </div>
        <div class="de-wa-list">
            @foreach($agents as $agent)
                <a class="de-wa-agent" href="{{ $agent['url'] }}" target="_blank" rel="noopener noreferrer" data-wa-agent
                   aria-label="{{ $agent['name'] }}@if($agent['role']) — {{ $agent['role'] }}@endif — {{ __('site.whatsapp_widget.new_tab') }}">
                    <span class="de-wa-avatar" aria-hidden="true">
                        @if($agent['avatar'])
                            <img src="{{ $agent['avatar'] }}" alt="" loading="lazy" width="46" height="46">
                        @else
                            <span class="de-wa-initials">{{ $agent['initials'] }}</span>
                        @endif
                        <i class="de-wa-status"></i>
                    </span>
                    <span class="de-wa-info">
                        <span class="de-wa-name">{{ $agent['name'] }}</span>
                        @if($agent['role'])
                            <span class="de-wa-role">{{ $agent['role'] }}</span>
                        @endif
                        @if($agent['region'] || $agent['availability'])
                            <span class="de-wa-meta">
                                @if($agent['region'])
                                    <span class="de-wa-region">{{ $agent['region'] }}</span>
                                @endif
                                @if($agent['availability'])
                                    <span class="de-wa-avail"><i aria-hidden="true"></i>{{ $agent['availability'] }}</span>
                                @endif
                            </span>
                        @endif
                    </span>
                    <span class="de-wa-go" aria-hidden="true"><x-de-icon name="arrow" class="size-4" /></span>
                </a>
            @endforeach
        </div>
        <div class="de-wa-foot">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true" focusable="false"><path d="{{ $waLogo }}"/></svg>
            <span>{{ __('site.whatsapp_widget.hint') }}</span>
        </div>
    </div>
    <button type="button" class="de-wa-btn" data-wa-toggle aria-expanded="false" aria-controls="de-wa-panel" aria-label="{{ __('site.whatsapp_widget.open') }}" title="{{ __('site.whatsapp_widget.open') }}">
        <span class="de-wa-glow" aria-hidden="true"></span>
        <span class="de-wa-ring" aria-hidden="true"></span>
        <span class="de-wa-sweep" aria-hidden="true"></span>
        <span class="de-wa-core" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="33" height="33" fill="currentColor" focusable="false"><path d="{{ $waLogo }}"/></svg>
            <i class="de-wa-shine"></i>
        </span>
        <span class="de-wa-dot" aria-hidden="true"></span>
    </button>
</div>
@endif
