<div class="space-y-4">
    <div class="flex items-center gap-4">
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3 flex-1">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Health Score</span>
                <span class="text-lg font-bold {{ ($audit['summary']['score'] ?? 0) >= 80 ? 'text-green-600' : (($audit['summary']['score'] ?? 0) >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                    {{ $audit['summary']['score'] ?? 0 }}/100
                </span>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3 flex-1">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Issues</span>
                <span class="text-lg font-bold text-red-600">{{ $audit['summary']['total_issues'] ?? 0 }}</span>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3 flex-1">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Warnings</span>
                <span class="text-lg font-bold text-yellow-600">{{ $audit['summary']['total_warnings'] ?? 0 }}</span>
            </div>
        </div>
    </div>

    @foreach(['routes' => 'Routes', 'migrations' => 'Migrations', 'providers' => 'AI Providers', 'database' => 'Database', 'permissions' => 'Permissions', 'config' => 'Configuration'] as $key => $label)
    @if(!empty($audit[$key]))
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <h3 class="font-semibold text-gray-900 mb-2 flex items-center gap-2">
            {{ $label }}
            @if(($audit[$key]['issues'] ?? 0) > 0)
            <span class="text-xs px-2 py-0.5 bg-red-100 text-red-700 rounded">{{ $audit[$key]['issues'] }} issue(s)</span>
            @endif
            @if(($audit[$key]['warnings'] ?? 0) > 0)
            <span class="text-xs px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded">{{ $audit[$key]['warnings'] }} warning(s)</span>
            @endif
        </h3>
        @if(!empty($audit[$key]['issues_list']))
        <div class="space-y-1">
            @foreach($audit[$key]['issues_list'] as $issue)
            <div class="flex items-start gap-2 text-sm text-red-600">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>{{ $issue }}</span>
            </div>
            @endforeach
        </div>
        @endif
        @if(!empty($audit[$key]['warnings_list']))
        <div class="space-y-1 mt-1">
            @foreach($audit[$key]['warnings_list'] as $warning)
            <div class="flex items-start gap-2 text-sm text-yellow-600">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                <span>{{ $warning }}</span>
            </div>
            @endforeach
        </div>
        @endif
        @if(empty($audit[$key]['issues_list']) && empty($audit[$key]['warnings_list']))
        <p class="text-sm text-green-600 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            All clear
        </p>
        @endif
    </div>
    @endif
    @endforeach
</div>
