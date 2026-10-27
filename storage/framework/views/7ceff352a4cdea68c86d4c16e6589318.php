<?php $__env->startSection('title', 'Tableau de bord'); ?>
<?php $__env->startSection('page_title', 'Tableau de bord'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-l-4 border-gold']); ?>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Produits</p>
                <p class="text-3xl font-heading font-bold text-primary mt-1"><?php echo e($totalProducts); ?></p>
            </div>
            <div class="w-12 h-12 bg-gold/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-box text-gold text-xl"></i>
            </div>
        </div>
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

    <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-l-4 border-primary']); ?>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Catégories</p>
                <p class="text-3xl font-heading font-bold text-primary mt-1"><?php echo e($totalCategories); ?></p>
            </div>
            <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-tags text-primary text-xl"></i>
            </div>
        </div>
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

    <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-l-4 border-green-500']); ?>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Commandes</p>
                <p class="text-3xl font-heading font-bold text-primary mt-1"><?php echo e($totalOrders); ?></p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
            </div>
        </div>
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

    <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-l-4 border-blue-500']); ?>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Utilisateurs</p>
                <p class="text-3xl font-heading font-bold text-primary mt-1"><?php echo e($totalUsers); ?></p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dernières commandes','icon' => 'fas fa-clock']); ?>
            <?php if($latestOrders->count() > 0): ?>
                <?php if (isset($component)) { $__componentOriginal3e63f1dd083dc7613fc17b206a03edc0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0 = $attributes; } ?>
<?php $component = App\View\Components\AdminTable::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminTable::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['N° Commande', 'Client', 'Total', 'Statut', 'Date'])]); ?>
                    <?php $__currentLoopData = $latestOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3">
                                <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="text-gold hover:text-gold-hover font-medium">
                                    <?php echo e($order->order_number); ?>

                                </a>
                            </td>
                            <td class="px-4 py-3"><?php echo e($order->customer_name); ?></td>
                            <td class="px-4 py-3"><?php echo e(number_format($order->total, 0, ',', ' ')); ?> FCFA</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    <?php if($order->status === 'pending'): ?> bg-yellow-100 text-yellow-800
                                    <?php elseif($order->status === 'confirmed'): ?> bg-blue-100 text-blue-800
                                    <?php elseif($order->status === 'processing'): ?> bg-indigo-100 text-indigo-800
                                    <?php elseif($order->status === 'preparation'): ?> bg-purple-100 text-purple-800
                                    <?php elseif($order->status === 'shipped'): ?> bg-cyan-100 text-cyan-800
                                    <?php elseif($order->status === 'delivered'): ?> bg-green-100 text-green-800
                                    <?php elseif($order->status === 'cancelled'): ?> bg-red-100 text-red-800
                                    <?php endif; ?>">
                                    <?php echo app('translator')->get('status.' . $order->status); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-500 text-sm"><?php echo e($order->created_at->format('d/m/Y')); ?></td>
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
                <div class="mt-4 text-right">
                    <?php if (isset($component)) { $__componentOriginal66bccf9573fdf17adb8c12917582bba1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal66bccf9573fdf17adb8c12917582bba1 = $attributes; } ?>
<?php $component = App\View\Components\AdminButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminButton::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('admin.orders.index')).'','variant' => 'ghost','size' => 'sm','icon' => 'fas fa-arrow-right']); ?>
                        Voir toutes les commandes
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
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Aucune commande pour le moment.</p>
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

        <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Lots proches de la péremption (30 jours)','icon' => 'fas fa-exclamation-triangle']); ?>
            <?php if(isset($expiringBatches) && $expiringBatches->count() > 0): ?>
                <?php if (isset($component)) { $__componentOriginal3e63f1dd083dc7613fc17b206a03edc0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0 = $attributes; } ?>
