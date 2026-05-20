<div class="card shadow-sm">
    <div class="p-5">
        <p class="text-sm font-medium text-slate-500">{{ $title }}</p>
        <div class="flex items-end justify-between mt-2">
            <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $value }}</p>
            @if(isset($icon))
                <div class="p-2 rounded-lg bg-indigo-50">
                    {{ $icon }}
                </div>
            @endif
        </div>
        @if(isset($trend))
            <div class="flex items-center mt-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold @if($trend > 0) bg-emerald-50 text-emerald-700 @else bg-red-50 text-red-700 @endif">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $trend > 0 ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' : 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6' }}"></path>
                    </svg>
                    {{ abs($trend) }}%
                </span>
            </div>
        @endif
    </div>
</div>
