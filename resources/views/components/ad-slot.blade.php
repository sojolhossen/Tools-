@props([
    'slot' => 'standard',
    'class' => '',
])

@php
    use App\Models\AdPlacement;
    use App\Models\SiteSetting;
    use Illuminate\Support\Facades\Schema;

    $globalAdsEnabled = false;
    $placement = null;

    try {
        $globalAdsEnabled = true;
        if (Schema::hasTable('ad_placements')) {
            $placement = AdPlacement::where('identifier', $slot)->where('is_active', true)->first();
        }
    } catch (\Throwable $e) {
        $globalAdsEnabled = true;
        $placement = null;
    }
@endphp

@if($globalAdsEnabled)
    <!-- Ad Container: Clean, Policy-Compliant Labeling -->
    <div class="my-8 p-4 rounded-xl border border-black/[0.08] dark:border-white/[0.08] bg-white dark:bg-[#19191b] text-center relative overflow-hidden {{ $class }}" role="region" aria-label="Advertisement">
        <div class="flex items-center justify-center gap-2 mb-3">
            <span class="h-px w-6 bg-black/[0.08] dark:bg-white/[0.08]"></span>
            <span class="font-mono text-[11px] text-[#737373] dark:text-[#85858b] select-none">
                {{ __('common.ads.label') }}
            </span>
            <span class="h-px w-6 bg-black/[0.08] dark:bg-white/[0.08]"></span>
        </div>
        <div class="min-h-[100px] flex items-center justify-center overflow-hidden">
            @if($placement && !empty($placement->slot_id) && $placement->provider === 'adsense')
                <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="{{ SiteSetting::get('adsense_publisher_id', '') }}"
                     data-ad-slot="{{ $placement->slot_id }}"
                     data-ad-format="{{ $placement->format }}"></ins>
            @else
                <!-- Adsterra Native Banner (4:1 Widget) -->
                @once
                    <script async fetchpriority="high" data-cfasync="false" src="https://bauval.org/21/8978f9d4538ebe4052f2e79a6e98249b"></script>
                @endonce
                <div id="container-8978f9d4538ebe4052f2e79a6e98249b"></div>
            @endif
        </div>
    </div>
@endif
