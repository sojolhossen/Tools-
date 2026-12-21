@php
    $locale = app()->getLocale();
    $toolRegistry = app(\App\Support\Tools\ToolRegistry::class);
    $toolsList = $toolRegistry->active()->map(function ($tool) use ($locale) {
        return [
            'slug' => $tool->slug,
            'name' => $tool->getName(),
            'description' => $tool->getDescription(),
            'category' => __('common.categories.' . $tool->category),
            'url' => route('tools.show', ['locale' => $locale, 'slug' => $tool->slug]),
            'tags' => implode(' ', $tool->tags),
        ];
    })->values();
@endphp

<div
    x-data="{
        open: false,
        query: '',
        tools: {{ Js::from($toolsList) }},
        get filteredTools() {
            if (!this.query.trim()) return this.tools;
            const q = this.query.toLowerCase().trim();
            return this.tools.filter(t =>
                t.name.toLowerCase().includes(q) ||
                t.description.toLowerCase().includes(q) ||
                t.category.toLowerCase().includes(q) ||
                t.tags.toLowerCase().includes(q)
            );
        }
    }"
    @keydown.window="(($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === 'k') ? ($event.preventDefault(), open = true, $nextTick(() => { if ($refs.searchInput) $refs.searchInput.focus(); })) : null"
    @open-search.window="open = true; query = ''; $nextTick(() => { if ($refs.searchInput) $refs.searchInput.focus(); })"
    class="relative z-50"
    role="dialog"
    aria-modal="true"
    aria-label="{{ __('common.search.title') }}"
>
    <!-- Backdrop -->
    <div
        x-show="open"
        x-transition:enter="ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-120"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 z-50 bg-black/50 backdrop-blur-[2px] transition-opacity"
        x-cloak
    ></div>

    <!-- Modal Dialog -->
    <div
        x-show="open"
        x-transition:enter="transition-[opacity,transform] ease-out duration-180"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition-[opacity,transform] ease-in duration-120"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20 flex items-start justify-center pt-12 sm:pt-20"
        x-cloak
    >
        <div class="w-full max-w-xl divide-y divide-black/[0.08] dark:divide-white/[0.08] overflow-hidden rounded-2xl bg-white dark:bg-[#19191b] shadow-[0_16px_48px_rgba(0,0,0,0.16)] dark:shadow-none border border-black/[0.08] dark:border-white/[0.08]">
            <!-- Search Input -->
            <div class="relative flex items-center px-4">
                <svg class="pointer-events-none w-4 h-4 text-[#737373] dark:text-[#85858b] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    type="text"
                    x-model="query"
                    x-ref="searchInput"
                    class="h-12 w-full border-0 bg-transparent pl-3 pr-3 text-[#171717] dark:text-[#ededed] placeholder:text-[#737373] dark:placeholder:text-[#85858b] focus:ring-0 text-[14px] focus:outline-none"
                    placeholder="{{ __('common.actions.search') }}"
                    @keydown.escape.window="open = false"
                >
                <button
                    type="button"
                    @click="open = false"
                    class="rounded-md p-1 text-[#737373] hover:text-[#171717] dark:hover:text-[#ededed] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 transition-colors shrink-0 cursor-pointer"
                    aria-label="{{ __('common.actions.close') }}"
                >
                    <svg class="w-4 h-4 sm:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                    <kbd class="hidden sm:inline-flex tz-kbd">ESC</kbd>
                </button>
            </div>

            <!-- Results List -->
            <ul class="max-h-96 scroll-py-2 overflow-y-auto p-2 text-[14px]" role="listbox">
                <template x-for="tool in filteredTools" :key="tool.slug">
                    <li class="rounded-lg hover:bg-[#f4f4f5] dark:hover:bg-[#232325] transition-colors duration-150">
                        <a :href="tool.url" class="flex items-center justify-between gap-4 px-3 py-2.5">
                            <div class="min-w-0">
                                <div class="font-medium text-[#171717] dark:text-[#ededed] truncate" x-text="tool.name"></div>
                                <div class="text-[12px] text-[#737373] dark:text-[#85858b] mt-0.5 truncate" x-text="tool.description"></div>
                            </div>
                            <span class="shrink-0 font-mono text-[11px] text-[#737373] dark:text-[#85858b]" x-text="tool.category"></span>
                        </a>
                    </li>
                </template>

                <div x-show="filteredTools.length === 0" class="py-10 text-center text-[13px] text-[#737373] dark:text-[#85858b]">
                    {{ __('common.search.no_results') }}
                </div>
            </ul>
        </div>
    </div>
</div>
