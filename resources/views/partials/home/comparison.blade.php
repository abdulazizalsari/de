@php($compare = __('site.comparison'))
<section class="de-compare relative overflow-hidden px-5 de-section" aria-labelledby="compare-heading">
    <div class="pointer-events-none absolute -start-24 top-20 -z-10 size-72 rounded-full bg-emerald-300/15 blur-3xl"></div>
    <div class="de-container">
        <div class="max-w-2xl de-reveal">
            <span class="de-eyebrow">{{ $compare['label'] }}</span>
            <h2 id="compare-heading" class="de-title">{{ $compare['title'] }}</h2>
            <p class="de-copy">{{ $compare['text'] }}</p>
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
