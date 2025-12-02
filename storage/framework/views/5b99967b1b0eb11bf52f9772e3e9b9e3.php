<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['active']));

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

foreach (array_filter((['active']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$classes = ($active ?? false)
            ? 'block w-full ps-4 pe-4 py-3 border-l-4 border-emerald-400 text-start text-base font-bold text-emerald-700 bg-gradient-to-r from-emerald-50 to-teal-50 focus:outline-none focus:text-emerald-800 focus:bg-emerald-100 focus:border-emerald-600 transition-all duration-300 ease-in-out rounded-r-lg'
            : 'block w-full ps-4 pe-4 py-3 border-l-4 border-transparent text-start text-base font-medium text-gray-700 hover:text-emerald-600 hover:bg-gradient-to-r hover:from-gray-50 hover:to-emerald-50 hover:border-emerald-300 focus:outline-none focus:text-emerald-700 focus:bg-emerald-50 focus:border-emerald-400 transition-all duration-300 ease-in-out rounded-r-lg';
?>

<a <?php echo e($attributes->merge(['class' => $classes])); ?>>
    <?php echo e($slot); ?>

</a>
<!-- Cambio de estilos por Joha -->
<?php /**PATH D:\XAMPP\htdocs\green-laravel\resources\views/components/responsive-nav-link.blade.php ENDPATH**/ ?>