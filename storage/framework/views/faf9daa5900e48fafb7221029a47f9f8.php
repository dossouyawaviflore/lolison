<?php $__env->startSection('title', 'Gestion des stocks'); ?>
<?php $__env->startSection('page_title', 'Stocks & alertes'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <p class="text-gray-600">Suivi par produit, lots, seuils et alertes.</p>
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
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Nom, SKU ou N° lot" class="rounded-lg border-gray-300 text-sm">
        <select name="status" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous</option>
            <option value="low" <?php if(request('status')=='low'): echo 'selected'; endif; ?>>Stock faible</option>
            <option value="out" <?php if(request('status')=='out'): echo 'selected'; endif; ?>>Rupture</option>
            <option value="ok" <?php if(request('status')=='ok'): echo 'selected'; endif; ?>>Normal</option>
        </select>
        <div></div>
        <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm"><i class="fas fa-filter mr-1"></i>Filtrer</button>
    </form>

    <?php if (isset($component)) { $__componentOriginal3e63f1dd083dc7613fc17b206a03edc0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0 = $attributes; } ?>
<?php $component = App\View\Components\AdminTable::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminTable::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Produit', 'SKU', 'Catégorie', 'Seuil', 'Stock dispo', 'Réservé', 'Lots', 'État', 'Actions'])]); ?>
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium"><?php echo e($product->name); ?></td>
                <td class="px-4 py-3 text-sm text-gray-500"><?php echo e($product->sku); ?></td>
                <td class="px-4 py-3 text-sm"><?php echo e($product->category?->name); ?></td>
                <td class="px-4 py-3"><?php echo e($product->min_stock); ?></td>
                <td class="px-4 py-3 font-semibold"><?php echo e($product->available_stock); ?></td>
                <td class="px-4 py-3"><?php echo e($product->reserved_stock); ?></td>
                <td class="px-4 py-3"><?php echo e($product->batches->count()); ?></td>
                <td class="px-4 py-3">
                    <?php if(!$product->manage_stock): ?>
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Non géré</span>
                    <?php elseif($product->is_out_of_stock): ?>
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Rupture</span>
                    <?php elseif($product->is_low_stock): ?>
                        <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-700">Stock faible</span>
                    <?php else: ?>
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">OK</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3 text-right">
                    <a href="<?php echo e(route('admin.stocks.show', $product)); ?>" class="p-2 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50" title="Détail"><i class="fas fa-eye"></i></a>
                    <a href="<?php echo e(route('admin.batches.create')); ?>?product_id=<?php echo e($product->id); ?>" class="p-2 rounded-lg text-gray-500 hover:text-gold hover:bg-gold/10" title="Ajouter un lot"><i class="fas fa-plus"></i></a>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">Aucun produit</td></tr>
        <?php endif; ?>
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
    <div class="mt-4"><?php echo e($products->links()); ?></div>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/admin/stocks/index.blade.php ENDPATH**/ ?>