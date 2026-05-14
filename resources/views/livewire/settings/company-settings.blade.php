<div>
    <x-app-page-header>Company Settings</x-app-page-header>
    <div class="max-w-2xl">
        <x-app-input label="Company Name" name="companyName" wire:model="companyName" />
        <x-app-input label="Email" name="email" type="email" wire:model="email" />
        <x-app-input label="Phone" name="phone" wire:model="phone" />
        <x-app-input label="Address" name="address" wire:model="address" />
        <div class="mt-4">
            <x-app-button wire:click="save">Save Settings</x-app-button>
        </div>
    </div>
</div>