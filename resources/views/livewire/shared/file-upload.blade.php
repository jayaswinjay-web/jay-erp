<div>
    <form wire:submit="save" class="space-y-4">
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
            <input type="file" wire:model="file" class="hidden" id="fileUpload">
            <label for="fileUpload" class="cursor-pointer">
                <div class="text-gray-600">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="mt-2">Click to upload or drag and drop</p>
                    <p class="text-xs text-gray-500">Max file size: 10MB</p>
                </div>
            </label>
        </div>

        @if($file)
            <div class="text-sm text-gray-600">
                Selected: {{ $file->getClientOriginalName() }}
            </div>
        @endif

        <x-app-button type="submit">Upload</x-app-button>
    </form>

    @if(count($uploadedFiles) > 0)
        <div class="mt-6">
            <h4 class="text-sm font-medium text-gray-900 mb-2">Uploaded Files</h4>
            <div class="space-y-2">
                @foreach($uploadedFiles as $file)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-md">
                        <span class="text-sm text-gray-900">{{ $file['name'] }}</span>
                        <span class="text-xs text-gray-500">{{ round($file['size'] / 1024, 2) }} KB</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>