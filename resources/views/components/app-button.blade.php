@props(['variant' => 'primary', 'type' => 'button'])

@php
    $variants = [
        'primary' => 'text-white shadow-sm hover:shadow-md',
        'secondary' => 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 shadow-sm',
    ];
    $classes = $variants[$variant] . ' inline-flex items-center justify-center px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500';
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
