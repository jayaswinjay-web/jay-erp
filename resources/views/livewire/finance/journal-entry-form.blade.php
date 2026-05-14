<div>
    <form wire:submit="save" class="space-y-4">
        <x-app-input label="Date" name="date" type="date" wire:model="date" />
        <x-app-input label="Reference" name="reference" wire:model="reference" />
        <x-app-input label="Description" name="description" wire:model="description" />
        <x-app-input label="Amount" name="amount" type="number" step="0.01" wire:model="amount" />
        <x-app-input label="Account Code" name="accountCode" wire:model="accountCode" />
        <div class="flex justify-end space-x-2">
            <x-app-button type="button" variant="secondary">Cancel</x-app-button>
            <x-app-button type="submit">Save</x-app-button>
        </div>
    </form>
</div>