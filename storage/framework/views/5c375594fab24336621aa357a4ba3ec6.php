<?php $__env->startSection('title', 'Bannières'); ?>
<?php $__env->startSection('page_title', 'Gestion des bannières'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Gérez les bannières de la page d'accueil.</p>
    <?php if (isset($component)) { $__componentOriginal66bccf9573fdf17adb8c12917582bba1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal66bccf9573fdf17adb8c12917582bba1 = $attributes; } ?>
<?php $component = App\View\Components\AdminButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminButton::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('admin.banners.create')).'','icon' => 'fas fa-plus']); ?>
        Nouvelle bannière
     <?php echo $__env->renderComponent(); ?>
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
    <?php if($banners->count() > 0): ?>
        <?php if (isset($component)) { $__componentOriginal3e63f1dd083dc7613fc17b206a03edc0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0 = $attributes; } ?>
<?php $component = App\View\Components\AdminTable::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminTable::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Image', 'Titre', 'Sous-titre', 'Position', 'Actif'])]); ?>
            <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <?php if($banner->image): ?>
                            <div class="category-image-frame w-24 h-16">
                                <img src="<?php echo e(asset('storage/' . $banner->image)); ?>" alt="<?php echo e($banner->title); ?>" class="w-full h-full object-cover">
                            </div>
                        <?php else: ?>
                            <div class="w-24 h-16 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 font-medium"><?php echo e($banner->title); ?></td>
                    <td class="px-4 py-3 text-gray-500"><?php echo e($banner->subtitle ?? '—'); ?></td>
                    <td class="px-4 py-3"><?php echo e($banner->position); ?></td>
                    <td class="px-4 py-3">
                        <?php if($banner->active): ?>
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span>
                        <?php else: ?>
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactif</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="<?php echo e(route('admin.banners.edit', $banner)); ?>" class="p-2 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10 transition-all" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('admin.banners.destroy', $banner)); ?>" method="POST" data-confirm="Supprimer la bannière <?php echo e($banner->title); ?> ?">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-red-600 hover:bg-red-50 transition-all" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0)): ?>
<?php $attributes = $__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0; ?>
<?php unset($__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3e63f1dd083dc7613fc17b206a03edc0)): ?>
<?php $component = $__componentOriginal3e63f1dd083dc7613fc17b206a03edc0; ?>
<?php unset($__componentOriginal3e63f1dd083dc7613fc17b206a03edc0); ?>
<?php endif; ?>
        <div class="mt-4">
            <?php echo e($banners->links()); ?>

        </div>
    <?php else: ?>
        <div class="text-center py-8">
            <i class="fas fa-images text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Aucune bannière trouvée.</p>
            <?php if (isset($component)) { $__componentOriginal66bccf9573fdf17adb8c12917582bba1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal66bccf9573fdf17adb8c12917582bba1 = $attributes; } ?>
<?php $component = App\View\Components\AdminButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminButton::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('admin.banners.create')).'','class' => 'mt-4']); ?>
                Créer une bannière
             <?php echo $__env->renderComponent(); ?>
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
    <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/admin/banners/index.blade.php ENDPATH**/ ?>