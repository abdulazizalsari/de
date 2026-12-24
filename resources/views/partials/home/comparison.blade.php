@php($compare = __('site.comparison'))
<section class="de-compare relative overflow-hidden px-5 de-section" aria-labelledby="compare-heading">
    <div class="pointer-events-none absolute -start-24 top-20 -z-10 size-72 rounded-full bg-emerald-300/15 blur-3xl"></div>
    <div class="de-container">
        <div class="de-reveal relative overflow-hidden rounded-[24px] bg-[#063f37] px-6 py-7 text-white shadow-[0_22px_50px_-24px_rgba(6,52,38,.45)] sm:px-9 sm:py-8">
            <span class="pointer-events-none absolute -end-16 -top-16 -z-0 size-52 rounded-full bg-emerald-300/15 blur-3xl" aria-hidden="true"></span>
            @if(filled($compare['label'] ?? null))
                <span class="de-eyebrow relative z-10 text-emerald-200">{{ $compare['label'] }}</span>
            @endif
            <h2 id="compare-heading" class="de-title relative z-10 !mt-0 !text-white">{{ $compare['title'] }}</h2>
            <div class="relative z-10 mt-4 flex items-center gap-2" aria-hidden="true">
                <span class="h-1 w-24 rounded-full bg-gradient-to-l from-emerald-300 via-teal-200 to-emerald-500/30 ltr:bg-gradient-to-r"></span>
                <span class="size-1.5 rounded-full bg-emerald-300"></span>
            </div>
            <p class="de-copy relative z-10 max-w-2xl !text-emerald-50/80">{{ $compare['text'] }}</p>
        </div>

        <div class="de-compare-grid relative mt-10 grid items-stretch gap-4 lg:grid-cols-2 lg:gap-6">
            <article class="de-reveal flex flex-col rounded-[28px] border border-emerald-950/10 bg-white/75 p-6 shadow-[0_18px_44px_-24px_rgba(6,52,38,.2)] backdrop-blur dark:border-white/10 dark:bg-white/[.04] sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="flex size-9 items-center justify-center rounded-full border border-emerald-950/10 bg-[#F3F6F5] text-label font-bold text-[#7C8B86] dark:border-white/10 dark:bg-white/5 dark:text-emerald-50/50" aria-hidden="true">×</span>
                    <span class="text-label font-bold uppercase tracking-[.12em] text-[#6b7f79] dark:text-emerald-50/60">{{ $compare['before_label'] }}</span>
                </div>
                <ul class="mt-7 grid gap-4">
                    @foreach($compare['before'] as $line)
                        <li class="flex items-start gap-3 text-body leading-8 text-[#4A5A54] dark:text-emerald-50/70">
                            <span class="mt-2.5 block size-1.5 shrink-0 rounded-full bg-[#9eb0aa] dark:bg-emerald-50/30" aria-hidden="true"></span>
                            <span>{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>

            <article class="de-reveal relative isolate flex flex-col overflow-hidden rounded-[28px] border border-emerald-300/20 bg-[#063f37] p-6 text-white shadow-[0_26px_58px_-22px_rgba(6,52,38,.45)] sm:p-8">
                <span class="pointer-events-none absolute -end-16 -top-20 -z-10 size-64 rounded-full bg-emerald-300/20 blur-3xl" aria-hidden="true"></span>
                <span class="pointer-events-none absolute -bottom-24 -start-12 -z-10 size-56 rounded-full bg-teal-400/15 blur-3xl" aria-hidden="true"></span>
                <div class="flex items-center gap-3">
                    <span class="flex size-9 items-center justify-center rounded-full bg-emerald-300/15 text-label font-bold text-emerald-200" aria-hidden="true">✓</span>
                    <span class="text-label font-bold uppercase tracking-[.12em] text-emerald-200">{{ $compare['after_label'] }}</span>
                </div>
                <ul class="mt-7 grid gap-4">
                    @foreach($compare['after'] as $line)
                        <li class="flex items-start gap-3 text-body leading-8 text-emerald-50/90">
                            <span class="mt-1.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-emerald-300/15 text-label font-bold text-emerald-200" aria-hidden="true">✓</span>
                            <span>{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>

            <span class="de-compare-arrow" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
        </div>

        <p class="mt-6 flex items-start gap-2 text-label leading-6 text-[#6b7f79] dark:text-emerald-50/60">
            <x-de-icon name="privacy" class="mt-0.5 size-4" />
            <span>{{ $compare['note'] }}</span>
        </p>
    </div>
</section>
