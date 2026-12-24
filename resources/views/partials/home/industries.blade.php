@php($industries = __('site.industries'))
<section class="de-industries relative px-5 de-section" aria-labelledby="industries-heading">
    <div class="de-container">
        <div class="flex flex-wrap items-end justify-between gap-6 de-reveal">
            <div class="max-w-2xl">
                <span class="de-eyebrow">{{ $industries['label'] }}</span>
                <h2 id="industries-heading" class="de-title">{{ $industries['title'] }}</h2>
                <p class="de-copy">{{ $industries['text'] }}</p>
            </div>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($industries['items'] as $index => $item)
                @php($industryService = isset($services) ? $services->firstWhere('slug', $item['service'] ?? '') : null)
                <article class="de-industry de-card de-reveal group relative flex flex-col overflow-hidden p-6 sm:p-7">
                    <div class="flex items-center justify-between gap-4">
                        <span class="de-industry-icon" aria-hidden="true"><x-de-icon :name="$item['icon']" class="size-6" /></span>
                        <span class="font-display text-2xl font-bold tracking-tight text-emerald-900/10 dark:text-emerald-100/10" aria-hidden="true">0{{ $index + 1 }}</span>
                    </div>
                    <h3 class="mt-5 font-display font-semibold">{{ $item['title'] }}</h3>
                    <p class="mt-2.5 text-small leading-8 text-[#4A5A54] dark:text-emerald-50/75">{{ $item['text'] }}</p>
                    @if($industryService)
                        <a href="{{ route('services.show', $industryService) }}" class="mt-auto flex flex-col gap-1 pt-6">
                            <span class="text-label font-medium text-[#6b7f79] dark:text-emerald-50/55">{{ $industries['service'] }}</span>
                            <span class="inline-flex items-center gap-1.5 text-small font-semibold text-emerald-700 dark:text-emerald-300">{{ $industryService->localized('title') }} <x-de-icon name="arrow" class="size-4 rtl:rotate-180" /></span>
                        </a>
                    @endif
                </article>
            @endforeach
        </div>

        <p class="mt-7 flex items-start gap-2 text-label leading-6 text-[#6b7f79] dark:text-emerald-50/60">
            <x-de-icon name="privacy" class="mt-0.5 size-4" />
            <span>{{ $industries['note'] }}</span>
        </p>
    </div>
</section>
