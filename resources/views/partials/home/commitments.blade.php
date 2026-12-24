@php($commit = __('site.commitments'))
<section class="de-commit relative px-5 de-section" aria-labelledby="commit-heading">
    <div class="de-container grid gap-5 lg:grid-cols-[.82fr_1.18fr]">
        <article class="de-commit-lead de-reveal relative isolate flex flex-col overflow-hidden rounded-[28px] p-7 text-white sm:p-9">
            <span class="de-eyebrow relative text-emerald-200">{{ $commit['label'] }}</span>
            <h2 id="commit-heading" class="relative mt-3 max-w-[15ch] font-display font-semibold text-white">{{ $commit['title'] }}</h2>
            <p class="relative mt-4 max-w-md text-body leading-8 text-emerald-50/75">{{ $commit['text'] }}</p>
            <a href="{{ route('contact') }}" class="relative mt-8 inline-flex min-h-12 w-fit items-center justify-center gap-2 rounded-xl bg-white px-6 text-small font-semibold text-[#064e3b] shadow-[0_12px_26px_-12px_rgba(0,0,0,.35)] transition-transform hover:-translate-y-0.5">
                {{ $commit['cta'] }}
                <x-de-icon name="arrow" class="size-4" />
            </a>
        </article>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($commit['items'] as $index => $item)
                <article class="de-card de-reveal flex flex-col p-6">
                    <div class="flex items-center justify-between gap-4">
                        <span class="de-commit-icon" aria-hidden="true"><x-de-icon :name="$item['icon']" class="size-5" /></span>
                        <span class="font-display text-label font-bold tracking-widest text-emerald-900/15 dark:text-emerald-100/15" aria-hidden="true">0{{ $index + 1 }}</span>
                    </div>
                    <h3 class="mt-5 font-display text-card font-semibold">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-small leading-7 text-[#4A5A54] dark:text-emerald-50/75">{{ $item['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
