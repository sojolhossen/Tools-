<x-layouts.app
    :title="__('common.nav.tools')"
    :description="__('common.meta_description_default')"
>
    @php
        $totalToolsCount = $allTools->count();
        $formattedCount = $locale === 'bn'
            ? str_replace(['0','1','2','3','4','5','6','7','8','9'], ['০','১','২','৩','৪','৫','৬','৭','৮','৯'], (string) $totalToolsCount)
            : (string) $totalToolsCount;
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Breadcrumbs -->
        <x-breadcrumbs :items="[
            __('common.nav.tools') => null,
        ]" />

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div class="max-w-2xl">
                <h1 class="text-[28px] sm:text-[36px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.02em] leading-[1.15]">
                    {{ __('common.nav.tools') }}
                </h1>
                <p class="mt-2 text-[15px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                    {{ $locale === 'bn'
                        ? 'আমাদের সকল ব্রাউজার-ভিত্তিক টুলসের সম্পূর্ণ ডিরেক্টরি। কোনো রেজিস্ট্রেশন ছাড়াই ব্যবহার করুন।'
                        : 'Complete catalog of browser-based utilities for text, calculations, developer formatting, and media.' }}
                </p>
            </div>
            <span class="font-mono text-[12px] text-[#737373] dark:text-[#85858b] tabular-nums shrink-0">
                {{ $tools->count() }} / {{ $totalToolsCount }} {{ $locale === 'bn' ? 'টি টুল' : 'tools' }}
            </span>
        </div>

        <!-- Filter & Search Panel -->
        <div class="mb-8 p-4 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08] space-y-4">
            <form method="GET" action="{{ route('tools.index', ['locale' => $locale]) }}" class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-grow">
                    <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[#737373] dark:text-[#85858b]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        type="text"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="{{ $locale === 'bn' ? $formattedCount . '+ টুলস খুঁজুন' : 'Search ' . $formattedCount . '+ tools' }}"
                        class="w-full h-10 pl-9 pr-3 text-[14px] rounded-lg border border-black/[0.10] dark:border-white/[0.10] bg-[#fafafa] dark:bg-[#141415] text-[#171717] dark:text-[#ededed] placeholder:text-[#737373] dark:placeholder:text-[#85858b] focus:bg-white dark:focus:bg-[#19191b] focus:outline-none focus:border-blue-600 dark:focus:border-blue-500 transition-colors"
                    >
                </div>

                <input type="hidden" name="category" value="{{ $currentCategory }}">

                <button
                    type="submit"
                    class="h-10 px-4 bg-[#171717] dark:bg-[#ededed] text-white dark:text-[#141415] text-[13px] font-medium rounded-lg hover:opacity-90 transition-opacity focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                >
                    {{ __('common.actions.search') }}
                </button>

                @if($searchQuery || $currentCategory !== 'all')
                    <a
                        href="{{ route('tools.index', ['locale' => $locale]) }}"
                        class="h-10 px-4 inline-flex items-center justify-center bg-[#f4f4f5] dark:bg-[#232325] text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] text-[13px] font-medium rounded-lg transition-colors"
                    >
                        {{ __('common.actions.clear') }}
                    </a>
                @endif
            </form>

            <!-- Category Filter Chips -->
            @php
                $mobileLimit = 9;
                $totalCategories = count($categories);
                $remainingCount = max(0, $totalCategories - $mobileLimit);
                $categoryKeys = array_keys($categories);
                $isCurrentInOverflow = in_array($currentCategory, array_slice($categoryKeys, $mobileLimit));
                $catIndex = 0;
            @endphp
            <div
                x-data="{
                    expanded: {{ $isCurrentInOverflow ? 'true' : 'false' }},
                    isMobile: window.innerWidth < 640,
                    init() {
                        const check = () => { this.isMobile = window.innerWidth < 640; };
                        window.addEventListener('resize', check);
                    }
                }"
            >
                <div class="grid grid-cols-2 gap-1.5 sm:flex sm:flex-wrap sm:items-center sm:gap-1.5">
                    <a
                        href="{{ route('tools.index', ['locale' => $locale, 'q' => $searchQuery, 'category' => 'all']) }}"
                        class="flex sm:inline-flex items-center justify-between sm:justify-start gap-2 h-8 px-2.5 rounded-lg text-[12px] font-medium transition-colors duration-150 min-w-0 {{ $currentCategory === 'all' ? 'bg-[#171717] dark:bg-[#ededed] text-white dark:text-[#141415]' : 'bg-[#f4f4f5] dark:bg-[#232325] text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed]' }}"
                    >
                        <span class="truncate">{{ __('common.categories.all') }}</span>
                        <span class="font-mono text-[11px] opacity-70 tabular-nums">{{ $allTools->count() }}</span>
                    </a>

                    @foreach($categories as $catKey => $catData)
                        @php
                            $catCount = isset($allTools) ? $allTools->where('category', $catKey)->count() : null;
                            $isMobileHidden = $catIndex >= $mobileLimit;
                            $catIndex++;
                        @endphp
                        <a
                            href="{{ route('tools.index', ['locale' => $locale, 'q' => $searchQuery, 'category' => $catKey]) }}"
                            @if($isMobileHidden)
                                x-show="!isMobile || expanded"
                                x-cloak
                            @endif
                            class="flex sm:inline-flex items-center justify-between sm:justify-start gap-2 h-8 px-2.5 rounded-lg text-[12px] font-medium transition-colors duration-150 min-w-0 {{ $currentCategory === $catKey ? 'bg-[#171717] dark:bg-[#ededed] text-white dark:text-[#141415]' : 'bg-[#f4f4f5] dark:bg-[#232325] text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed]' }}"
                        >
                            <span class="truncate">{{ __('common.categories.' . $catKey) }}</span>
                            @if($catCount !== null)
                                <span class="font-mono text-[11px] opacity-70 tabular-nums shrink-0">{{ $catCount }}</span>
                            @endif
                        </a>
                    @endforeach

                    @if($remainingCount > 0)
                        <button
                            type="button"
                            @click="expanded = !expanded"
                            class="sm:hidden flex items-center justify-center gap-1 h-8 px-2.5 rounded-lg border border-black/[0.10] dark:border-white/[0.10] text-[12px] font-medium text-[#171717] dark:text-[#ededed] cursor-pointer"
                        >
                            <span x-text="expanded ? '{{ $locale === 'bn' ? 'কম দেখুন' : 'Show less' }}' : '+{{ $remainingCount }} {{ $locale === 'bn' ? 'আরো' : 'more' }}'">
                                +{{ $remainingCount }} {{ $locale === 'bn' ? 'আরো' : 'more' }}
                            </span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tool Cards Grid -->
        @if($tools->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($tools as $tool)
                    <x-tool-card :tool="$tool" />
                @endforeach
            </div>
        @else
            <div class="p-12 text-center rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08]">
                <h3 class="text-[16px] font-medium text-[#171717] dark:text-[#ededed] mb-1">
                    {{ __('common.search.no_results') }}
                </h3>
                <p class="text-[14px] text-[#525252] dark:text-[#a1a1a6] max-w-sm mx-auto mb-6">
                    {{ $locale === 'bn' ? 'অন্য কোনো শব্দ দিয়ে অনুসন্ধান করুন অথবা সকল ক্যাটেগরি নির্বাচন করুন।' : 'Try adjusting your search terms or clearing the active category filter.' }}
                </p>
                <a
                    href="{{ route('tools.index', ['locale' => $locale]) }}"
                    class="inline-flex items-center h-9 px-4 bg-[#171717] dark:bg-[#ededed] text-white dark:text-[#141415] text-[13px] font-medium rounded-lg hover:opacity-90 transition-opacity"
                >
                    {{ __('common.actions.view_all_tools') }}
                </a>
            </div>
        @endif
    </div>
</x-layouts.app>
