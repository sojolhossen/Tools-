@props([
    'size' => 'md',
    'withText' => true,
    'class' => '',
])

@php
    $iconSizes = [
        'sm' => 'w-6 h-6 rounded-md',
        'md' => 'w-7 h-7 rounded-md',
        'lg' => 'w-9 h-9 rounded-lg',
    ];
    $svgSizes = [
        'sm' => 'w-3.5 h-3.5',
        'md' => 'w-4 h-4',
        'lg' => 'w-5 h-5',
    ];
    $textSizes = [
        'sm' => 'text-[15px]',
        'md' => 'text-[17px]',
        'lg' => 'text-xl',
    ];

    $iconClass = $iconSizes[$size] ?? $iconSizes['md'];
    $svgClass = $svgSizes[$size] ?? $svgSizes['md'];
    $textClass = $textSizes[$size] ?? $textSizes['md'];
@endphp

<div class="inline-flex items-center gap-2 {{ $class }}">
    <!-- ToolZeno Flat Mark -->
    <div class="{{ $iconClass }} bg-[#171717] dark:bg-[#ededed] flex items-center justify-center text-white dark:text-[#141415] shrink-0">
        <svg class="{{ $svgClass }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M37 10 L18 34 L30 34 L21 54 L46 28 L33 28 Z" fill="currentColor"/>
        </svg>
    </div>

    @if($withText)
        <span class="{{ $textClass }} font-semibold tracking-[-0.02em] leading-none text-[#171717] dark:text-[#ededed] select-none">
            ToolZeno
        </span>
    @endif
</div>
