@props([
    'tool',
])

@php
    $locale = app()->getLocale();
@endphp

<article class="group relative flex flex-col justify-between rounded-xl border border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b] p-5 hover:border-black/[0.20] dark:hover:border-white/[0.20] focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2 transition-colors duration-150">
    <div>
        <div class="flex items-center justify-between gap-3 mb-4">
            <div class="w-9 h-9 rounded-lg bg-[#f4f4f5] dark:bg-[#232325] text-[#525252] dark:text-[#a1a1a6] flex items-center justify-center group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-150 shrink-0">
                <x-icon :name="$tool->icon" class="w-4 h-4" />
            </div>

            <div class="flex items-center gap-2 min-w-0">
                @if($tool->isPopular)
                    <span class="font-mono text-[11px] text-blue-600 dark:text-blue-400 shrink-0">
                        {{ __('common.badges.popular') }}
                    </span>
                    <span class="text-[#d4d4d8] dark:text-[#3f3f46]" aria-hidden="true">·</span>
                @endif
                <span class="font-mono text-[11px] text-[#737373] dark:text-[#85858b] truncate">
                    {{ __('common.categories.' . $tool->category) }}
                </span>
            </div>
        </div>

        <h3 class="text-[15px] font-medium text-[#171717] dark:text-[#ededed] group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-150 leading-snug">
            <a href="{{ route('tools.show', ['locale' => $locale, 'slug' => $tool->slug]) }}" class="focus:outline-none">
                <span class="absolute inset-0" aria-hidden="true"></span>
                {{ $tool->getName() }}
            </a>
        </h3>

        <p class="mt-1.5 text-[13px] text-[#525252] dark:text-[#a1a1a6] line-clamp-2 leading-relaxed">
            {{ $tool->getDescription() }}
        </p>
    </div>

    <div class="mt-5 pt-3 border-t border-black/[0.06] dark:border-white/[0.06] flex items-center justify-between text-[12px]">
        <span class="inline-flex items-center gap-1.5 font-mono text-[11px] text-[#737373] dark:text-[#85858b]">
            <span class="w-1.5 h-1.5 rounded-full bg-[#16a34a] dark:bg-[#4cc38a]"></span>
            {{ __('common.badges.browser_based') }}
        </span>
        <span class="inline-flex items-center gap-1 font-medium text-[#525252] dark:text-[#a1a1a6] group-hover:text-[#171717] dark:group-hover:text-[#ededed] transition-colors duration-150">
            {{ __('common.actions.try_tool') }}
            <span aria-hidden="true">→</span>
        </span>
    </div>
</article>
