@props([
    'items' => [],
])

@php
    $locale = app()->getLocale();
@endphp

<nav aria-label="Breadcrumb" class="mb-6">
    <ol class="flex flex-wrap items-center gap-2 text-[13px] text-[#737373] dark:text-[#85858b]">
        <li class="inline-flex items-center">
            <a href="{{ route('home', ['locale' => $locale]) }}" class="hover:text-[#171717] dark:hover:text-[#ededed] focus-visible:ring-2 focus-visible:ring-blue-600 rounded transition-colors duration-150">
                {{ __('common.breadcrumbs.home') }}
            </a>
        </li>

        @foreach($items as $label => $url)
            <li class="inline-flex items-center gap-2">
                <span class="text-[#a3a3a3] dark:text-[#52525b]" aria-hidden="true">/</span>
                @if($url && !$loop->last)
                    <a href="{{ $url }}" class="hover:text-[#171717] dark:hover:text-[#ededed] focus-visible:ring-2 focus-visible:ring-blue-600 rounded transition-colors duration-150">
                        {{ $label }}
                    </a>
                @else
                    <span class="font-medium text-[#171717] dark:text-[#ededed]" aria-current="page">
                        {{ $label }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
