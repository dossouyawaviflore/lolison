<?php $__env->startSection('title', isset($category) ? $category->name : (isset($query) ? 'Recherche : ' . $query : 'Boutique')); ?>

<?php $__env->startSection('content'); ?>
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="<?php echo e(route('home')); ?>" class="hover:text-gold transition-colors">Accueil</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <?php if(isset($category)): ?>
                <a href="<?php echo e(route('catalog')); ?>" class="hover:text-gold transition-colors">Boutique</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gray-800 font-medium"><?php echo e($category->name); ?></span>
            <?php elseif(isset($query)): ?>
                <span class="text-gray-800 font-medium">Recherche : "<?php echo e($query); ?>"</span>
            <?php else: ?>
                <span class="text-gray-800 font-medium">Boutique</span>
            <?php endif; ?>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            
            <div class="lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                    <h3 class="font-heading font-semibold text-primary mb-4">Catégories</h3>
                    <div class="space-y-2">
                        <a href="<?php echo e(route('catalog')); ?>" class="block text-sm <?php echo e(!isset($category) ? 'text-gold font-medium' : 'text-gray-600 hover:text-gold'); ?> transition-colors">
                            Toutes les catégories
                        </a>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('category.products', $cat)); ?>" class="block text-sm <?php echo e(isset($category) && $category->id === $cat->id ? 'text-gold font-medium' : 'text-gray-600 hover:text-gold'); ?> transition-colors">
                                <?php echo e($cat->name); ?>

                                <span class="text-gray-400">(<?php echo e($cat->products()->count()); ?>)</span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <hr class="my-4 border-gray-100">

                    <h3 class="font-heading font-semibold text-primary mb-4">Recherche</h3>
                    <form action="<?php echo e(route('search')); ?>" method="GET">
                        <div class="relative">
                            <input type="text" name="q" value="<?php echo e($query ?? ''); ?>" placeholder="Rechercher..." class="w-full rounded-lg border-gray-300 pl-10 pr-4 py-2 text-sm focus:border-gold focus:ring-gold">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="flex-1">
                <?php if(isset($query)): ?>
                    <p class="text-gray-600 mb-4"><?php echo e($products->total()); ?> résultat(s) pour "<?php echo e($query); ?>"</p>
                <?php endif; ?>

                <?php if($products->count() > 0): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if (isset($component)) { $__componentOriginalecfc721726b8b5798826c96d529d8b59 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalecfc721726b8b5798826c96d529d8b59 = $attributes; } ?>
<?php $component = App\View\Components\ProductCard::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ProductCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalecfc721726b8b5798826c96d529d8b59)): ?>
<?php $attributes = $__attributesOriginalecfc721726b8b5798826c96d529d8b59; ?>
<?php unset($__attributesOriginalecfc721726b8b5798826c96d529d8b59); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalecfc721726b8b5798826c96d529d8b59)): ?>
<?php $component = $__componentOriginalecfc721726b8b5798826c96d529d8b59; ?>
<?php unset($__componentOriginalecfc721726b8b5798826c96d529d8b59); ?>
<?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="mt-8">
                        <?php echo e($products->withQueryString()->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="text-center py-16">
                        <i class="fas fa-box-open text-5xl text-gray-300 mb-4"></i>
                        <h3 class="font-heading text-xl font-semibold text-gray-700 mb-2">Aucun produit trouvé</h3>
                        <p class="text-gray-500">Essayez de modifier vos critères de recherche.</p>
                        <a href="<?php echo e(route('catalog')); ?>" class="inline-flex items-center mt-4 px-6 py-3 bg-gold text-primary font-semibold rounded-lg hover:bg-gold-hover transition-all text-sm">
                            Voir tous les produits
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\FLORE\Desktop\LOLI'SON Group\Online_shop\resources\views/front/pages/catalog.blade.php ENDPATH**/ ?>