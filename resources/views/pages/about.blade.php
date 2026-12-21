<x-layouts.app
    :title="__('pages.about.meta_title')"
    :description="__('pages.about.meta_desc')"
>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <x-breadcrumbs :items="[
            __('pages.about.title') => null,
        ]" />

        <div class="space-y-12">
            <!-- Header -->
            <div>
                <h1 class="text-[28px] sm:text-[36px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.02em] leading-[1.15]">
                    {{ __('pages.about.title') }}
                </h1>
                <p class="mt-3 text-[16px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed max-w-2xl">
                    {{ __('pages.about.subtitle') }}
                </p>
            </div>

            <!-- Mission -->
            <div class="p-6 sm:p-8 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08] space-y-3">
                <h2 class="text-[18px] font-medium text-[#171717] dark:text-[#ededed]">
                    {{ __('pages.about.mission_title') }}
                </h2>
                <p class="text-[14px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                    {{ __('pages.about.mission_text') }}
                </p>
            </div>

            <!-- Values -->
            <div>
                <h2 class="text-[20px] font-medium text-[#171717] dark:text-[#ededed] mb-5">
                    {{ __('pages.about.values_title') }}
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-5 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08]">
                        <div class="w-9 h-9 rounded-lg bg-[#f4f4f5] dark:bg-[#232325] text-[#525252] dark:text-[#a1a1a6] flex items-center justify-center mb-4">
                            <x-icon name="shield-check" class="w-4 h-4" />
                        </div>
                        <h3 class="text-[15px] font-medium text-[#171717] dark:text-[#ededed] mb-1.5">
                            {{ __('pages.about.values.privacy.title') }}
                        </h3>
                        <p class="text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                            {{ __('pages.about.values.privacy.desc') }}
                        </p>
                    </div>

                    <div class="p-5 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08]">
                        <div class="w-9 h-9 rounded-lg bg-[#f4f4f5] dark:bg-[#232325] text-[#525252] dark:text-[#a1a1a6] flex items-center justify-center mb-4">
                            <x-icon name="bolt" class="w-4 h-4" />
                        </div>
                        <h3 class="text-[15px] font-medium text-[#171717] dark:text-[#ededed] mb-1.5">
                            {{ __('pages.about.values.performance.title') }}
                        </h3>
                        <p class="text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                            {{ __('pages.about.values.performance.desc') }}
                        </p>
                    </div>

                    <div class="p-5 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08]">
                        <div class="w-9 h-9 rounded-lg bg-[#f4f4f5] dark:bg-[#232325] text-[#525252] dark:text-[#a1a1a6] flex items-center justify-center mb-4">
                            <x-icon name="globe" class="w-4 h-4" />
                        </div>
                        <h3 class="text-[15px] font-medium text-[#171717] dark:text-[#ededed] mb-1.5">
                            {{ __('pages.about.values.accessibility.title') }}
                        </h3>
                        <p class="text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                            {{ __('pages.about.values.accessibility.desc') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Technology -->
            <div class="p-5 rounded-xl bg-[#f4f4f5] dark:bg-[#232325] border border-black/[0.08] dark:border-white/[0.08]">
                <h3 class="text-[14px] font-medium text-[#171717] dark:text-[#ededed] mb-1">
                    {{ __('pages.about.tech_title') }}
                </h3>
                <p class="text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                    {{ __('pages.about.tech_text') }}
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
