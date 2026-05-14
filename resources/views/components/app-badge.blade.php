@props(['status'])

@php
    $statusColors = [
        'active' => 'badge-success',
        'inactive' => 'badge-neutral',
        'pending' => 'badge-warning',
        'overdue' => 'badge-danger',
        'draft' => 'badge-gray',
        'paid' => 'badge-success',
        'completed' => 'badge-success',
        'approved' => 'badge-info',
        'rejected' => 'badge-danger',
        'cancelled' => 'badge-danger',
    ];
    $classes = 'badge ' . ($statusColors[$status] ?? 'badge-gray');
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ ucfirst(str_replace('_', ' ', $status)) }}
</span>
