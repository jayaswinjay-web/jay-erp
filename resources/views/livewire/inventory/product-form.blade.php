<div>
    <form wire:submit="save" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <x-app-input label="Name" name="name" wire:model="name" />
            <x-app-input label="SKU" name="sku" wire:model="sku" />
        </div>
        <div class="grid grid-cols-2 gap-4">
            <x-app-input label="Category" name="category" wire:model="category" />
            <x-app-input label="Price" name="price" type="number" step="0.01" wire:model="price" />
        </div>
        <x-app-input label="Stock" name="stock" type="number" wire:model="stock" />
        <x-app-input label="Description" name="description" wire:model="description" />
        <div class="flex justify-end space-x-2">
            <x-app-button type="button" variant="secondary">Cancel</x-app-button>
            <x-app-button type="submit">Save</x-app-button>
        </div>
    </form>
</div>