<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label' => null, 'name' => null, 'type' => 'text', 'value' => null, 'placeholder' => null, 'required' => false, 'disabled' => false]));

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

foreach (array_filter((['label' => null, 'name' => null, 'type' => 'text', 'value' => null, 'placeholder' => null, 'required' => false, 'disabled' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="mb-4">
    <?php if($label): ?>
        <label for="<?php echo e($name); ?>" class="block text-sm font-medium text-gray-700 mb-1">
            <?php echo e($label); ?>

            <?php if($required): ?><span class="text-red-500">*</span><?php endif; ?>
        </label>
    <?php endif; ?>
    <?php if($type === 'textarea'): ?>
        <textarea
            name="<?php echo e($name); ?>"
            id="<?php echo e($name); ?>"
            rows="4"
            <?php echo e($required ? 'required' : ''); ?>

            <?php echo e($disabled ? 'disabled' : ''); ?>

            placeholder="<?php echo e($placeholder); ?>"
            <?php echo e($attributes->merge(['class' => 'w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm'])); ?>

        ><?php echo e(old($name, $value) ?: $slot); ?></textarea>
    <?php elseif($type === 'select'): ?>
        <select
            name="<?php echo e($name); ?>"
            id="<?php echo e($name); ?>"
            <?php echo e($required ? 'required' : ''); ?>

            <?php echo e($disabled ? 'disabled' : ''); ?>

            <?php echo e($attributes->merge(['class' => 'w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm'])); ?>

        >
            <?php echo e($slot); ?>

        </select>
    <?php else: ?>
        <input
            type="<?php echo e($type); ?>"
            name="<?php echo e($name); ?>"
            id="<?php echo e($name); ?>"
            value="<?php echo e(old($name, $value)); ?>"
            <?php echo e($required ? 'required' : ''); ?>

            <?php echo e($disabled ? 'disabled' : ''); ?>

            placeholder="<?php echo e($placeholder); ?>"
            <?php echo e($attributes->merge(['class' => 'w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm'])); ?>

        />
    <?php endif; ?>
    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/components/admin-input.blade.php ENDPATH**/ ?>