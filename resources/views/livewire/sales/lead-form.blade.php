<div>
    <form wire:submit="save" class="space-y-4">
        <x-app-input label="Name" name="name" wire:model="name" />
        <x-app-input label="Email" name="email" type="email" wire:model="email" />
        <x-app-input label="Phone" name="phone" wire:model="phone" />
        <x-app-input label="Company" name="company" wire:model="company" />
        <x-app-select label="Status" name="status" wire:model="status" :options="['new' => 'New', 'contacted' => 'Contacted', 'qualified' => 'Qualified', 'proposal' => 'Proposal', 'won' => 'Won', 'lost' => 'Lost']" />
        <x-app-input label="Value" name="value" type="number" wire:model="value" />
        <div class="flex justify-end space-x-2">
            <x-app-button type="button" variant="secondary">Cancel</x-app-button>
            <x-app-button type="submit">Save</x-app-button>
        </div>
    </form>
</div>