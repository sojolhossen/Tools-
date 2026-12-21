@props([
    'toolKey',
    'relatedSlug' => null,
    'relatedSlug2' => null,
])

@php
    $locale = app()->getLocale();
    $howToTitle = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.how_to_title')
        ? __('tools.' . $toolKey . '.how_to_title')
        : ($locale === 'bn' ? 'ব্যবহার নির্দেশিকা' : 'How to use this tool');
    $howToSteps = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.how_to_steps')
        ? __('tools.' . $toolKey . '.how_to_steps')
        : [];
    $specsTitle = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.specs_title')
        ? __('tools.' . $toolKey . '.specs_title')
        : ($locale === 'bn' ? 'প্রযুক্তিগত বৈশিষ্ট্য' : 'Technical specifications');
    $specs = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.specs')
        ? __('tools.' . $toolKey . '.specs')
        : [];
    $examplesTitle = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.examples_title')
        ? __('tools.' . $toolKey . '.examples_title')
        : ($locale === 'bn' ? 'বাস্তব উদাহরণ' : 'Usage examples');
    $examples = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.examples')
        ? __('tools.' . $toolKey . '.examples')
        : [];
    $faqTitle = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.faq_title')
        ? __('tools.' . $toolKey . '.faq_title')
        : ($locale === 'bn' ? 'সাধারণ প্রশ্নোত্তর' : 'Frequently asked questions');
    $faq = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.faq')
        ? __('tools.' . $toolKey . '.faq')
        : [];
    $relatedContext = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.related_context')
        ? __('tools.' . $toolKey . '.related_context')
        : '';

    $limitationsTitle = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.limitations_title')
        ? __('tools.' . $toolKey . '.limitations_title')
        : (\Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.security_title') ? __('tools.' . $toolKey . '.security_title') : null);

    $limitationsText = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.limitations_text')
        ? __('tools.' . $toolKey . '.limitations_text')
        : (\Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.security_text') ? __('tools.' . $toolKey . '.security_text') : null);

    $privacyTitle = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.privacy_title')
        ? __('tools.' . $toolKey . '.privacy_title')
        : ($locale === 'bn' ? 'ক্লায়েন্ট-সাইড প্রাইভেসি' : 'Client-side privacy');

    $privacyText = \Illuminate\Support\Facades\Lang::has('tools.' . $toolKey . '.privacy_text')
        ? __('tools.' . $toolKey . '.privacy_text')
        : ($locale === 'bn' ? 'আপনার সমস্ত হিসাব-নিকাশ সম্পূর্ণভাবে আপনার ব্রাউজারের মেমোরিতে সম্পন্ন হয়। কোনো ডেটা আমাদের সার্ভারে পাঠানো বা সংরক্ষণ করা হয় না।' : 'All calculations run directly in your local browser memory. Zero data is transmitted, logged, or stored on remote servers.');

    $registry = app(\App\Support\Tools\ToolRegistry::class);
    $relatedTool1 = $relatedSlug ? $registry->find($relatedSlug) : null;
    $relatedTool2 = $relatedSlug2 ? $registry->find($relatedSlug2) : null;
@endphp

<div class="mt-16 pt-12 border-t border-black/[0.08] dark:border-white/[0.08] space-y-12">
    <!-- Step-by-Step Usage Instructions -->
    @if(is_array($howToSteps) && count($howToSteps) > 0)
        <section aria-labelledby="how-to-heading">
            <h2 id="how-to-heading" class="text-[20px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.01em] mb-5">
                {{ $howToTitle }}
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($howToSteps as $idx => $step)
                    <div class="p-4 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08]">
                        <span class="font-mono text-[12px] text-[#737373] dark:text-[#85858b] tabular-nums">
                            0{{ $idx + 1 }}
                        </span>
                        <p class="mt-2 text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                            {{ $step }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Technical Specifications Table -->
    @if(is_array($specs) && count($specs) > 0)
        <section aria-labelledby="specs-heading">
            <h2 id="specs-heading" class="text-[20px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.01em] mb-4">
                {{ $specsTitle }}
            </h2>
            <div class="overflow-hidden rounded-xl border border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b]">
                <table class="w-full text-left text-[13px]">
                    <thead class="bg-[#f4f4f5] dark:bg-[#232325] border-b border-black/[0.08] dark:border-white/[0.08] text-[12px] font-medium text-[#525252] dark:text-[#a1a1a6]">
                        <tr>
                            <th scope="col" class="py-2.5 px-4 w-1/3">{{ $locale === 'bn' ? 'বৈশিষ্ট্য' : 'Specification' }}</th>
                            <th scope="col" class="py-2.5 px-4 w-2/3">{{ $locale === 'bn' ? 'বিবরণ' : 'Details' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.06] dark:divide-white/[0.06] text-[#525252] dark:text-[#a1a1a6]">
                        @foreach($specs as $label => $value)
                            <tr class="hover:bg-[#fafafa] dark:hover:bg-[#232325]/50 transition-colors">
                                <td class="py-3 px-4 font-medium text-[#171717] dark:text-[#ededed]">{{ $label }}</td>
                                <td class="py-3 px-4 leading-relaxed">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- Worked Examples -->
    @if(is_array($examples) && count($examples) > 0)
        <section aria-labelledby="examples-heading">
            <h2 id="examples-heading" class="text-[20px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.01em] mb-4">
                {{ $examplesTitle }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($examples as $ex)
                    <div class="p-5 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08] space-y-3">
                        <span class="inline-flex px-2 py-0.5 rounded-md font-mono text-[11px] bg-[#f4f4f5] dark:bg-[#232325] text-[#525252] dark:text-[#a1a1a6]">
                            {{ $ex['label'] ?? 'Example' }}
                        </span>
                        <div>
                            <span class="text-[12px] font-medium text-[#737373] dark:text-[#85858b]">{{ $locale === 'bn' ? 'ইনপুট' : 'Input' }}</span>
                            <p class="text-[13px] font-mono bg-[#fafafa] dark:bg-[#141415] p-3 rounded-lg text-[#171717] dark:text-[#ededed] break-words mt-1 border border-black/[0.06] dark:border-white/[0.06] whitespace-pre-wrap">
                                {{ $ex['input'] }}
                            </p>
                        </div>
                        <div>
                            <span class="text-[12px] font-medium text-[#737373] dark:text-[#85858b]">{{ $locale === 'bn' ? 'ফলাফল' : 'Output' }}</span>
                            <p class="text-[13px] font-mono bg-[#f4f4f5] dark:bg-[#232325] p-3 rounded-lg text-[#171717] dark:text-[#ededed] break-words mt-1 border border-black/[0.06] dark:border-white/[0.06] whitespace-pre-wrap">
                                {{ $ex['output'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Security & Privacy -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-4" aria-labelledby="trust-heading">
        <h2 id="trust-heading" class="sr-only">{{ $locale === 'bn' ? 'গোপনীয়তা ও সীমাবদ্ধতা' : 'Trust and privacy' }}</h2>

        @if($limitationsTitle && $limitationsText)
            <div class="p-5 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08]">
                <h3 class="text-[14px] font-medium text-[#171717] dark:text-[#ededed] mb-1.5">
                    {{ $limitationsTitle }}
                </h3>
                <p class="text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                    {{ $limitationsText }}
                </p>
            </div>
        @endif

        @if($privacyTitle && $privacyText)
            <div class="p-5 rounded-xl bg-white dark:bg-[#19191b] border border-black/[0.08] dark:border-white/[0.08]">
                <h3 class="text-[14px] font-medium text-[#171717] dark:text-[#ededed] mb-1.5 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#16a34a] dark:bg-[#4cc38a] shrink-0"></span>
                    <span>{{ $privacyTitle }}</span>
                </h3>
                <p class="text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                    {{ $privacyText }}
                </p>
            </div>
        @endif
    </section>

    <!-- FAQs -->
    @if(is_array($faq) && count($faq) > 0)
        <section aria-labelledby="faq-heading">
            <h2 id="faq-heading" class="text-[20px] font-medium text-[#171717] dark:text-[#ededed] tracking-[-0.01em] mb-4">
                {{ $faqTitle }}
            </h2>
            <div class="divide-y divide-black/[0.08] dark:divide-white/[0.08] rounded-xl border border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b]">
                @foreach($faq as $item)
                    <div class="p-5">
                        <h3 class="text-[14px] font-medium text-[#171717] dark:text-[#ededed]">
                            {{ $item['q'] }}
                        </h3>
                        <p class="mt-1.5 text-[13px] text-[#525252] dark:text-[#a1a1a6] leading-relaxed">
                            {{ $item['a'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Related Tool Callout -->
    @if($relatedTool1)
        <aside aria-label="Related tool" class="p-5 rounded-xl bg-[#f4f4f5] dark:bg-[#232325] border border-black/[0.08] dark:border-white/[0.08] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="font-mono text-[11px] text-[#737373] dark:text-[#85858b]">
                    {{ $locale === 'bn' ? 'প্রাসঙ্গিক ইউটিলিটি' : 'Related utility' }}
                </span>
                <p class="text-[14px] text-[#171717] dark:text-[#ededed] leading-relaxed">
                    @if(str_contains($relatedContext, ':link'))
                        {!! str_replace(
                            [':link', ':link2'],
                            [
                                '<a href="' . route('tools.show', ['locale' => $locale, 'slug' => $relatedTool1->slug]) . '" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">' . e($relatedTool1->getName($locale)) . '</a>',
                                $relatedTool2 ? '<a href="' . route('tools.show', ['locale' => $locale, 'slug' => $relatedTool2->slug]) . '" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">' . e($relatedTool2->getName($locale)) . '</a>' : ''
                            ],
                            e($relatedContext)
                        ) !!}
                    @else
                        {{ $relatedContext }}
                    @endif
                </p>
            </div>
            <a href="{{ route('tools.show', ['locale' => $locale, 'slug' => $relatedTool1->slug]) }}" class="inline-flex items-center gap-1.5 h-9 px-4 rounded-lg text-[13px] font-medium bg-[#171717] dark:bg-[#ededed] text-white dark:text-[#141415] hover:opacity-90 transition-opacity shrink-0">
                <span>{{ $locale === 'bn' ? 'টুলটি খুলুন' : 'Open ' . $relatedTool1->getName($locale) }}</span>
                <span aria-hidden="true">→</span>
            </a>
        </aside>
    @endif
</div>
