@php
    $locale = app()->getLocale();
    $targetLocale = $locale === 'en' ? 'bn' : 'en';
    $targetLanguageLabel = $locale === 'en' ? 'বাংলা সংস্করণ' : 'English Version';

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
    $activeTools = $toolRegistry->active()->take(6);
@endphp

<footer class="mt-20 border-t border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b] transition-colors duration-150" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Footer</h2>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-12">
            <!-- Brand Column -->
            <div class="lg:col-span-2 space-y-4">
                <a href="{{ route('home', ['locale' => $locale]) }}" class="inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 rounded-md p-0.5 transition-opacity duration-150 hover:opacity-80">
                    <x-logo size="md" />
                </a>

                <p class="text-[14px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed max-w-sm">
                    {{ __('common.footer.about_text') }}
                </p>

                <div class="inline-flex items-center gap-2 text-[12px] font-mono text-[#525252] dark:text-[#a1a1a6] bg-[#f4f4f5] dark:bg-[#232325] border border-black/[0.06] dark:border-white/[0.08] rounded-md px-2.5 py-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#16a34a] dark:bg-[#4cc38a] shrink-0"></span>
                    <span>{{ __('common.footer.no_account_required') }}</span>
                </div>
            </div>

            <!-- Categories Column -->
            <div>
                <h3 class="text-[13px] font-medium text-[#171717] dark:text-[#ededed] mb-3">
                    {{ __('common.footer.categories_title') }}
                </h3>
                <ul class="space-y-2 text-[13px]">
                    @foreach($categories as $catKey => $catData)
                        <li>
                            <a href="{{ route('tools.category', ['locale' => $locale, 'category' => $catKey]) }}" class="text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                                {{ __('common.categories.' . $catKey) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Featured Tools Column -->
            <div>
                <h3 class="text-[13px] font-medium text-[#171717] dark:text-[#ededed] mb-3">
                    {{ __('common.nav.tools') }}
                </h3>
                <ul class="space-y-2 text-[13px]">
                    @foreach($activeTools as $t)
                        <li>
                            <a href="{{ route('tools.show', ['locale' => $locale, 'slug' => $t->slug]) }}" class="text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                                {{ $t->getName() }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Legal & Information Column -->
            <div>
                <h3 class="text-[13px] font-medium text-[#171717] dark:text-[#ededed] mb-3">
                    {{ __('common.footer.legal_title') }}
                </h3>
                <ul class="space-y-2 text-[13px]">
                    <li>
                        <a href="{{ route('pages.about', ['locale' => $locale]) }}" class="text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                            {{ __('common.footer.about') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pages.contact', ['locale' => $locale]) }}" class="text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                            {{ __('common.footer.contact') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pages.privacy', ['locale' => $locale]) }}" class="text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                            {{ __('common.footer.privacy') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pages.terms', ['locale' => $locale]) }}" class="text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                            {{ __('common.footer.terms') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pages.disclaimer', ['locale' => $locale]) }}" class="text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                            {{ __('common.footer.disclaimer') }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-6 border-t border-black/[0.08] dark:border-white/[0.08] flex flex-col sm:flex-row items-center justify-between gap-4 text-[12px] text-[#737373] dark:text-[#85858b]">
            <p class="tabular-nums">
                &copy; {{ date('Y') }} {{ config('app.name', 'ToolZeno') }}
            </p>

            <div class="flex items-center gap-4">
                <a href="{{ $switchUrl }}" class="text-[#525252] dark:text-[#a1a1a6] hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                    {{ $targetLanguageLabel }}
                </a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('sitemap') }}" class="font-mono hover:text-[#171717] dark:hover:text-[#ededed] transition-colors duration-150">
                    sitemap.xml
                </a>
            </div>
        </div>
    </div>
</footer>
