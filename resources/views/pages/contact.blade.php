<x-layouts.app
    :title="__('pages.contact.meta_title')"
    :description="__('pages.contact.meta_desc')"
>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <x-breadcrumbs :items="[
            __('pages.contact.title') => null,
        ]" />

        <div class="space-y-10">
            <!-- Header -->
            <div>
                <h1 class="text-[28px] sm:text-[36px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.02em] leading-[1.15]">
                    {{ __('pages.contact.title') }}
                </h1>
                <p class="mt-3 text-[16px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed max-w-2xl">
                    {{ __('pages.contact.subtitle') }}
                </p>
            </div>

            @if(session('success'))
                <div class="p-4 rounded-xl bg-white dark:bg-[#19191b] border border-[#16a34a]/40 dark:border-[#4cc38a]/40 text-[#171717] dark:text-[#ededed] text-[14px] font-medium flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#16a34a] dark:bg-[#4cc38a] shrink-0"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <!-- Contact Form -->
                <div class="md:col-span-7 bg-white dark:bg-[#19191b] rounded-xl border border-black/[0.08] dark:border-white/[0.08] p-6">
                    <form method="POST" action="{{ route('pages.contact.submit', ['locale' => $locale]) }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="contact-name" class="block text-[13px] font-medium text-[#525252] dark:text-[#a1a1a6] mb-1.5">
                                {{ __('pages.contact.name_label') }}
                            </label>
                            <input
                                id="contact-name"
                                type="text"
                                name="name"
                                required
                                value="{{ old('name') }}"
                                placeholder="{{ __('pages.contact.name_placeholder') }}"
                                class="w-full h-10 px-3.5 rounded-lg border border-black/[0.10] dark:border-white/[0.10] bg-[#fafafa] dark:bg-[#141415] text-[#171717] dark:text-[#ededed] placeholder:text-[#737373] dark:placeholder:text-[#85858b] text-[14px] focus:bg-white dark:focus:bg-[#19191b] focus:outline-none focus:border-blue-600 dark:focus:border-blue-500 transition-colors"
                            >
                            @error('name')
                                <p class="text-[12px] text-[#dc2626] dark:text-[#e5484d] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-email" class="block text-[13px] font-medium text-[#525252] dark:text-[#a1a1a6] mb-1.5">
                                {{ __('pages.contact.email_label') }}
                            </label>
                            <input
                                id="contact-email"
                                type="email"
                                name="email"
                                required
                                value="{{ old('email') }}"
                                placeholder="{{ __('pages.contact.email_placeholder') }}"
                                class="w-full h-10 px-3.5 rounded-lg border border-black/[0.10] dark:border-white/[0.10] bg-[#fafafa] dark:bg-[#141415] text-[#171717] dark:text-[#ededed] placeholder:text-[#737373] dark:placeholder:text-[#85858b] text-[14px] focus:bg-white dark:focus:bg-[#19191b] focus:outline-none focus:border-blue-600 dark:focus:border-blue-500 transition-colors"
                            >
                            @error('email')
                                <p class="text-[12px] text-[#dc2626] dark:text-[#e5484d] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-subject" class="block text-[13px] font-medium text-[#525252] dark:text-[#a1a1a6] mb-1.5">
                                {{ __('pages.contact.subject_label') }}
                            </label>
                            <input
                                id="contact-subject"
                                type="text"
                                name="subject"
                                required
                                value="{{ old('subject') }}"
                                placeholder="{{ __('pages.contact.subject_placeholder') }}"
                                class="w-full h-10 px-3.5 rounded-lg border border-black/[0.10] dark:border-white/[0.10] bg-[#fafafa] dark:bg-[#141415] text-[#171717] dark:text-[#ededed] placeholder:text-[#737373] dark:placeholder:text-[#85858b] text-[14px] focus:bg-white dark:focus:bg-[#19191b] focus:outline-none focus:border-blue-600 dark:focus:border-blue-500 transition-colors"
                            >
                            @error('subject')
                                <p class="text-[12px] text-[#dc2626] dark:text-[#e5484d] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-message" class="block text-[13px] font-medium text-[#525252] dark:text-[#a1a1a6] mb-1.5">
                                {{ __('pages.contact.message_label') }}
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="5"
                                required
                                placeholder="{{ __('pages.contact.message_placeholder') }}"
                                class="w-full p-3.5 rounded-lg border border-black/[0.10] dark:border-white/[0.10] bg-[#fafafa] dark:bg-[#141415] text-[#171717] dark:text-[#ededed] placeholder:text-[#737373] dark:placeholder:text-[#85858b] text-[14px] focus:bg-white dark:focus:bg-[#19191b] focus:outline-none focus:border-blue-600 dark:focus:border-blue-500 transition-colors"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-[12px] text-[#dc2626] dark:text-[#e5484d] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="w-full h-11 px-5 rounded-lg bg-[#171717] dark:bg-[#ededed] text-white dark:text-[#141415] font-medium text-[14px] hover:opacity-90 transition-opacity focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer"
                        >
                            {{ __('pages.contact.submit') }}
                        </button>
                    </form>
                </div>

                <!-- Info Sidebar -->
                <div class="md:col-span-5">
                    <div class="p-6 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08] space-y-4">
                        <h3 class="text-[15px] font-medium text-[#171717] dark:text-[#ededed]">
                            {{ __('pages.contact.info_title') }}
                        </h3>

                        <div class="space-y-3 text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-[#737373] dark:text-[#85858b] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                                <span>{{ __('pages.contact.info_email') }}</span>
                            </div>

                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-[#737373] dark:text-[#85858b] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span>{{ __('pages.contact.info_location') }}</span>
                            </div>

                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-[#737373] dark:text-[#85858b] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <span>{{ __('pages.contact.info_hours') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
