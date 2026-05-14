@props(['maxWidth' => '560px'])

<div x-data="{ open: false }" @open-modal.window="if ($event.detail === '{{ $attributes->get('id') }}') open = true" @close-modal.window="open = false" class="relative z-50">
    <div x-show="open" x-cloak class="fixed inset-0 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="open = false"></div>
            <div class="relative bg-white rounded shadow-xl w-full" style="max-width: {{ $maxWidth }}">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-medium text-gray-900">{{ $title ?? 'Modal' }}</h3>
                </div>
                <div class="p-4">
                    {{ $slot }}
                </div>
                @if(isset($footer))
                    <div class="px-4 py-3 border-t border-gray-200 flex justify-end space-x-2">
                        {{ $footer }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>