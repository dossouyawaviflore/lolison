<?php $__env->startSection('title', 'Commandes'); ?>
<?php $__env->startSection('page_title', 'Gestion des commandes'); ?>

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
    <?php if($orders->count() > 0): ?>
        <?php if (isset($component)) { $__componentOriginal3e63f1dd083dc7613fc17b206a03edc0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3e63f1dd083dc7613fc17b206a03edc0 = $attributes; } ?>
<?php $component = App\View\Components\AdminTable::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminTable::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['N° Commande', 'Client', 'Téléphone', 'Total', 'Statut', 'Date'])]); ?>
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="text-gold hover:text-gold-hover font-medium">
                            <?php echo e($order->order_number); ?>

                        </a>
                    </td>
                    <td class="px-4 py-3"><?php echo e($order->customer_name); ?></td>
                    <td class="px-4 py-3 text-sm"><?php echo e($order->customer_phone); ?></td>
                    <td class="px-4 py-3 font-medium"><?php echo e(number_format($order->total, 0, ',', ' ')); ?> FCFA</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            <?php if($order->status === 'pending'): ?> bg-yellow-100 text-yellow-800
                            <?php elseif($order->status === 'confirmed'): ?> bg-blue-100 text-blue-800
                            <?php elseif($order->status === 'processing'): ?> bg-indigo-100 text-indigo-800
                            <?php elseif($order->status === 'shipped'): ?> bg-purple-100 text-purple-800
                            <?php elseif($order->status === 'delivered'): ?> bg-green-100 text-green-800
                            <?php elseif($order->status === 'cancelled'): ?> bg-red-100 text-red-800
                            <?php endif; ?>">
                            <?php echo e(__('status.' . $order->status)); ?>

                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-sm"><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="p-2 rounded-lg text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-all" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="<?php echo e(route('admin.orders.destroy', $order)); ?>" method="POST" data-confirm="Supprimer la commande <?php echo e($order->order_number); ?> ?">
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
            <?php echo e($orders->links()); ?>

        </div>
    <?php else: ?>
        <div class="text-center py-8">
            <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Aucune commande trouvée.</p>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>