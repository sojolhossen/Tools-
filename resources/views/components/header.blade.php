@php
    $locale = app()->getLocale();
    $targetLocale = $locale === 'en' ? 'bn' : 'en';
    $targetLanguageLabel = $locale === 'en' ? 'বাংলা' : 'English';

    $currentRouteName = Route::currentRouteName() ?? 'home';
    $currentParameters = Route::current() ? Route::current()->parameters() : [];
    $targetParameters = array_merge($currentParameters, ['locale' => $targetLocale]);
    try {
        $switchUrl = route($currentRouteName, $targetParameters);
    } catch (\Throwable $e) {
        $switchUrl = url('/' . $targetLocale);
    }

    $toolRegistry = app(\App\Support\Tools\ToolRegistry::class);
    $categories = $toolRegistry->getCategories();
@endphp

<header
    x-data="{
        mobileMenuOpen: false,
        catDropdownOpen: false,
        isDark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.isDark = !this.isDark;
            if (this.isDark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        }
    }"
    class="sticky top-0 z-40 bg-[#fafafa]/90 dark:bg-[#141415]/90 backdrop-blur-md border-b border-black/[0.08] dark:border-white/[0.08] transition-colors duration-150"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-14">
            <!-- Left: Brand + Quiet Nav -->
            <div class="flex items-center gap-8">
                <a href="{{ route('home', ['locale' => $locale]) }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 rounded-md p-0.5 transition-opacity duration-150 hover:opacity-80">
                    <x-logo size="md" />
                </a>

                <nav class="hidden md:flex items-center gap-1" aria-label="Main Navigation">
                    <a href="{{ route('home', ['locale' => $locale]) }}" class="h-8 px-3 inline-flex items-center text-[14px] font-medium rounded-lg transition-colors duration-150 {{ request()->routeIs('home') ? 'text-[#171717] dark:text-[#ededed] bg-black/[0.05] dark:bg-white/[0.08]' : 'text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] hover:bg-black/[0.04] dark:hover:bg-white/[0.05]' }}">
                        {{ __('common.nav.home') }}
                    </a>

                    <a href="{{ route('tools.index', ['locale' => $locale]) }}" class="h-8 px-3 inline-flex items-center text-[14px] font-medium rounded-lg transition-colors duration-150 {{ request()->routeIs('tools.index') ? 'text-[#171717] dark:text-[#ededed] bg-black/[0.05] dark:bg-white/[0.08]' : 'text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] hover:bg-black/[0.04] dark:hover:bg-white/[0.05]' }}">
                        {{ __('common.nav.tools') }}
                    </a>

                    <!-- Categories Dropdown -->
                    <div class="relative" @click.away="catDropdownOpen = false">
                        <button
                            type="button"
                            @click="catDropdownOpen = !catDropdownOpen"
                            :aria-expanded="catDropdownOpen"
                            class="h-8 px-3 inline-flex items-center gap-1.5 text-[14px] font-medium rounded-lg text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] hover:bg-black/[0.04] dark:hover:bg-white/[0.05] transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                        >
                            <span>{{ __('common.nav.categories') }}</span>
                            <svg class="w-3.5 h-3.5 text-[#737373] dark:text-[#85858b] transition-transform duration-150" :class="catDropdownOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div
                            x-show="catDropdownOpen"
                            x-transition:enter="transition-[opacity,transform] ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition-[opacity,transform] ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="absolute left-0 mt-2 w-60 rounded-xl bg-white dark:bg-[#19191b] p-1.5 shadow-[0_8px_24px_rgba(0,0,0,0.08)] dark:shadow-none border border-black/[0.08] dark:border-white/[0.08] z-50 max-h-[70vh] overflow-y-auto"
                            x-cloak
                        >
                            @foreach($categories as $catKey => $catData)
                                <a
                                    href="{{ route('tools.category', ['locale' => $locale, 'category' => $catKey]) }}"
                                    class="flex items-center gap-2.5 h-8 px-2.5 text-[13px] font-medium rounded-lg text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] hover:bg-[#f4f4f5] dark:hover:bg-[#232325] transition-colors duration-150"
                                    @click="catDropdownOpen = false"
                                >
                                    <span class="w-4 h-4 flex items-center justify-center shrink-0 text-[#737373] dark:text-[#85858b]">
                                        <x-icon :name="$catData['icon']" class="w-4 h-4" />
                                    </span>
                                    <span class="truncate">{{ __('common.categories.' . $catKey) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Right: Quiet Controls -->
            <div class="flex items-center gap-2">
                <!-- Search Trigger (Desktop) -->
                <button
                    type="button"
                    @click="$dispatch('open-search')"
                    class="hidden sm:inline-flex items-center gap-3 h-8 px-2.5 text-[13px] text-[#737373] dark:text-[#85858b] bg-white dark:bg-[#19191b] hover:text-[#171717] dark:hover:text-[#ededed] rounded-lg border border-black/[0.08] dark:border-white/[0.08] transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                    aria-label="{{ __('common.nav.search_shortcut') }}"
                >
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <span>{{ __('common.actions.search') }}</span>
                    <kbd class="tz-kbd">Ctrl K</kbd>
                </button>

                <!-- Search Icon (Mobile) -->
                <button
                    type="button"
                    @click="$dispatch('open-search')"
                    class="sm:hidden inline-flex items-center justify-center w-8 h-8 text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] rounded-lg hover:bg-black/[0.04] dark:hover:bg-white/[0.06] transition-colors duration-150"
                    aria-label="{{ __('common.actions.search') }}"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </button>

                <!-- Language Switcher -->
                <a
                    href="{{ $switchUrl }}"
                    class="inline-flex items-center gap-1.5 h-8 px-2.5 text-[13px] font-medium rounded-lg border border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b] text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] hover:bg-[#f4f4f5] dark:hover:bg-[#232325] transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600"
                    title="{{ $locale === 'en' ? 'বাংলা ভাষায় পরিবর্তন করুন' : 'Switch to English' }}"
                    aria-label="{{ __('common.nav.language') }}: {{ $targetLanguageLabel }}"
                >
                    <span>{{ $targetLanguageLabel }}</span>
                </a>

                <!-- Theme Switcher -->
                <button
                    type="button"
                    @click="toggleTheme()"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b] text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] hover:bg-[#f4f4f5] dark:hover:bg-[#232325] transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                    :aria-label="isDark ? '{{ __('common.nav.light_mode') }}' : '{{ __('common.nav.dark_mode') }}'"
                    :title="isDark ? '{{ __('common.nav.light_mode') }}' : '{{ __('common.nav.dark_mode') }}'"
                >
                    <svg x-show="isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <svg x-show="!isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </button>

                <!-- Mobile Menu Toggle -->
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen"
                    class="md:hidden inline-flex items-center justify-center w-8 h-8 text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] rounded-lg hover:bg-black/[0.04] dark:hover:bg-white/[0.06] focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 transition-colors duration-150"
                    aria-label="{{ __('common.nav.open_menu') }}"
                >
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileMenuOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div
        x-show="mobileMenuOpen"
        x-transition:enter="transition-[opacity,transform] ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition-[opacity,transform] ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="md:hidden border-b border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b] px-4 py-4 space-y-4"
        x-cloak
    >
        <div class="space-y-1">
            <a href="{{ route('home', ['locale' => $locale]) }}" class="flex items-center h-9 px-3 rounded-lg text-[14px] font-medium {{ request()->routeIs('home') ? 'bg-[#f4f4f5] dark:bg-[#232325] text-[#171717] dark:text-[#ededed]' : 'text-[#525252] dark:text-[#a1a1a6]' }}">
                {{ __('common.nav.home') }}
            </a>
            <a href="{{ route('tools.index', ['locale' => $locale]) }}" class="flex items-center h-9 px-3 rounded-lg text-[14px] font-medium {{ request()->routeIs('tools.index') ? 'bg-[#f4f4f5] dark:bg-[#232325] text-[#171717] dark:text-[#ededed]' : 'text-[#525252] dark:text-[#a1a1a6]' }}">
                {{ __('common.nav.tools') }}
            </a>
        </div>

        <div class="pt-3 border-t border-black/[0.08] dark:border-white/[0.08]">
            <span class="block px-3 text-[12px] font-medium text-[#737373] dark:text-[#85858b] mb-2">
                {{ __('common.nav.categories') }}
            </span>
            <div class="grid grid-cols-2 gap-1">
                @foreach($categories as $catKey => $catData)
                    <a
                        href="{{ route('tools.category', ['locale' => $locale, 'category' => $catKey]) }}"
                        class="flex items-center gap-2 h-8 px-2.5 text-[13px] rounded-lg text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] hover:bg-[#f4f4f5] dark:hover:bg-[#232325]"
                    >
                        <x-icon :name="$catData['icon']" class="w-3.5 h-3.5 text-[#737373] dark:text-[#85858b] shrink-0" />
                        <span class="truncate">{{ __('common.categories.' . $catKey) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
