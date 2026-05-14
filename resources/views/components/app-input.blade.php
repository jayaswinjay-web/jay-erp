@props(['label', 'name', 'type' => 'text', 'value' => ''])

<div class="mb-4">
    @if(isset($label))
        <label for="{{ $name }}" class="block text-sm font-medium text-slate-700 mb-1.5">{{ $label }}</label>
    @endif
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" {{ $attributes->merge(['class' => 'input-field']) }}>
</div>
