@php($scenarios = __('site.scenarios'))
<section class="relative px-5 de-section" aria-labelledby="scenarios-heading">
    <div class="de-container">
        <div class="de-reveal">
            <span class="de-eyebrow">{{ $scenarios['label'] }}</span>
            <h2 id="scenarios-heading" class="de-title">{{ $scenarios['title'] }}</h2>
            <p class="de-copy max-w-2xl">{{ $scenarios['text'] }}</p>
        </div>

        <div class="mt-10 grid gap-5 lg:grid-cols-3">
            @foreach($scenarios['items'] as $index => $scenario)
                <article class="de-card de-reveal flex flex-col p-6 sm:p-7">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-lg bg-[#EEF5F1] px-2.5 py-1 text-label font-semibold text-emerald-800 dark:bg-emerald-300/10 dark:text-emerald-200">{{ $scenario['tag'] }}</span>
                        <span class="font-display text-lg font-bold text-emerald-900/20 dark:text-emerald-100/20" aria-hidden="true">0{{ $index + 1 }}</span>
                    </div>
                    <h3 class="mt-5 font-display text-card font-semibold text-[#062f2b] dark:text-white">{{ $scenario['title'] }}</h3>
                    <ol class="mt-5 grid gap-3.5">
                        @foreach($scenario['steps'] as $stepIndex => $stepText)
                            <li class="flex items-start gap-3 text-small leading-7 text-[#4A5A54] dark:text-emerald-50/75">
                                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-emerald-700/10 text-label font-bold text-emerald-800 dark:bg-emerald-300/15 dark:text-emerald-200" aria-hidden="true">{{ $stepIndex + 1 }}</span>
                                <span>{{ $stepText }}</span>
                            </li>
                        @endforeach
                    </ol>
                </article>
            @endforeach
        </div>
    </div>
</section>
