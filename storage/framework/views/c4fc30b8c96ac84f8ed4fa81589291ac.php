<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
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
?>

<span <?php echo e($attributes->merge(['class' => $classes])); ?>>
    <?php echo e(ucfirst(str_replace('_', ' ', $status))); ?>

</span>
<?php /**PATH D:\jay erp\resources\views\components\app-badge.blade.php ENDPATH**/ ?>