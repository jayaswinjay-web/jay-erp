<div>
    <form wire:submit="save" class="space-y-4">
        <x-app-input label="Name" name="name" wire:model="name" />
        <x-app-input label="Email" name="email" type="email" wire:model="email" />
        <x-app-input label="Phone" name="phone" wire:model="phone" />
        <div class="grid grid-cols-2 gap-4">
            <x-app-input label="Department" name="department" wire:model="department" />
            <x-app-input label="Position" name="position" wire:model="position" />
        </div>
        <x-app-input label="Salary" name="salary" type="number" step="0.01" wire:model="salary" />
        <div class="flex justify-end space-x-2">
            <x-app-button type="button" variant="secondary">Cancel</x-app-button>
            <x-app-button type="submit">Save</x-app-button>
        </div>
    </form>
</div>