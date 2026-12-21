@props([
    'tool',
])

@php
    $locale = app()->getLocale();
@endphp

<article class="group relative flex flex-col justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-6 hover:border-slate-300 dark:hover:border-slate-700 focus-within:ring-2 focus-within:ring-indigo-600 focus-within:ring-offset-2 transition-colors duration-150">
    <div>
        <div class="flex items-center justify-between gap-2.5 mb-3 sm:mb-4">
            <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white dark:group-hover:bg-indigo-500 dark:group-hover:text-white transition-colors">
                <x-icon :name="$tool->icon" class="w-5 h-5" />
            </div>

            <div class="flex items-center gap-1.5 flex-wrap justify-end">
                <span class="inline-flex items-center rounded-md bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-[11px] sm:text-xs font-medium text-slate-600 dark:text-slate-400 capitalize">
                    {{ __('common.categories.' . $tool->category) }}
                </span>
                @if($tool->isPopular)
                    <span class="inline-flex items-center rounded-md bg-amber-50 dark:bg-amber-950/40 border border-amber-200/70 dark:border-amber-800/60 px-2 py-0.5 text-[10px] sm:text-[11px] font-medium text-amber-700 dark:text-amber-300">
                        {{ __('common.badges.popular') }}
                    </span>
                @endif
            </div>
        </div>

        <h3 class="text-base sm:text-lg font-semibold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
            <a href="{{ route('tools.show', ['locale' => $locale, 'slug' => $tool->slug]) }}" class="focus:outline-none">
                <span class="absolute inset-0" aria-hidden="true"></span>
                {{ $tool->getName() }}
            </a>
        </h3>

        <p class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
            {{ $tool->getDescription() }}
        </p>
    </div>

    <div class="mt-4 sm:mt-5 pt-3 sm:pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs font-semibold text-indigo-600 dark:text-indigo-400 group-hover:text-indigo-700 dark:group-hover:text-indigo-300">
        <span class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 font-normal">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            {{ __('common.badges.browser_based') }}
        </span>
        <span class="inline-flex items-center gap-1 font-semibold text-xs">
            {{ __('common.actions.try_tool') }}
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transform group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </span>
    </div>
</article>
