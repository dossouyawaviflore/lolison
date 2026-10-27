<?php $__env->startSection('title', 'Nouvelle réception'); ?>
<?php $__env->startSection('page_title', 'Enregistrer un lot / réception'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl">
    <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
        <form action="<?php echo e(route('admin.batches.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Produit <span class="text-red-500">*</span></label>
                    <select name="product_id" required class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Sélectionner</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p->id); ?>" <?php if(old('product_id')==$p->id): echo 'selected'; endif; ?>><?php echo e($p->name); ?> (<?php echo e($p->sku); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-sm text-red-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <?php if (isset($component)) { $__componentOriginaldbe95ec0718d7ee08894460a72626dd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0 = $attributes; } ?>
<?php $component = App\View\Components\AdminInput::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminInput::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'N° de lot','name' => 'batch_number','value' => ''.e(old('batch_number')).'','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $attributes = $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $component = $__componentOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php if (isset($component)) { $__componentOriginaldbe95ec0718d7ee08894460a72626dd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0 = $attributes; } ?>
<?php $component = App\View\Components\AdminInput::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminInput::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Date de réception','name' => 'received_at','type' => 'date','value' => ''.e(old('received_at', date('Y-m-d'))).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $attributes = $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $component = $__componentOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginaldbe95ec0718d7ee08894460a72626dd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0 = $attributes; } ?>
<?php $component = App\View\Components\AdminInput::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminInput::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Date de péremption','name' => 'expiration_date','type' => 'date','value' => ''.e(old('expiration_date')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $attributes = $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $component = $__componentOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginaldbe95ec0718d7ee08894460a72626dd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0 = $attributes; } ?>
<?php $component = App\View\Components\AdminInput::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminInput::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Quantité reçue','name' => 'quantity','type' => 'number','value' => ''.e(old('quantity')).'','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $attributes = $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $component = $__componentOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php if (isset($component)) { $__componentOriginaldbe95ec0718d7ee08894460a72626dd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0 = $attributes; } ?>
<?php $component = App\View\Components\AdminInput::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminInput::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Coût unitaire d\'achat','name' => 'purchase_cost','type' => 'number','step' => '0.01','value' => ''.e(old('purchase_cost')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $attributes = $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $component = $__componentOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginaldbe95ec0718d7ee08894460a72626dd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0 = $attributes; } ?>
<?php $component = App\View\Components\AdminInput::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminInput::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Fournisseur','name' => 'supplier','value' => ''.e(old('supplier')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $attributes = $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $component = $__componentOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
            </div>
            <?php if (isset($component)) { $__componentOriginaldbe95ec0718d7ee08894460a72626dd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0 = $attributes; } ?>
<?php $component = App\View\Components\AdminInput::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminInput::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Motif','name' => 'reason','value' => ''.e(old('reason', 'Reception de marchandises')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $attributes = $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $component = $__componentOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginaldbe95ec0718d7ee08894460a72626dd0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0 = $attributes; } ?>
<?php $component = App\View\Components\AdminInput::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminInput::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Note','name' => 'note','type' => 'textarea','value' => ''.e(old('note')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $attributes = $__attributesOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__attributesOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0)): ?>
<?php $component = $__componentOriginaldbe95ec0718d7ee08894460a72626dd0; ?>
<?php unset($__componentOriginaldbe95ec0718d7ee08894460a72626dd0); ?>
<?php endif; ?>
            <div class="flex gap-3">
                <?php if (isset($component)) { $__componentOriginal66bccf9573fdf17adb8c12917582bba1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal66bccf9573fdf17adb8c12917582bba1 = $attributes; } ?>
<?php $component = App\View\Components\AdminButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminButton::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','icon' => 'fas fa-save']); ?>Enregistrer <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal66bccf9573fdf17adb8c12917582bba1)): ?>
<?php $attributes = $__attributesOriginal66bccf9573fdf17adb8c12917582bba1; ?>
<?php unset($__attributesOriginal66bccf9573fdf17adb8c12917582bba1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal66bccf9573fdf17adb8c12917582bba1)): ?>
<?php $component = $__componentOriginal66bccf9573fdf17adb8c12917582bba1; ?>
<?php unset($__componentOriginal66bccf9573fdf17adb8c12917582bba1); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal66bccf9573fdf17adb8c12917582bba1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal66bccf9573fdf17adb8c12917582bba1 = $attributes; } ?>
<?php $component = App\View\Components\AdminButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminButton::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('admin.batches.index')).'','variant' => 'ghost']); ?>Annuler <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal66bccf9573fdf17adb8c12917582bba1)): ?>
<?php $attributes = $__attributesOriginal66bccf9573fdf17adb8c12917582bba1; ?>
<?php unset($__attributesOriginal66bccf9573fdf17adb8c12917582bba1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal66bccf9573fdf17adb8c12917582bba1)): ?>
<?php $component = $__componentOriginal66bccf9573fdf17adb8c12917582bba1; ?>
<?php unset($__componentOriginal66bccf9573fdf17adb8c12917582bba1); ?>
<?php endif; ?>
            </div>
        </form>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3405d702d31731cc155372de795c6e2a)): ?>
<?php $attributes = $__attributesOriginal3405d702d31731cc155372de795c6e2a; ?>
<?php unset($__attributesOriginal3405d702d31731cc155372de795c6e2a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3405d702d31731cc155372de795c6e2a)): ?>
<?php $component = $__componentOriginal3405d702d31731cc155372de795c6e2a; ?>
<?php unset($__componentOriginal3405d702d31731cc155372de795c6e2a); ?>
<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/admin/batches/create.blade.php ENDPATH**/ ?>