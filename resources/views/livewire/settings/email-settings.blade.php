<div>
    <x-app-page-header>Email Settings</x-app-page-header>
    <div class="max-w-2xl">
        <x-app-select label="Mail Driver" name="mailDriver" wire:model="mailDriver" :options="['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'mailgun' => 'Mailgun']" />
        <x-app-input label="Host" name="mailHost" wire:model="mailHost" />
        <div class="grid grid-cols-2 gap-4">
            <x-app-input label="Port" name="mailPort" type="number" wire:model="mailPort" />
            <x-app-select label="Encryption" name="mailEncryption" wire:model="mailEncryption" :options="['tls' => 'TLS', 'ssl' => 'SSL']" />
        </div>
        <x-app-input label="Username" name="mailUsername" wire:model="mailUsername" />
        <x-app-input label="Password" name="mailPassword" type="password" wire:model="mailPassword" />
        <div class="mt-4">
            <x-app-button wire:click="save">Save Settings</x-app-button>
        </div>
    </div>
</div>