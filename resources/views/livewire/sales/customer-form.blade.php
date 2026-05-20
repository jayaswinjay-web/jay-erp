<div>
    <form wire:submit="save" class="space-y-4">
        <x-app-input label="Name" name="name" wire:model="name" />
        <x-app-input label="Email" name="email" type="email" wire:model="email" />
        <x-app-input label="Phone" name="phone" wire:model="phone" />
        <x-app-input label="Address" name="address" wire:model="address" />
        <div class="grid grid-cols-2 gap-4">
            <x-app-input label="City" name="city" wire:model="city" />
            <x-app-input label="Country" name="country" wire:model="country" />
        </div>
        <div class="flex justify-end space-x-2">
            <x-app-button type="button" variant="secondary">Cancel</x-app-button>
            <x-app-button type="submit">Save</x-app-button>
        </div>
    </form>
</div>