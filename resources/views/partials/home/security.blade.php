@php($security = __('site.security'))
<section class="relative px-5 de-section" aria-labelledby="security-heading">
    <div class="de-container">
        <div class="de-reveal">
            <span class="de-eyebrow">{{ $security['label'] }}</span>
            <h2 id="security-heading" class="de-title">{{ $security['title'] }}</h2>
            <p class="de-copy max-w-2xl">{{ $security['text'] }}</p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2">
            @foreach($security['items'] as $item)
                <article class="de-card de-reveal flex items-start gap-4 p-6 sm:p-7">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[#EEF5F1] text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200" aria-hidden="true">
                        <x-de-icon :name="$item['icon']" class="size-5" />
                    </span>
                    <div>
                        <h3 class="font-display text-card font-semibold text-[#062f2b] dark:text-white">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-small leading-7 text-[#4A5A54] dark:text-emerald-50/75">{{ $item['text'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