<?php $component = App\View\Components\AdminTable::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminTable::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Produit', 'Lot', 'Expiration', 'Restant', 'Niveau'])]); ?>
                    <?php $__currentLoopData = $expiringBatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="px-4 py-2"><?php echo e($batch->product->name); ?></td>
                            <td class="px-4 py-2 font-mono text-sm"><?php echo e($batch->batch_number); ?></td>
                            <td class="px-4 py-2 text-sm text-amber-700"><?php echo e($batch->expiration_date->format('d/m/Y')); ?> (<?php echo e($batch->days_until_expiration); ?>j)</td>
                            <td class="px-4 py-2"><?php echo e($batch->quantity_remaining); ?></td>
                            <td class="px-4 py-2"><a href="<?php echo e(route('admin.batches.show', $batch)); ?>" class="text-gold">Gérer</a></td>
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
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Aucun lot à alerter</p>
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

        <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Lots expirés','icon' => 'fas fa-skull-crossbones']); ?>
            <?php if(isset($expiredBatches) && $expiredBatches->count() > 0): ?>
                <?php if (isset($component)) { $__componentOriginal3e63f1dd083dc7613fc17b206a03edc0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0 = $attributes; } ?>
<?php $component = App\View\Components\AdminTable::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminTable::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Produit', 'Lot', 'Expiration', 'Restant', 'Actions'])]); ?>
                    <?php $__currentLoopData = $expiredBatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="px-4 py-2"><?php echo e($batch->product->name); ?></td>
                            <td class="px-4 py-2 font-mono text-sm"><?php echo e($batch->batch_number); ?></td>
                            <td class="px-4 py-2 text-sm text-red-600"><?php echo e($batch->expiration_date->format('d/m/Y')); ?></td>
                            <td class="px-4 py-2"><?php echo e($batch->quantity_remaining); ?></td>
                            <td class="px-4 py-2"><a href="<?php echo e(route('admin.batches.show', $batch)); ?>" class="text-red-600">Vérifier</a></td>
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
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Aucun lot expiré</p>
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
    </div>

    <div>
        <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Stock faible','icon' => 'fas fa-exclamation-triangle']); ?>
            <?php if(isset($lowStockProducts) && $lowStockProducts->count() > 0): ?>
                <div class="space-y-3">
                    <?php $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between p-3 bg-amber-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-800"><?php echo e($product->name); ?></p>
                                <p class="text-xs text-gray-500">Dispo: <?php echo e($product->available_stock); ?> / Seuil: <?php echo e($product->min_stock); ?></p>
                            </div>
                            <a href="<?php echo e(route('admin.stocks.show', $product)); ?>" class="text-gold hover:text-gold-hover text-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Aucun produit en stock faible.</p>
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

        <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rupture de stock','icon' => 'fas fa-ban','class' => 'mt-6']); ?>
            <?php if(isset($outOfStockProducts) && $outOfStockProducts->count() > 0): ?>
                <div class="space-y-3">
                    <?php $__currentLoopData = $outOfStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-800"><?php echo e($product->name); ?></p>
                                <p class="text-xs text-gray-500">Dispo: <?php echo e($product->available_stock); ?></p>
                            </div>
                            <a href="<?php echo e(route('admin.stocks.show', $product)); ?>" class="text-gold hover:text-gold-hover text-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Aucun produit en rupture.</p>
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

        <?php if (isset($component)) { $__componentOriginal3405d702d31731cc155372de795c6e2a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3405d702d31731cc155372de795c6e2a = $attributes; } ?>
<?php $component = App\View\Components\AdminCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Derniers utilisateurs','icon' => 'fas fa-user-plus','class' => 'mt-6']); ?>
            <?php if($recentUsers->count() > 0): ?>
                <div class="space-y-3">
                    <?php $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-semibold">
                                <?php echo e(substr($user->name, 0, 1)); ?>

                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800"><?php echo e($user->name); ?></p>
                                <p class="text-xs text-gray-500"><?php echo e($user->email); ?></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Aucun utilisateur.</p>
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
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/admin/dashboard/index.blade.php ENDPATH**/ ?>