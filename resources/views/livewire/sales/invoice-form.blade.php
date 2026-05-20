<div>
    <div class="mb-6">
        <x-app-input label="Invoice #" name="invoiceNumber" wire:model="invoiceNumber" />
    </div>

    <!-- Line Items -->
    <div class="mb-6">
        <h3 class="text-sm font-medium text-gray-900 mb-3">Line Items</h3>
        @foreach($lineItems as $index => $item)
            <div class="flex gap-4 mb-3">
                <input type="text" wire:model="lineItems.{{ $index }}.product" placeholder="Product" class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm">
                <input type="number" wire:model="lineItems.{{ $index }}.quantity" placeholder="Qty" class="w-20 px-3 py-2 border border-gray-300 rounded-md text-sm">
                <input type="number" wire:model="lineItems.{{ $index }}.price" placeholder="Price" class="w-32 px-3 py-2 border border-gray-300 rounded-md text-sm">
                <button wire:click="removeLineItem({{ $index }})" class="text-red-600">Remove</button>
            </div>
        @endforeach
        <button wire:click="addLineItem" class="text-sm text-blue-600">+ Add Item</button>
    </div>

    <!-- Totals -->
    <div class="border-t pt-4">
        <div class="flex justify-between text-sm mb-2">
            <span>Subtotal:</span>
            <span>${{ number_format($this->subtotal, 2) }}</span>
        </div>
        <div class="flex justify-between text-sm mb-2">
            <span>Tax ({{ $taxRate }}%):</span>
            <span>${{ number_format($this->subtotal * ($taxRate / 100), 2) }}</span>
        </div>
        <div class="flex justify-between text-sm font-bold">
            <span>Total:</span>
            <span>${{ number_format($this->total, 2) }}</span>
        </div>
    </div>
</div>