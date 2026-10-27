<?php $__env->startSection('title', 'Paramètres'); ?>
<?php $__env->startSection('page_title', 'Paramètres du site'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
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
        <form action="<?php echo e(route('admin.settings.update')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <h4 class="font-heading font-semibold text-primary mb-4 border-b pb-2">Informations générales</h4>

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
<?php $component->withAttributes(['label' => 'Nom du site','name' => 'site_name','value' => ''.e(old('site_name', $settings->site_name)).'','required' => true]); ?>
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
<?php $component->withAttributes(['label' => 'Devise','name' => 'currency','value' => ''.e(old('currency', $settings->currency)).'','required' => true]); ?>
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
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                    <?php if($settings->logo): ?>
                        <div class="mb-2">
                            <img src="<?php echo e(asset('storage/' . $settings->logo)); ?>" class="h-12 object-contain">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="logo" accept="image/*" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gold file:text-primary hover:file:bg-gold-hover">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Favicon</label>
                    <?php if($settings->favicon): ?>
                        <div class="mb-2">
                            <img src="<?php echo e(asset('storage/' . $settings->favicon)); ?>" class="h-8">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="favicon" accept="image/*" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gold focus:ring-gold text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gold file:text-primary hover:file:bg-gold-hover">
                </div>
            </div>

            <h4 class="font-heading font-semibold text-primary mb-4 mt-6 border-b pb-2">Contact</h4>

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
<?php $component->withAttributes(['label' => 'Email','name' => 'email','type' => 'email','value' => ''.e(old('email', $settings->email)).'']); ?>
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
<?php $component->withAttributes(['label' => 'Téléphone','name' => 'phone','value' => ''.e(old('phone', $settings->phone)).'']); ?>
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
<?php $component->withAttributes(['label' => 'WhatsApp','name' => 'whatsapp','value' => ''.e(old('whatsapp', $settings->whatsapp)).'']); ?>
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
<?php $component->withAttributes(['label' => 'Adresse','name' => 'address','value' => ''.e(old('address', $settings->address)).'']); ?>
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

            <h4 class="font-heading font-semibold text-primary mb-4 mt-6 border-b pb-2">Réseaux sociaux</h4>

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
<?php $component->withAttributes(['label' => 'Facebook','name' => 'facebook','value' => ''.e(old('facebook', $settings->facebook)).'']); ?>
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
<?php $component->withAttributes(['label' => 'Instagram','name' => 'instagram','value' => ''.e(old('instagram', $settings->instagram)).'']); ?>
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
<?php $component->withAttributes(['label' => 'LinkedIn','name' => 'linkedin','value' => ''.e(old('linkedin', $settings->linkedin)).'']); ?>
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

            <h4 class="font-heading font-semibold text-primary mb-4 mt-6 border-b pb-2">Livraison</h4>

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
<?php $component->withAttributes(['label' => 'Frais de livraison','name' => 'shipping_fee','type' => 'number','value' => ''.e(old('shipping_fee', $settings->shipping_fee)).'','step' => '0.01']); ?>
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

            <h4 class="font-heading font-semibold text-primary mb-4 mt-6 border-b pb-2">Maintenance</h4>

            <div class="mb-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="maintenance" value="1" <?php echo e($settings->maintenance ? 'checked' : ''); ?> class="rounded border-gray-300 text-gold focus:ring-gold">
                    <span class="text-sm text-gray-700">Activer le mode maintenance</span>
                </label>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <?php if (isset($component)) { $__componentOriginal66bccf9573fdf17adb8c12917582bba1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal66bccf9573fdf17adb8c12917582bba1 = $attributes; } ?>
<?php $component = App\View\Components\AdminButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminButton::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','icon' => 'fas fa-save']); ?>Enregistrer les paramètres <?php echo $__env->renderComponent(); ?>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>