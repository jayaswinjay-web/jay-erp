<div x-data="{ open: false }" @keydown.window.ctrl.k.prevent="open = true" @search-open.window="open = true">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="relative bg-white rounded-lg max-w-2xl w-full p-6">
                <input type="text" wire:model.live="search" placeholder="Search across all modules..." class="w-full px-3 py-1.5 border border-gray-300 rounded-md text-lg focus:outline-none focus:ring-2 focus:ring-blue-500" autofocus>
                
                @if($showResults)
                    <div class="mt-4 space-y-2 max-h-64 overflow-y-auto">
                        @foreach($results as $result)
                            <a href="{{ $result['url'] }}" class="block p-3 hover:bg-gray-50 rounded-md">
                                <p class="text-sm font-medium text-gray-900">{{ $result['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ $result['type'] }}</p>
                            </a>
                        @endforeach
                    </div>
                @endif
                
                <div class="mt-4 text-xs text-gray-500">
                    Press ESC to close
                </div>
            </div>
        </div>
    </div>
</div>