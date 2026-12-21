<x-layouts.app
    :title="$locale === 'bn' ? 'ToolZeno — ১৪০+ ফ্রি, দ্রুত ও নিরাপদ অনলাইন টুলস' : 'ToolZeno — 140+ Free, Fast & Secure Online Tools'"
    :description="__('common.meta_description_default')"
    :schema="$schema ?? null"
>
    @php
        $totalToolsCount = $allTools->count();
        $formattedCount = $locale === 'bn'
            ? str_replace(['0','1','2','3','4','5','6','7','8','9'], ['০','১','২','৩','৪','৫','৬','৭','৮','৯'], (string) $totalToolsCount)
            : (string) $totalToolsCount;
    @endphp

    <!-- Asymmetric Split Hero -->
    <section class="border-b border-black/[0.08] dark:border-white/[0.08] bg-[#fafafa] dark:bg-[#141415]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Column: Copy & Search Trigger -->
                <div class="lg:col-span-6 tz-enter">
                    <div class="inline-flex items-center gap-2 text-[12px] font-mono text-[#525252] dark:text-[#a1a1a6] mb-5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#16a34a] dark:bg-[#4cc38a]"></span>
                        <span class="tabular-nums">{{ $formattedCount }}+ {{ $locale === 'bn' ? 'ব্রাউজার ইউটিলিটি · কোনো অ্যাকাউন্ট ছাড়াই' : 'browser utilities · local execution' }}</span>
                    </div>

                    <h1 class="text-[36px] sm:text-[48px] lg:text-[54px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.03em] leading-[1.08] max-w-xl">
                        {{ $locale === 'bn'
                            ? 'প্রতিদিনের কাজের ১৪০+ অনলাইন টুল, সরাসরি আপনার ব্রাউজারে'
                            : '140+ everyday utilities that run directly in your browser' }}
                    </h1>

                    <p class="mt-5 text-[16px] sm:text-[18px] text-[#525252] dark:text-[#a1a1a6] leading-[1.55] max-w-[34rem]">
                        {{ $locale === 'bn'
                            ? 'টেক্সট, কোড, ইমেজ, পিডিএফ এবং কনভার্টার টুলস—কোনো সাইন-আপ বা ফাইল আপলোড ছাড়াই তাৎক্ষণিক ফলাফল পান।'
                            : 'Format JSON, count words, convert files, and run calculations locally. No account, no uploads, no waiting.' }}
                    </p>

                    <!-- Command Search Trigger -->
                    <div x-data class="mt-8 max-w-md">
                        <button
                            type="button"
                            @click="$dispatch('open-search')"
                            onclick="window.dispatchEvent(new CustomEvent('open-search'))"
                            class="w-full h-12 px-3.5 flex items-center justify-between gap-3 rounded-[10px] bg-white dark:bg-[#19191b] border border-black/[0.12] dark:border-white/[0.12] hover:border-black/[0.24] dark:hover:border-white/[0.24] text-left transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                            aria-label="{{ __('common.nav.search_placeholder', ['count' => $formattedCount]) }}"
                        >
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 text-[#737373] dark:text-[#85858b] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                <span class="text-[14px] text-[#737373] dark:text-[#85858b] truncate">
                                    {{ $locale === 'bn' ? $formattedCount . '+ টুলস খুঁজুন' : 'Search ' . $formattedCount . '+ tools' }}
                                </span>
                            </span>
                            <kbd class="tz-kbd shrink-0">Ctrl K</kbd>
                        </button>
                    </div>

                    <!-- Primary & Secondary Actions -->
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('tools.index', ['locale' => $locale]) }}"
                            class="inline-flex items-center justify-center h-11 px-5 rounded-[10px] bg-[#171717] dark:bg-[#ededed] text-white dark:text-[#141415] text-[14px] font-medium hover:opacity-90 transition-opacity duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
                        >
                            {{ __('common.actions.view_all_tools') }}
                        </a>
                        <a
                            href="#categories"
                            class="inline-flex items-center justify-center h-11 px-5 rounded-[10px] bg-white dark:bg-[#19191b] border border-black/[0.10] dark:border-white/[0.10] text-[#171717] dark:text-[#ededed] text-[14px] font-medium hover:bg-[#f4f4f5] dark:hover:bg-[#232325] transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
                        >
                            {{ __('common.nav.categories') }}
                        </a>
                    </div>
                </div>

                <!-- Right Column: Interactive Live Workbench Moment -->
                <div class="lg:col-span-6 tz-enter" style="animation-delay: 60ms;">
                    <div
                        x-data="heroWorkbench()"
                        class="rounded-2xl bg-white dark:bg-[#19191b] border border-black/[0.10] dark:border-white/[0.10] shadow-[0_8px_28px_rgba(0,0,0,0.05)] dark:shadow-none overflow-hidden"
                    >
                        <!-- Workbench Top Bar -->
                        <div class="flex items-center justify-between gap-3 px-4 py-3 border-b border-black/[0.08] dark:border-white/[0.08] bg-[#f4f4f5]/60 dark:bg-[#232325]/60">
                            <div class="flex items-center gap-1" role="tablist" aria-label="Live tool preview">
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="mode === 'json'"
                                    @click="setMode('json')"
                                    class="h-7 px-2.5 rounded-md text-[12px] font-medium transition-colors duration-150 cursor-pointer"
                                    :class="mode === 'json' ? 'bg-white dark:bg-[#19191b] text-[#171717] dark:text-[#ededed] border border-black/[0.08] dark:border-white/[0.10]' : 'text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed]'"
                                >
                                    JSON
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="mode === 'words'"
                                    @click="setMode('words')"
                                    class="h-7 px-2.5 rounded-md text-[12px] font-medium transition-colors duration-150 cursor-pointer"
                                    :class="mode === 'words' ? 'bg-white dark:bg-[#19191b] text-[#171717] dark:text-[#ededed] border border-black/[0.08] dark:border-white/[0.10]' : 'text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed]'"
                                >
                                    {{ $locale === 'bn' ? 'শব্দ গণনা' : 'Word count' }}
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="mode === 'base64'"
                                    @click="setMode('base64')"
                                    class="h-7 px-2.5 rounded-md text-[12px] font-medium transition-colors duration-150 cursor-pointer"
                                    :class="mode === 'base64' ? 'bg-white dark:bg-[#19191b] text-[#171717] dark:text-[#ededed] border border-black/[0.08] dark:border-white/[0.10]' : 'text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed]'"
                                >
                                    Base64
                                </button>
                            </div>

                            <div class="inline-flex items-center gap-1.5 font-mono text-[11px] text-[#737373] dark:text-[#85858b] tabular-nums">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#16a34a] dark:bg-[#4cc38a]"></span>
                                <span>local · 0ms</span>
                            </div>
                        </div>

                        <!-- Workbench Body -->
                        <div class="p-4 space-y-3">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="hero-wb-input" class="text-[12px] font-medium text-[#737373] dark:text-[#85858b]">
                                        {{ $locale === 'bn' ? 'ইনপুট' : 'Input' }}
                                    </label>
                                    <span class="font-mono text-[11px] text-[#737373] dark:text-[#85858b] tabular-nums" x-text="input.length + ' chars'"></span>
                                </div>
                                <textarea
                                    id="hero-wb-input"
                                    x-model="input"
                                    rows="4"
                                    spellcheck="false"
                                    class="w-full rounded-lg bg-[#fafafa] dark:bg-[#141415] border border-black/[0.08] dark:border-white/[0.08] p-3 font-mono text-[12px] leading-relaxed text-[#171717] dark:text-[#ededed] focus:outline-none focus:border-blue-600 dark:focus:border-blue-500 resize-none"
                                ></textarea>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[12px] font-medium text-[#737373] dark:text-[#85858b]">
                                        {{ $locale === 'bn' ? 'ফলাফল' : 'Output' }}
                                    </span>
                                    <button
                                        type="button"
                                        @click="copyOutput()"
                                        class="text-[12px] font-medium text-blue-600 dark:text-blue-400 hover:underline cursor-pointer"
                                        x-text="copied ? '{{ $locale === 'bn' ? 'কপি হয়েছে' : 'Copied' }}' : '{{ $locale === 'bn' ? 'কপি করুন' : 'Copy' }}'"
                                    ></button>
                                </div>

                                <!-- Output for JSON & Base64 -->
                                <pre
                                    x-show="mode !== 'words'"
                                    class="w-full min-h-[108px] max-h-[156px] overflow-auto rounded-lg bg-[#141415] text-[#ededed] border border-black/[0.08] dark:border-white/[0.08] p-3 font-mono text-[12px] leading-relaxed whitespace-pre-wrap break-all"
                                    x-text="output"
                                ></pre>

                                <!-- Output for Word Count -->
                                <div
                                    x-show="mode === 'words'"
                                    x-cloak
                                    class="grid grid-cols-3 gap-2"
                                >
                                    <div class="rounded-lg bg-[#f4f4f5] dark:bg-[#232325] border border-black/[0.06] dark:border-white/[0.08] p-3">
                                        <div class="text-[11px] text-[#737373] dark:text-[#85858b]">{{ $locale === 'bn' ? 'শব্দ' : 'Words' }}</div>
                                        <div class="mt-1 font-mono text-[22px] font-medium text-blue-600 dark:text-blue-400 tabular-nums" x-text="wordStats.words"></div>
                                    </div>
                                    <div class="rounded-lg bg-[#f4f4f5] dark:bg-[#232325] border border-black/[0.06] dark:border-white/[0.08] p-3">
                                        <div class="text-[11px] text-[#737373] dark:text-[#85858b]">{{ $locale === 'bn' ? 'অক্ষর' : 'Chars' }}</div>
                                        <div class="mt-1 font-mono text-[22px] font-medium text-[#171717] dark:text-[#ededed] tabular-nums" x-text="wordStats.chars"></div>
                                    </div>
                                    <div class="rounded-lg bg-[#f4f4f5] dark:bg-[#232325] border border-black/[0.06] dark:border-white/[0.08] p-3">
                                        <div class="text-[11px] text-[#737373] dark:text-[#85858b]">{{ $locale === 'bn' ? 'সময়' : 'Read' }}</div>
                                        <div class="mt-1 font-mono text-[22px] font-medium text-[#171717] dark:text-[#ededed] tabular-nums" x-text="wordStats.read"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Workbench Footer -->
                        <div class="px-4 py-2.5 border-t border-black/[0.08] dark:border-white/[0.08] bg-[#fafafa] dark:bg-[#141415] flex items-center justify-between text-[12px] text-[#737373] dark:text-[#85858b]">
                            <span>{{ $locale === 'bn' ? 'আপনার ডেটা ব্রাউজারেই প্রসেস হয়' : 'Processed locally in browser memory' }}</span>
                            <a
                                :href="fullToolUrl"
                                class="font-medium text-[#171717] dark:text-[#ededed] hover:text-blue-600 dark:hover:text-blue-400 transition-colors"
                            >
                                {{ $locale === 'bn' ? 'পূর্ণ টুল খুলুন →' : 'Open full tool →' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Utilities -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="flex items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-[24px] sm:text-[28px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.02em] leading-tight">
                    {{ $locale === 'bn' ? 'নির্বাচিত টুলসমূহ' : 'Featured utilities' }}
                </h2>
                <p class="mt-1 text-[14px] text-[#525252] dark:text-[#a1a1a6]">
                    {{ $locale === 'bn' ? 'দ্রুত কাজের জন্য সবচেয়ে কার্যকরী টুলগুলো।' : 'Core tools ready to run immediately with zero setup.' }}
                </p>
            </div>
            <a
                href="{{ route('tools.index', ['locale' => $locale]) }}"
                class="text-[13px] font-medium text-blue-600 dark:text-blue-400 hover:underline shrink-0"
            >
                {{ __('common.actions.view_all_tools') }} →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($featuredTools as $tool)
                <x-tool-card :tool="$tool" />
            @endforeach
        </div>
    </section>

    <!-- Optional Ad Slot -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-ad-slot slot="homepage-mid" />
    </div>

    <!-- Categories Directory -->
    <section id="categories" class="border-y border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b] py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
                <div>
                    <h2 class="text-[24px] sm:text-[28px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.02em] leading-tight">
                        {{ $locale === 'bn' ? 'ক্যাটেগরি অনুযায়ী খুঁজুন' : 'Browse by category' }}
                    </h2>
                    <p class="mt-1 text-[14px] text-[#525252] dark:text-[#a1a1a6]">
                        {{ $locale === 'bn' ? 'টেক্সট, ডেভেলপার, ইমেজ, পিডিএফ ও ক্যালকুলেটর টুলস।' : 'Organized across text, developer, media, PDF, and calculation workflows.' }}
                    </p>
                </div>
                <span class="font-mono text-[12px] text-[#737373] dark:text-[#85858b] tabular-nums">
                    {{ count($categories) }} {{ $locale === 'bn' ? 'টি ক্যাটেগরি' : 'categories' }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($categories as $catKey => $catData)
                    @php
                        $catCount = $allTools->filter(fn($t) => $t->category === $catKey)->count();
                    @endphp
                    <a
                        href="{{ route('tools.category', ['locale' => $locale, 'category' => $catKey]) }}"
                        class="group flex items-start justify-between gap-4 p-4 rounded-xl bg-[#fafafa] dark:bg-[#141415] border border-black/[0.08] dark:border-white/[0.08] hover:border-black/[0.20] dark:hover:border-white/[0.20] transition-colors duration-150"
                    >
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-white dark:bg-[#19191b] border border-black/[0.06] dark:border-white/[0.08] text-[#525252] dark:text-[#a1a1a6] group-hover:text-blue-600 dark:group-hover:text-blue-400 flex items-center justify-center shrink-0 transition-colors duration-150">
                                <x-icon :name="$catData['icon']" class="w-4 h-4" />
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-[14px] font-medium text-[#171717] dark:text-[#ededed] group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-150 truncate">
                                    {{ __('common.categories.' . $catKey) }}
                                </h3>
                                <p class="mt-0.5 text-[12px] text-[#737373] dark:text-[#85858b] line-clamp-2 leading-relaxed">
                                    {{ __('common.category_descriptions.' . $catKey) }}
                                </p>
                            </div>
                        </div>
                        <span class="font-mono text-[12px] text-[#737373] dark:text-[#85858b] tabular-nums shrink-0 pt-0.5">
                            {{ $catCount }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Frequently Used Utilities -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="mb-6">
            <h2 class="text-[24px] sm:text-[28px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.02em] leading-tight">
                {{ $locale === 'bn' ? 'সবচেয়ে বেশি ব্যবহৃত টুলস' : 'Frequently used utilities' }}
            </h2>
            <p class="mt-1 text-[14px] text-[#525252] dark:text-[#a1a1a6]">
                {{ $locale === 'bn' ? 'প্রতিদিনের কাজের জন্য সবচেয়ে প্রয়োজনীয় ও কার্যকর টুলসমূহ।' : 'Reliable, instant tools used across everyday development and writing tasks.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($popularTools as $tool)
                <x-tool-card :tool="$tool" />
            @endforeach
        </div>
    </section>

    <!-- How It Works -->
    <section class="border-t border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b] py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-8">
                <h2 class="text-[24px] sm:text-[28px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.02em] leading-tight">
                    {{ $locale === 'bn' ? 'প্ল্যাটফর্মটি যেভাবে কাজ করে' : 'How it runs locally' }}
                </h2>
                <p class="mt-1 text-[14px] text-[#525252] dark:text-[#a1a1a6]">
                    {{ $locale === 'bn' ? 'কোনো সফটওয়্যার ইনস্টল বা অ্যাকাউন্ট খোলা ছাড়াই সরাসরি আপনার ব্রাউজারে কাজ করুন।' : 'Browser-first architecture built for speed and privacy.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-5 rounded-xl bg-[#fafafa] dark:bg-[#141415] border border-black/[0.08] dark:border-white/[0.08]">
                    <span class="font-mono text-[12px] text-[#737373] dark:text-[#85858b] tabular-nums">01</span>
                    <h3 class="mt-2 text-[15px] font-medium text-[#171717] dark:text-[#ededed]">
                        {{ $locale === 'bn' ? 'কোনো অ্যাকাউন্টের প্রয়োজন নেই' : 'No registration' }}
                    </h3>
                    <p class="mt-1.5 text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                        {{ $locale === 'bn' ? 'কোনো সাইন-আপ বা ব্যক্তিগত তথ্যের প্রয়োজন নেই। সরাসরি টুলটি ওপেন করে কাজ শুরু করুন।' : 'No signups, credit cards, or passwords. Open any tool and start immediately.' }}
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-[#fafafa] dark:bg-[#141415] border border-black/[0.08] dark:border-white/[0.08]">
                    <span class="font-mono text-[12px] text-[#737373] dark:text-[#85858b] tabular-nums">02</span>
                    <h3 class="mt-2 text-[15px] font-medium text-[#171717] dark:text-[#ededed]">
                        {{ $locale === 'bn' ? 'ব্রাউজারেই প্রসেসিং' : 'In-browser execution' }}
                    </h3>
                    <p class="mt-1.5 text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                        {{ $locale === 'bn' ? 'আপনার ফাইল ও লেখার হিসাব আধুনিক জাভাস্ক্রিপ্ট প্রযুক্তিতে ডিভাইসের মেমোরিতেই সম্পন্ন হয়।' : 'Calculations, formatting, and image conversions run directly in your browser memory.' }}
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-[#fafafa] dark:bg-[#141415] border border-black/[0.08] dark:border-white/[0.08]">
                    <span class="font-mono text-[12px] text-[#737373] dark:text-[#85858b] tabular-nums">03</span>
                    <h3 class="mt-2 text-[15px] font-medium text-[#171717] dark:text-[#ededed]">
                        {{ $locale === 'bn' ? 'ডেটা আপনার ডিভাইসেই থাকে' : 'Files stay on your device' }}
                    </h3>
                    <p class="mt-1.5 text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                        {{ $locale === 'bn' ? 'আপনার টেক্সট বা ছবি কখনোই কোনো সার্ভারে জমা হয় না। আপনার ডেটা আপনার ডিভাইসেই নিরাপদ।' : 'Client-side tools never upload your text or files to a remote server.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Hero Workbench Script -->
    <script>
        (function () {
            function registerHeroWorkbench() {
                if (!window.Alpine) {
                    document.addEventListener('alpine:init', registerHeroWorkbench, { once: true });
                    return;
                }

                const samples = {
                    json: '{"service":"toolzeno","runtime":"browser","tools":140,"uploads":false}',
                    words: 'ToolZeno runs 140+ developer, writing, and conversion utilities directly in your browser with zero sign-up.',
                    base64: 'ToolZeno — local browser utilities'
                };

                const toolUrls = {
                    json: @json(route('tools.show', ['locale' => $locale, 'slug' => 'json-formatter'])),
                    words: @json(route('tools.show', ['locale' => $locale, 'slug' => 'word-counter'])),
                    base64: @json(route('tools.show', ['locale' => $locale, 'slug' => 'base64-encoder-decoder']))
                };

                window.Alpine.data('heroWorkbench', () => ({
                    mode: 'json',
                    input: samples.json,
                    copied: false,

                    setMode(next) {
                        this.mode = next;
                        this.input = samples[next];
                        this.copied = false;
                    },

                    get fullToolUrl() {
                        return toolUrls[this.mode] || toolUrls.json;
                    },

                    get output() {
                        if (this.mode === 'json') {
                            try {
                                return JSON.stringify(JSON.parse(this.input), null, 2);
                            } catch (e) {
                                return 'Invalid JSON: ' + e.message;
                            }
                        }
                        if (this.mode === 'base64') {
                            try {
                                return btoa(unescape(encodeURIComponent(this.input)));
                            } catch (e) {
                                return 'Encoding error';
                            }
                        }
                        return '';
                    },

                    get wordStats() {
                        const trimmed = this.input.trim();
                        const words = trimmed ? trimmed.split(/\s+/).length : 0;
                        const chars = this.input.length;
                        const secs = Math.max(1, Math.ceil((words / 200) * 60));
                        return {
                            words,
                            chars,
                            read: words === 0 ? '0s' : (secs < 60 ? secs + 's' : Math.ceil(secs / 60) + 'm')
                        };
                    },

                    copyOutput() {
                        const text = this.mode === 'words'
                            ? `${this.wordStats.words} words, ${this.wordStats.chars} chars`
                            : this.output;
                        if (navigator.clipboard && text) {
                            navigator.clipboard.writeText(text).then(() => {
                                this.copied = true;
                                setTimeout(() => { this.copied = false; }, 1400);
                            });
                        }
                    }
                }));
            }

            if (window.Alpine) {
                registerHeroWorkbench();
            } else {
                document.addEventListener('alpine:init', registerHeroWorkbench, { once: true });
            }
        })();
    </script>
</x-layouts.app>
