<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — {{ __('Page Not Found') }} | {{ config('app.name', 'ToolZeno') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&family=Noto+Sans+Bengali:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex flex-col justify-between bg-[#fafafa] dark:bg-[#141415] text-[#171717] dark:text-[#ededed] antialiased">
    <div class="max-w-xl mx-auto px-6 py-24 text-center flex-grow flex flex-col items-center justify-center">
        <p class="font-mono text-[12px] text-[#737373] dark:text-[#85858b] tabular-nums">404</p>
        <h1 class="mt-2 text-[32px] sm:text-[40px] font-medium tracking-[-0.02em] leading-[1.12]">
            {{ app()->getLocale() === 'bn' ? 'পৃষ্ঠাটি খুঁজে পাওয়া যায়নি' : 'Page not found' }}
        </h1>
        <p class="mt-3 text-[15px] text-[#525252] dark:text-[#a1a1a6] max-w-md leading-relaxed">
            {{ app()->getLocale() === 'bn'
                ? 'আপনি যে পৃষ্ঠা বা টুলটি খুঁজছেন তা সরিয়ে ফেলা হয়েছে অথবা লিঙ্কটি ভুল।'
                : 'The tool or page you requested does not exist or may have moved.' }}
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a
                href="{{ route('home', ['locale' => app()->getLocale() ?: 'en']) }}"
                class="inline-flex items-center h-10 px-4 rounded-lg bg-[#171717] dark:bg-[#ededed] text-white dark:text-[#141415] text-[13px] font-medium hover:opacity-90 transition-opacity"
            >
                {{ __('common.nav.home') }}
            </a>
            <a
                href="{{ route('tools.index', ['locale' => app()->getLocale() ?: 'en']) }}"
                class="inline-flex items-center h-10 px-4 rounded-lg border border-black/[0.10] dark:border-white/[0.10] bg-white dark:bg-[#19191b] text-[#171717] dark:text-[#ededed] text-[13px] font-medium hover:bg-[#f4f4f5] dark:hover:bg-[#232325] transition-colors"
            >
                {{ __('common.nav.tools') }}
            </a>
        </div>
    </div>
</body>
</html>
