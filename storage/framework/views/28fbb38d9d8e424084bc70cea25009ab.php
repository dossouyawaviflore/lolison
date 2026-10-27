<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null, 'icon' => null, 'class' => '']));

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

foreach (array_filter((['title' => null, 'icon' => null, 'class' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 <?php echo e($class); ?>">
    <?php if($title || $icon): ?>
        <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
            <?php if($icon): ?>
                <i class="<?php echo e($icon); ?> text-gold"></i>
            <?php endif; ?>
            <?php if($title): ?>
                <h3 class="font-heading text-lg font-semibold text-primary"><?php echo e($title); ?></h3>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="p-6">
        <?php echo e($slot); ?>

    </div>
</div>
<?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/components/admin-card.blade.php ENDPATH**/ ?>