@props([
    'size' => 'md',
    'withText' => true,
    'class' => '',
])

@php
    $iconSizes = [
        'sm' => 'w-7 h-7 rounded-lg',
        'md' => 'w-9 h-9 rounded-xl',
        'lg' => 'w-11 h-11 rounded-2xl',
    ];
    $svgSizes = [
        'sm' => 'w-4 h-4',
        'md' => 'w-5 h-5',
        'lg' => 'w-6 h-6',
    ];
    $textSizes = [
        'sm' => 'text-lg',
        'md' => 'text-xl',
        'lg' => 'text-2xl',
    ];

    $iconClass = $iconSizes[$size] ?? $iconSizes['md'];
    $svgClass = $svgSizes[$size] ?? $svgSizes['md'];
    $textClass = $textSizes[$size] ?? $textSizes['md'];
@endphp

<div class="inline-flex items-center gap-2.5 {{ $class }}">
    <!-- ToolZeno Brand Icon -->
    <div class="{{ $iconClass }} relative bg-indigo-600 dark:bg-indigo-500 flex items-center justify-center text-white shrink-0">
        <svg class="{{ $svgClass }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M37 10 L18 34 L30 34 L21 54 L46 28 L33 28 Z" fill="currentColor" stroke="currentColor" stroke-width="0.5"/>
        </svg>
    </div>

    @if($withText)
        <span class="{{ $textClass }} font-semibold tracking-tight flex items-baseline select-none">
            <span class="text-slate-900 dark:text-white">Tool</span><span class="text-indigo-600 dark:text-indigo-400">Zeno</span>
        </span>
    @endif
</div>
