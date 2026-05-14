<div>
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-gray-500">Configure AI providers (OpenAI, Gemini, Claude, OpenRouter, and more)</p>
        <button wire:click="create" class="px-4 py-2 bg-blue-600 text-black text-sm font-medium rounded-lg hover:bg-blue-700 border border-blue-800">
            + Add Provider
        </button>
    </div>

    @if(session()->has('success'))
    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-sm text-green-800">{{ session('success') }}</div>
    @endif

    <!-- Provider List -->
    <div class="space-y-3 mb-6">
        @forelse($providers as $provider)
        <div class="bg-white rounded-xl border {{ $provider['is_default'] ? 'border-indigo-300 ring-1 ring-indigo-100' : 'border-gray-200' }} p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg {{ $provider['is_default'] ? 'bg-indigo-100' : 'bg-gray-100' }} flex items-center justify-center">
                        <span class="text-lg">{{ match($provider['type']) { 'openai' => '🟢', 'anthropic' => '🟣', 'google' => '🔵', 'openrouter' => '🟡', 'deepseek' => '🔴', 'groq' => '⚡', 'ollama' => '🦙', 'azure' => '🔷', 'opencodezen' => '🧘', default => '🤖' } }}</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-gray-900">{{ $provider['name'] }}</h3>
                            @if($provider['is_default'])
                            <span class="px-1.5 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] font-medium rounded">DEFAULT</span>
                            @endif
                            @if($provider['is_active'])
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                            @else
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500">{{ ucfirst($provider['type']) }}{{ $provider['model'] ? ' · ' . $provider['model'] : '' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    @if(!$provider['is_default'])
                    <button wire:click="setDefault({{ $provider['id'] }})" class="px-2 py-1 text-xs text-indigo-600 hover:bg-indigo-50 rounded">Set Default</button>
                    @endif
                    <button wire:click="toggleActive({{ $provider['id'] }})" class="px-2 py-1 text-xs {{ $provider['is_active'] ? 'text-gray-600 hover:bg-gray-50' : 'text-green-600 hover:bg-green-50' }} rounded">{{ $provider['is_active'] ? 'Disable' : 'Enable' }}</button>
                    <button wire:click="edit({{ $provider['id'] }})" class="px-2 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 rounded border border-indigo-200">Edit</button>
                    <button wire:click="delete({{ $provider['id'] }})" class="px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded border border-red-200">Delete</button>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl border border-gray-200 p-8 text-center">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gray-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-1">No AI providers configured</h3>
            <p class="text-sm text-gray-500 mb-4">Add an AI provider to enable Anna AI agent</p>
            <button wire:click="create" class="px-4 py-2 bg-blue-600 text-black text-sm font-medium rounded-lg hover:bg-blue-700 border border-blue-800">+ Add Provider</button>
        </div>
        @endforelse
    </div>

    <!-- Form Modal -->
    @if($showForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4" wire:keydown.escape="resetForm">
        <div class="fixed inset-0 bg-black/40" wire:click="resetForm"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">{{ $editId ? 'Edit' : 'Add' }} AI Provider</h2>
                <button wire:click="resetForm" class="p-1.5 hover:bg-gray-100 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form wire:submit="save" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provider Name</label>
                    <input type="text" wire:model="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="My OpenAI Account">
                    @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provider Type</label>
                    <select wire:model.live="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="openai">OpenAI (ChatGPT)</option>
                        <option value="anthropic">Anthropic (Claude)</option>
                        <option value="google">Google (Gemini)</option>
                        <option value="openrouter">OpenRouter</option>
                        <option value="deepseek">DeepSeek</option>
                        <option value="groq">Groq</option>
                        <option value="ollama">Ollama (Local)</option>
                        <option value="azure">Azure OpenAI</option>
                        <option value="opencodezen">OpenCode Zen</option>
                        <option value="custom">Custom (OpenAI-Compatible)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">API Key</label>
                    <input type="password" wire:model="apiKey" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="{{ $editId ? 'Leave blank to keep existing' : 'sk-...' }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Model</label>
                    <input type="text" wire:model="model" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="{{ $type === 'openai' ? 'gpt-4o-mini' : ($type === 'anthropic' ? 'claude-sonnet-4-20250514' : ($type === 'google' ? 'gemini-2.0-flash' : ($type === 'opencodezen' ? 'gpt-4o-mini' : ''))) }}">
                </div>
                @if($type === 'custom' || $type === 'ollama' || $type === 'azure' || $type === 'opencodezen')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">API URL</label>
                    <input type="text" wire:model="apiUrl" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="https://...">
                </div>
                @endif
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Temperature</label>
                        <input type="number" wire:model="temperature" step="0.1" min="0" max="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Max Tokens</label>
                        <input type="number" wire:model="maxTokens" min="100" max="32000" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="isActive" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="isDefault" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700">Default</span>
                    </label>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Priority (lower = higher priority)</label>
                    <input type="number" wire:model="priority" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="resetForm" class="px-4 py-2 border border-gray-300 text-sm rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-black text-sm font-medium rounded-lg hover:bg-blue-700 border border-blue-800">Save Provider</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
