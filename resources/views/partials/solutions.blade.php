<section id="solutions" aria-labelledby="solution-heading" class="de-solutions relative isolate scroll-mt-16">
    <div class="de-container">
        <div class="text-center">
            <span class="de-offer inline-flex items-center gap-2 rounded-full px-4 py-1 text-label font-semibold">
                {{ __('site.what_we_do') }}
            </span>
            <h2 id="solution-heading" class="mt-3 text-balance font-semibold">{{ __('site.solutions_title') }}</h2>
            <p class="mx-auto mt-3 max-w-2xl text-small leading-8 text-[#365c50] dark:text-emerald-50/70">{{ __('site.solutions_text') }}</p>
        </div>
        <div class="de-offerings mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($services as $service)
                <x-glass-card :href="route('services.show', $service)" :featured="$loop->first">
                    <span class="de-art shrink-0" aria-hidden="true">
                        <x-solution-icon :name="$service->slug" />
                    </span>
                    <div class="min-w-0">
                        <h3 class="text-balance font-semibold">{{ $service->localized('title') }}</h3>
                        <p class="mt-1 text-small">{{ __('site.service_lines')[$service->slug] ?? $service->localized('summary') }}</p>
                    </div>
                </x-glass-card>
            @endforeach
            <x-glass-card :href="route('contact')" :featured="true">
                <span class="de-art shrink-0" aria-hidden="true">
                    <x-de-icon name="sliders" class="size-6" />
                </span>
                <div class="min-w-0">
                    <h3 class="text-balance font-semibold">{{ __('site.solutions_extra_card.title') }}</h3>
                    <p class="mt-1 text-small">{{ __('site.solutions_extra_card.text') }}</p>
                </div>
            </x-glass-card>
        </div>
        @if($statsEnabled && $stats->contains(fn ($item) => filled($item->value)))
            <dl class="de-metrics relative grid grid-cols-2 overflow-hidden text-center sm:grid-cols-4">
                @foreach($stats as $stat)
                    <div class="relative flex min-w-0 flex-col items-center">
                        <dt class="contents">
                            <x-metric-icon :name="$stat->icon" />
                            <span class="order-last">{{ $stat->localizedLabel() }}</span>
                        </dt>
                        <dd class="font-semibold text-white"><bdi>{{ filled($stat->value) ? $stat->localizedValue() : '—' }}</bdi></dd>
                    </div>
                @endforeach
            </dl>
        @endif
        <div class="de-growth relative mx-auto text-center backdrop-blur-xl">
            <h2 class="text-balance font-semibold">{{ __('site.growth_heading') }}</h2>
            <a href="{{ route('contact') }}" class="inline-flex min-h-12 items-center justify-center gap-3 rounded-full px-6 text-small font-semibold text-white">
                {{ __('site.request_consultation') }}
                <svg class="size-5 rtl:rotate-180" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h17m-7-7 7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>
