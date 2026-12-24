@php($integrations = __('site.integrations'))
<section class="relative px-5 de-section" aria-labelledby="integrations-heading">
    <div class="de-container">
        <div class="de-reveal">
            <span class="de-eyebrow">{{ $integrations['label'] }}</span>
            <h2 id="integrations-heading" class="de-title">{{ $integrations['title'] }}</h2>
            <p class="de-copy max-w-2xl">{{ $integrations['text'] }}</p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($integrations['items'] as $item)
                <article class="de-card de-reveal flex flex-col p-6 sm:p-7">
                    <div class="flex items-center gap-3.5">
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#EEF5F1] text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200" aria-hidden="true">
                            <x-de-icon :name="$item['icon']" class="size-5" />
                        </span>
                        <h3 class="font-display text-card font-semibold text-[#062f2b] dark:text-white">{{ $item['title'] }}</h3>
                    </div>
                    <p class="mt-4 text-small leading-7 text-[#4A5A54] dark:text-emerald-50/75">{{ $item['text'] }}</p>
                    <ul class="mt-5 flex flex-wrap gap-2 pt-2">
                        @foreach($item['tags'] as $tag)
                            <li class="rounded-lg border border-emerald-950/10 bg-[#F7FAF8] px-2.5 py-1 text-label font-medium text-[#365c50] dark:border-white/10 dark:bg-white/[.04] dark:text-emerald-100/80">{{ $tag }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>
