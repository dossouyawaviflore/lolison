<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['type' => 'button', 'variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null]));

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

foreach (array_filter((['type' => 'button', 'variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $base = 'inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2';
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];
    $variants = [
        'primary' => 'bg-gold text-primary hover:bg-gold-hover focus:ring-gold shadow-sm',
        'secondary' => 'bg-primary text-white hover:bg-primary-light focus:ring-primary',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
        'ghost' => 'bg-gray-100 text-gray-700 hover:bg-gray-200 focus:ring-gray-500',
        'success' => 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500',
    ];
    $classes = $base . ' ' . $sizes[$size] . ' ' . $variants[$variant];
?>

<?php if($href): ?>
    <a href="<?php echo e($href); ?>" class="<?php echo e($classes); ?>">
        <?php if($icon): ?><i class="<?php echo e($icon); ?> mr-2"></i><?php endif; ?>
        <?php echo e($slot); ?>

    </a>
<?php else: ?>
    <button type="<?php echo e($type); ?>" class="<?php echo e($classes); ?>" <?php echo e($attributes); ?>>
        <?php if($icon): ?><i class="<?php echo e($icon); ?> mr-2"></i><?php endif; ?>
        <?php echo e($slot); ?>

    </button>
<?php endif; ?>
<?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/components/admin-button.blade.php ENDPATH**/ ?>