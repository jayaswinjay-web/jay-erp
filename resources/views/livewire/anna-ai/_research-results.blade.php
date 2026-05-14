<div class="space-y-4">
    @if(!empty($research['competitors']))
        @foreach($research['competitors'] as $name => $data)
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <h3 class="font-semibold text-gray-900 mb-2">{{ $name }}</h3>
            @if(!empty($data['description']))
            <p class="text-sm text-gray-600 mb-3">{{ $data['description'] }}</p>
            @endif

            <div class="grid grid-cols-2 gap-4 text-sm">
                @if(!empty($data['key_features']))
                <div>
                    <h4 class="text-xs font-medium text-gray-500 uppercase mb-1">Key Features</h4>
                    <ul class="space-y-0.5">
                        @foreach($data['key_features'] as $feature)
                        <li class="flex items-start gap-1.5">
                            <svg class="w-3.5 h-3.5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(!empty($data['strengths']) || !empty($data['weaknesses']))
                <div>
                    @if(!empty($data['strengths']))
                    <h4 class="text-xs font-medium text-gray-500 uppercase mb-1">Strengths</h4>
                    <ul class="space-y-0.5 mb-3">
                        @foreach($data['strengths'] as $s)
                        <li class="flex items-start gap-1.5">
                            <svg class="w-3.5 h-3.5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            <span>{{ $s }}</span>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                    @if(!empty($data['weaknesses']))
                    <h4 class="text-xs font-medium text-gray-500 uppercase mb-1">Weaknesses</h4>
                    <ul class="space-y-0.5">
                        @foreach($data['weaknesses'] as $w)
                        <li class="flex items-start gap-1.5">
                            <svg class="w-3.5 h-3.5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span>{{ $w }}</span>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endif
            </div>

            @if(!empty($data['target_market']) || !empty($data['pricing_model']))
            <div class="flex gap-4 mt-3 pt-3 border-t border-gray-100">
                @if(!empty($data['target_market']))
                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded">{{ $data['target_market'] }}</span>
                @endif
                @if(!empty($data['pricing_model']))
                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded">{{ $data['pricing_model'] }}</span>
                @endif
            </div>
            @endif
        </div>
        @endforeach
    @endif

    @if(!empty($research['comparison']['gaps']) || !empty($research['comparison']['opportunities']))
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <h3 class="font-semibold text-gray-900 mb-3">Competitive Analysis</h3>

        @if(!empty($research['comparison']['gaps']))
        <div class="mb-4">
            <h4 class="text-sm font-medium text-gray-700 mb-2">Feature Gaps</h4>
            <div class="space-y-2">
                @foreach($research['comparison']['gaps'] as $gap)
                <div class="flex items-start gap-2 text-sm p-2 bg-red-50 rounded-lg border border-red-100">
                    <svg class="w-4 h-4 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"></path></svg>
                    <div>
                        <span class="text-red-700">{{ $gap['gap'] ?? '' }}</span>
                        @if(!empty($gap['competitor']))
                        <span class="text-red-500 text-xs block">Competitor: {{ $gap['competitor'] }}</span>
                        @endif
                    </div>
                    @if(!empty($gap['priority']))
                    <span class="ml-auto text-xs px-2 py-0.5 rounded {{ $gap['priority'] === 'high' ? 'bg-red-200 text-red-800' : ($gap['priority'] === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                        {{ ucfirst($gap['priority']) }}
                    </span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if(!empty($research['comparison']['opportunities']))
        <div>
            <h4 class="text-sm font-medium text-gray-700 mb-2">Opportunities</h4>
            <div class="space-y-1">
                @foreach($research['comparison']['opportunities'] as $opp)
                <div class="flex items-start gap-2 text-sm text-green-700">
                    <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <span>{{ $opp }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif
</div>
