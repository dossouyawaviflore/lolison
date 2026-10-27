<?php $__env->startSection('title', 'Mouvements de stock'); ?>
<?php $__env->startSection('page_title', 'Historique des mouvements'); ?>

<?php $__env->startSection('content'); ?>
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
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-4">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Produit, lot, raison" class="rounded-lg border-gray-300 text-sm">
        <select name="product_id" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous les produits</option>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($p->id); ?>" <?php if(request('product_id')==$p->id): echo 'selected'; endif; ?>><?php echo e($p->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="type" class="rounded-lg border-gray-300 text-sm">
            <option value="">Tous les types</option>
            <option value="in" <?php if(request('type')=='in'): echo 'selected'; endif; ?>>Entrée</option>
            <option value="out" <?php if(request('type')=='out'): echo 'selected'; endif; ?>>Sortie</option>
            <option value="adjustment" <?php if(request('type')=='adjustment'): echo 'selected'; endif; ?>>Correction</option>
            <option value="reservation" <?php if(request('type')=='reservation'): echo 'selected'; endif; ?>>Réservation</option>
            <option value="release" <?php if(request('type')=='release'): echo 'selected'; endif; ?>>Libération</option>
            <option value="return" <?php if(request('type')=='return'): echo 'selected'; endif; ?>>Retour</option>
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
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Date', 'Produit', 'Lot', 'Type', 'Qté', 'Avant/Après', 'Commande', 'Raison', 'Utilisateur'])]); ?>
        <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="px-4 py-2 text-sm"><?php echo e($m->created_at->format('d/m/Y H:i')); ?></td>
                <td class="px-4 py-2"><?php echo e($m->product?->name); ?></td>
                <td class="px-4 py-2 font-mono text-sm"><?php echo e($m->batch?->batch_number ?? '-'); ?></td>
                <td class="px-4 py-2 text-sm"><?php echo e($m->type_label); ?></td>
                <td class="px-4 py-2"><?php echo e($m->quantity); ?></td>
                <td class="px-4 py-2 text-sm"><?php echo e($m->quantity_before); ?> → <?php echo e($m->quantity_after); ?></td>
                <td class="px-4 py-2 text-sm"><?php echo e($m->order?->order_number ?? '-'); ?></td>
                <td class="px-4 py-2 text-sm"><?php echo e($m->reason); ?></td>
                <td class="px-4 py-2 text-sm"><?php echo e($m->user?->name ?? '-'); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">Aucun mouvement</td></tr>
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
    <div class="mt-4"><?php echo e($movements->links()); ?></div>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/admin/stocks/movements.blade.php ENDPATH**/ ?>