@php($engagement = __('site.engagement'))
<section class="relative px-5 de-section" aria-labelledby="engagement-heading">
    <div class="de-container">
        <div class="de-reveal">
            <span class="de-eyebrow">{{ $engagement['label'] }}</span>
            <h2 id="engagement-heading" class="de-title">{{ $engagement['title'] }}</h2>
            <p class="de-copy max-w-2xl">{{ $engagement['text'] }}</p>
        </div>

        <div class="mt-10 grid items-stretch gap-5 lg:grid-cols-3">
            @foreach($engagement['items'] as $plan)
                @php($isFeatured = !empty($plan['featured']))
                <article class="de-reveal flex flex-col rounded-[28px] p-6 sm:p-8 {{ $isFeatured ? 'border border-emerald-300/25 bg-[#063f37] text-white shadow-[0_26px_58px_-22px_rgba(6,52,38,.45)]' : 'de-card' }}">
                    <span class="self-start rounded-lg px-2.5 py-1 text-label font-semibold {{ $isFeatured ? 'bg-emerald-300/15 text-emerald-200' : 'bg-[#EEF5F1] text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200' }}">
                        {{ $plan['badge'] }}
                    </span>
                    <h3 class="mt-5 font-display text-card font-semibold {{ $isFeatured ? 'text-white' : 'text-[#062f2b] dark:text-white' }}">{{ $plan['title'] }}</h3>
                    <p class="mt-3 text-small leading-7 {{ $isFeatured ? 'text-emerald-50/75' : 'text-[#4A5A54] dark:text-emerald-50/75' }}">{{ $plan['text'] }}</p>

                    <ul class="mt-6 grid gap-3">
                        @foreach($plan['points'] as $point)
                            <li class="flex items-start gap-2.5 text-small leading-7 {{ $isFeatured ? 'text-emerald-50/90' : 'text-[#365c50] dark:text-emerald-50/80' }}">
                                <span class="mt-1 flex size-5 shrink-0 items-center justify-center rounded-full {{ $isFeatured ? 'bg-emerald-300/15 text-emerald-200' : 'bg-emerald-700/10 text-emerald-700 dark:bg-emerald-300/15 dark:text-emerald-300' }}" aria-hidden="true">
                                    <x-de-icon name="check" class="size-3.5" />
                                </span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-auto pt-8">
                        <a href="{{ route('contact') }}" class="inline-flex w-full items-center justify-center {{ $isFeatured ? 'rounded-xl bg-white px-5 py-3 text-small font-semibold text-[#064e3b] transition-transform hover:-translate-y-0.5' : 'de-ghost' }}">
                            {{ $engagement['cta'] }} <x-de-icon name="arrow" class="ms-2 size-4" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
